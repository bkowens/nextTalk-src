<!--
  - SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
  - SPDX-License-Identifier: AGPL-3.0-or-later
-->

<template>
	<section id="category_settings" class="category-settings section">
		<h2>{{ t('spreed', 'Conversation categories') }}</h2>
		<p class="settings-hint">
			{{ t('spreed', 'Manage server-wide categories to organize conversations.') }}
		</p>

		<ul v-if="categoriesStore.categories.length" class="category-settings__list">
			<li
				v-for="category in categoriesStore.categories"
				:key="category.id"
				class="category-settings__item">
				<div class="category-settings__name">
					{{ category.name }}
				</div>
				<div class="category-settings__description">
					{{ category.description }}
				</div>
				<NcButton
					type="tertiary-no-background"
					:aria-label="t('spreed', 'Delete category {name}', { name: category.name })"
					@click="deleteCategory(category.id)">
					<template #icon>
						<IconDelete :size="20" />
					</template>
				</NcButton>
			</li>
		</ul>
		<p v-else>
			{{ t('spreed', 'No categories defined yet.') }}
		</p>

		<div class="category-settings__create">
			<h3>{{ t('spreed', 'Create a new category') }}</h3>
			<NcTextField
				v-model="newCategoryName"
				:label="t('spreed', 'Category name')"
				:placeholder="t('spreed', 'Enter category name')"
				:maxlength="255" />
			<NcTextArea
				v-model="newCategoryDescription"
				:label="t('spreed', 'Description')"
				:placeholder="t('spreed', 'Enter optional description')"
				resize="vertical" />
			<NcButton
				:disabled="!newCategoryName.trim()"
				variant="primary"
				@click="createCategory">
				{{ t('spreed', 'Create category') }}
			</NcButton>
		</div>
	</section>
</template>

<script>
import { showError, showSuccess } from '@nextcloud/dialogs'
import { t } from '@nextcloud/l10n'
import NcButton from '@nextcloud/vue/components/NcButton'
import NcTextArea from '@nextcloud/vue/components/NcTextArea'
import NcTextField from '@nextcloud/vue/components/NcTextField'
import IconDelete from 'vue-material-design-icons/Delete.vue'
import { useCategoriesStore } from '../../stores/categories.ts'

export default {
	name: 'CategorySettings',

	components: {
		NcButton,
		NcTextArea,
		NcTextField,
		IconDelete,
	},

	setup() {
		const categoriesStore = useCategoriesStore()
		return { categoriesStore }
	},

	data() {
		return {
			newCategoryName: '',
			newCategoryDescription: '',
		}
	},

	mounted() {
		this.categoriesStore.loadCategories()
	},

	methods: {
		t,
		async createCategory() {
			if (!this.newCategoryName.trim()) {
				return
			}
			try {
				await this.categoriesStore.createCategory(this.newCategoryName.trim(), this.newCategoryDescription)
				showSuccess(t('spreed', 'Category "{name}" created', { name: this.newCategoryName.trim() }))
				this.newCategoryName = ''
				this.newCategoryDescription = ''
			} catch (error) {
				console.error('Error creating category:', error)
				showError(t('spreed', 'Error while creating the category'))
			}
		},

		async deleteCategory(categoryId) {
			try {
				await this.categoriesStore.deleteCategory(categoryId)
				showSuccess(t('spreed', 'Category deleted'))
			} catch (error) {
				console.error('Error deleting category:', error)
				showError(t('spreed', 'Error while deleting the category'))
			}
		},
	},
}
</script>

<style lang="scss" scoped>
.category-settings {
	&__list {
		list-style: none;
		padding: 0;
		margin-bottom: 16px;
	}

	&__item {
		display: flex;
		align-items: center;
		gap: 8px;
		padding: 4px 0;
	}

	&__name {
		font-weight: bold;
		min-width: 150px;
	}

	&__description {
		flex: 1;
		color: var(--color-text-lighter);
	}

	&__create {
		margin-top: 16px;
		display: flex;
		flex-direction: column;
		gap: 8px;
		max-width: 500px;
	}
}
</style>
