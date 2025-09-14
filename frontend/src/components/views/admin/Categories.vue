<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-8">
      <h1 class="text-2xl font-bold text-gray-900">Manage Categories</h1>
      <button @click="showCreateModal = true" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
        Add New Category
      </button>
    </div>

    <div v-if="loading" class="flex justify-center items-center h-64">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
    </div>

    <div v-else-if="categories.length === 0" class="text-center py-12">
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
      </svg>
      <h3 class="mt-2 text-sm font-medium text-gray-900">No categories yet</h3>
      <p class="mt-1 text-sm text-gray-500">Get started by creating your first category.</p>
    </div>

    <div v-else class="bg-white shadow overflow-hidden sm:rounded-md">
      <ul class="divide-y divide-gray-200">
        <li v-for="category in categories" :key="category.id" class="px-4 py-4">
          <div class="flex items-center justify-between">
            <div>
              <h3 class="text-sm font-medium text-gray-900">{{ category.name }}</h3>
              <p class="text-sm text-gray-500">{{ category.slug }}</p>
              <p v-if="category.parent_id" class="text-sm text-gray-500">Parent ID: {{ category.parent_id }}</p>
            </div>
            <div class="flex space-x-2">
              <button @click="editCategory(category)" class="text-indigo-600 hover:text-indigo-900">
                Edit
              </button>
              <button @click="deleteCategory(category.id)" class="text-red-600 hover:text-red-900">
                Delete
              </button>
            </div>
          </div>
          <div v-if="category.children && category.children.length > 0" class="mt-2 ml-6">
            <h4 class="text-sm font-medium text-gray-700">Subcategories:</h4>
            <ul class="mt-1 space-y-1">
              <li v-for="child in category.children" :key="child.id" class="text-sm text-gray-600">
                {{ child.name }} ({{ child.slug }})
              </li>
            </ul>
          </div>
        </li>
      </ul>
    </div>

    <!-- Create/Edit Modal -->
    <div v-if="showCreateModal || showEditModal" class="fixed inset-0 overflow-y-auto z-50">
      <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
          <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
          <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
              {{ showEditModal ? 'Edit Category' : 'Create Category' }}
            </h3>
            <form @submit.prevent="handleSubmit">
              <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700">Category Name</label>
                <input
                    id="name"
                    v-model="categoryForm.name"
                    type="text"
                    required
                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm px-3 py-2"
                    placeholder="Category Name"
                >
              </div>
              <div class="mb-4">
                <label for="slug" class="block text-sm font-medium text-gray-700">Slug</label>
                <input
                    id="slug"
                    v-model="categoryForm.slug"
                    type="text"
                    required
                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm px-3 py-2"
                    placeholder="category-slug"
                >
              </div>
              <div class="mb-4">
                <label for="parent_id" class="block text-sm font-medium text-gray-700">Parent Category</label>
                <select
                    id="parent_id"
                    v-model="categoryForm.parent_id"
                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm px-3 py-2"
                >
                  <option :value="null">None (Top-level category)</option>
                  <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                    {{ cat.name }}
                  </option>
                </select>
              </div>
            </form>
          </div>
          <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
            <button
                type="button"
                @click="handleSubmit"
                :disabled="formLoading"
                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50"
            >
              {{ formLoading ? 'Saving...' : 'Save' }}
            </button>
            <button
                type="button"
                @click="closeModal"
                class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm"
            >
              Cancel
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { api } from '@/api'
import { useNotificationStore } from '@/stores/notification'

const notificationStore = useNotificationStore()

const loading = ref(false)
const formLoading = ref(false)
const showCreateModal = ref(false)
const showEditModal = ref(false)
const categories = ref([])
const editingCategoryId = ref(null)

const categoryForm = ref({
  name: '',
  slug: '',
  parent_id: null
})

onMounted(async () => {
  await fetchCategories()
})

const fetchCategories = async () => {
  loading.value = true
  try {
    const response = await api.get('/admin/categories')
    console.log('API Response:', response.data)

    // Handle different response structures
    if (Array.isArray(response.data)) {
      // If response.data is already an array
      categories.value = response.data
    } else if (response.data.data && Array.isArray(response.data.data)) {
      // If response.data.data is the array we need
      categories.value = response.data.data
    } else {
      // Fallback: try to use whatever data we got
      categories.value = response.data
    }

    console.log('Categories loaded:', categories.value)
  } catch (error) {
    console.error('Failed to fetch categories:', error)
    notificationStore.showNotification('Failed to load categories', 'error')
  } finally {
    loading.value = false
  }
}

const editCategory = (category) => {
  editingCategoryId.value = category.id
  categoryForm.value = {
    name: category.name,
    slug: category.slug,
    parent_id: category.parent_id
  }
  showEditModal.value = true
}

const deleteCategory = async (id) => {
  if (!confirm('Are you sure you want to delete this category?')) return

  try {
    await api.delete(`/admin/categories/${id}`)
    notificationStore.showNotification('Category deleted successfully', 'success')
    await fetchCategories()
  } catch (error) {
    console.error('Failed to delete category:', error)

    let errorMessage = 'Failed to delete category'
    if (error.response?.data?.message) {
      errorMessage = error.response.data.message
    }

    notificationStore.showNotification(errorMessage, 'error')
  }
}

const handleSubmit = async () => {
  formLoading.value = true
  try {
    if (editingCategoryId.value) {
      await api.patch(`/admin/categories/${editingCategoryId.value}`, categoryForm.value)
      notificationStore.showNotification('Category updated successfully', 'success')
    } else {
      await api.post('/admin/categories', categoryForm.value)
      notificationStore.showNotification('Category created successfully', 'success')
    }
    closeModal()
    await fetchCategories()
  } catch (error) {
    console.error('Failed to save category:', error)

    let errorMessage = 'Failed to save category'
    if (error.response?.data?.message) {
      errorMessage = error.response.data.message
    } else if (error.response?.data?.errors) {
      // Handle validation errors
      const errors = Object.values(error.response.data.errors).flat()
      errorMessage = errors.join(', ')
    }

    notificationStore.showNotification(errorMessage, 'error')
  } finally {
    formLoading.value = false
  }
}

const closeModal = () => {
  showCreateModal.value = false
  showEditModal.value = false
  editingCategoryId.value = null
  categoryForm.value = {
    name: '',
    slug: '',
    parent_id: null
  }
}
</script>

<style scoped>
/* Add any custom styles here if needed */
</style>