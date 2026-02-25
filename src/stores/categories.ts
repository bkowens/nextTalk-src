/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

import type { Category } from '../types/index.ts'

import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import { hasTalkFeature } from '../services/CapabilitiesManager.ts'
import {
	createCategory as createCategoryService,
	deleteCategory as deleteCategoryService,
	fetchCategories,
} from '../services/categoriesService.ts'

export const useCategoriesStore = defineStore('categories', () => {
	const categories = ref<Category[]>([])
	const categoriesInitialized = ref<boolean>(false)

	const categoriesById = computed<Record<number, Category>>(() =>
		Object.fromEntries(categories.value.map((c) => [c.id, c]))
	)

	/**
	 * Load all categories from the server (only if feature is available)
	 */
	async function loadCategories(): Promise<void> {
		if (!hasTalkFeature('local', 'categories-v1')) {
			return
		}
		if (categoriesInitialized.value) {
			return
		}
		try {
			const response = await fetchCategories()
			categories.value = response.data.ocs.data
			categoriesInitialized.value = true
		} catch (error) {
			console.error('Failed to load categories:', error)
		}
	}

	/**
	 * Create a new category and insert it into the sorted list
	 *
	 * @param name Category name
	 * @param description Category description
	 */
	async function createCategory(name: string, description: string): Promise<Category> {
		const response = await createCategoryService(name, description)
		const category = response.data.ocs.data
		categories.value = [...categories.value, category].sort((a, b) => a.name.localeCompare(b.name))
		return category
	}

	/**
	 * Delete a category by ID
	 *
	 * @param categoryId Category ID to delete
	 */
	async function deleteCategory(categoryId: number): Promise<void> {
		await deleteCategoryService(categoryId)
		categories.value = categories.value.filter((c) => c.id !== categoryId)
	}

	return {
		categories,
		categoriesById,
		categoriesInitialized,
		loadCategories,
		createCategory,
		deleteCategory,
	}
})
