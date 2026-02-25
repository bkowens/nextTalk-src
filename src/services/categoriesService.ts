/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

import type { Category } from '../types/index.ts'

import axios from '@nextcloud/axios'
import { generateOcsUrl } from '@nextcloud/router'

type CategoriesResponse = Promise<{ data: { ocs: { data: Category[] } } }>
type CategoryResponse = Promise<{ data: { ocs: { data: Category } } }>
type EmptyResponse = Promise<{ data: { ocs: { data: null } } }>

/**
 * Fetch all conversation categories
 */
async function fetchCategories(): CategoriesResponse {
	return axios.get(generateOcsUrl('apps/spreed/api/v1/category'))
}

/**
 * Create a new conversation category
 *
 * @param name Category name
 * @param description Category description
 */
async function createCategory(name: string, description: string): CategoryResponse {
	return axios.post(generateOcsUrl('apps/spreed/api/v1/category'), {
		name,
		description,
	})
}

/**
 * Delete a conversation category
 *
 * @param categoryId ID of the category to delete
 */
async function deleteCategory(categoryId: number): EmptyResponse {
	return axios.delete(generateOcsUrl('apps/spreed/api/v1/category/{categoryId}', { categoryId }))
}

/**
 * Set the category of a conversation
 *
 * @param token Conversation token
 * @param categoryId Category ID (0 or null to remove)
 */
async function setConversationCategory(token: string, categoryId: number | null): EmptyResponse {
	return axios.put(generateOcsUrl('apps/spreed/api/v1/room/{token}/category', { token }), {
		categoryId: categoryId ?? 0,
	})
}

export {
	fetchCategories,
	createCategory,
	deleteCategory,
	setConversationCategory,
}
