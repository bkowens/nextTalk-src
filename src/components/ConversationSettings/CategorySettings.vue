<!--
  - SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
  - SPDX-License-Identifier: AGPL-3.0-or-later
-->

<template>
	<div v-if="hasCategoriesFeature && categoriesStore.categories.length > 0" class="app-settings-subsection">
		<h4 class="app-settings-section__subtitle">
			{{ t('spreed', 'Conversation category') }}
		</h4>
		<NcSelect
			v-model="selectedCategory"
			:options="categoryOptions"
			:placeholder="t('spreed', 'Select a category')"
			label="label"
			track-by="id"
			@update:modelValue="onCategoryChange" />
	</div>
</template>

<script>
import { showError, showSuccess } from '@nextcloud/dialogs'
import { t } from '@nextcloud/l10n'
import NcSelect from '@nextcloud/vue/components/NcSelect'
import { hasTalkFeature } from '../../services/CapabilitiesManager.ts'
import { setConversationCategory } from '../../services/categoriesService.ts'
import { useCategoriesStore } from '../../stores/categories.ts'

const hasCategoriesFeature = hasTalkFeature('local', 'categories-v1')

export default {
	name: 'CategorySettings',

	components: {
		NcSelect,
	},

	props: {
		token: {
			type: String,
			required: true,
		},
	},

	setup() {
		const categoriesStore = useCategoriesStore()
		return {
			categoriesStore,
			hasCategoriesFeature,
		}
	},

	computed: {
		conversation() {
			return this.$store.getters.conversation(this.token)
		},

		categoryOptions() {
			return [
				{ id: null, label: t('spreed', 'No category') },
				...this.categoriesStore.categories.map((c) => ({ id: c.id, label: c.name })),
			]
		},

		selectedCategory: {
			get() {
				const categoryId = this.conversation?.categoryId || null
				if (!categoryId) {
					return this.categoryOptions[0]
				}
				return this.categoryOptions.find((opt) => opt.id === categoryId) ?? this.categoryOptions[0]
			},
			set(value) {
				// handled by onCategoryChange
			},
		},
	},

	methods: {
		t,
		async onCategoryChange(option) {
			try {
				await setConversationCategory(this.token, option?.id ?? null)
				await this.$store.dispatch('fetchConversation', { token: this.token })
				showSuccess(t('spreed', 'Category updated'))
			} catch (error) {
				console.error('Error updating category:', error)
				showError(t('spreed', 'Error while updating the category'))
			}
		},
	},
}
</script>
