<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-8">
      <h1 class="text-2xl font-bold text-gray-900">Manage Products</h1>
      <button @click="showCreateModal = true" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
        Add New Product
      </button>
    </div>

    <div v-if="loading" class="flex justify-center items-center h-64">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
    </div>

    <div v-else class="bg-white shadow overflow-hidden sm:rounded-md">
      <ul class="divide-y divide-gray-200">
        <li v-for="product in products" :key="product.id">
          <div class="px-4 py-4 sm:px-6">
            <div class="flex items-center justify-between">
              <div class="flex items-center">
                <img :src="product.image_url || '/placeholder-product.jpg'" :alt="product.name" class="flex-shrink-0 h-16 w-16 rounded-md object-cover">
                <div class="ml-4">
                  <h3 class="text-sm font-medium text-gray-900">{{ product.name }}</h3>
                  <p class="text-sm text-gray-500">${{ product.price }} • {{ product.inventory_count }} in stock</p>
                  <p class="text-sm text-gray-500">{{ product.category?.name }}</p>
                </div>
              </div>
              <div class="flex space-x-2">
                <button @click="editProduct(product)" class="text-indigo-600 hover:text-indigo-900">
                  Edit
                </button>
                <button @click="deleteProduct(product.id)" class="text-red-600 hover:text-red-900">
                  Delete
                </button>
              </div>
            </div>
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
              {{ showEditModal ? 'Edit Product' : 'Create Product' }}
            </h3>
            <form @submit.prevent="handleSubmit">
              <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700">Product Name</label>
                <input
                    id="name"
                    v-model="productForm.name"
                    type="text"
                    required
                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm px-3 py-2"
                >
              </div>
              <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                <textarea
                    id="description"
                    v-model="productForm.description"
                    rows="3"
                    required
                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm px-3 py-2"
                ></textarea>
              </div>
              <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                  <label for="price" class="block text-sm font-medium text-gray-700">Price</label>
                  <input
                      id="price"
                      v-model="productForm.price"
                      type="number"
                      step="0.01"
                      min="0"
                      required
                      class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm px-3 py-2"
                  >
                </div>
                <div>
                  <label for="inventory_count" class="block text-sm font-medium text-gray-700">Inventory</label>
                  <input
                      id="inventory_count"
                      v-model="productForm.inventory_count"
                      type="number"
                      min="0"
                      required
                      class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm px-3 py-2"
                  >
                </div>
              </div>
              <div class="mb-4">
                <label for="category_id" class="block text-sm font-medium text-gray-700">Category</label>
                <select
                    id="category_id"
                    v-model="productForm.category_id"
                    required
                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm px-3 py-2"
                >
                  <option value="">Select a category</option>
                  <option v-for="category in categories" :key="category.id" :value="category.id">
                    {{ category.name }}
                  </option>
                </select>
              </div>
              <div class="mb-4">
                <label for="image_url" class="block text-sm font-medium text-gray-700">Image URL</label>
                <input
                    id="image_url"
                    v-model="productForm.image_url"
                    type="url"
                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm px-3 py-2"
                >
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
const products = ref([])
const categories = ref([])
const editingProductId = ref(null)

const productForm = ref({
  name: '',
  description: '',
  price: 0,
  inventory_count: 0,
  category_id: '',
  image_url: ''
})

onMounted(async () => {
  await Promise.all([fetchProducts(), fetchCategories()])
})

const fetchProducts = async () => {
  loading.value = true
  try {
    const response = await api.get('/admin/products')
    products.value = response.data.data
  } catch (error) {
    console.error('Failed to fetch products:', error)
    notificationStore.showNotification('Failed to load products', 'error')
  } finally {
    loading.value = false
  }
}

const fetchCategories = async () => {
  try {
    const response = await api.get('/admin/categories')
    categories.value = response.data
  } catch (error) {
    console.error('Failed to fetch categories:', error)
  }
}

const editProduct = (product) => {
  editingProductId.value = product.id
  productForm.value = { ...product }
  showEditModal.value = true
}

const deleteProduct = async (id) => {
  if (!confirm('Are you sure you want to delete this product?')) return

  try {
    await api.delete(`/admin/products/${id}`)
    notificationStore.showNotification('Product deleted successfully', 'success')
    await fetchProducts()
  } catch (error) {
    console.error('Failed to delete product:', error)
    notificationStore.showNotification('Failed to delete product', 'error')
  }
}

const handleSubmit = async () => {
  formLoading.value = true
  try {
    if (editingProductId.value) {
      await api.patch(`/admin/products/${editingProductId.value}`, productForm.value)
      notificationStore.showNotification('Product updated successfully', 'success')
    } else {
      await api.post('/admin/products', productForm.value)
      notificationStore.showNotification('Product created successfully', 'success')
    }
    closeModal()
    await fetchProducts()
  } catch (error) {
    console.error('Failed to save product:', error)
    notificationStore.showNotification('Failed to save product', 'error')
  } finally {
    formLoading.value = false
  }
}

const closeModal = () => {
  showCreateModal.value = false
  showEditModal.value = false
  editingProductId.value = null
  productForm.value = {
    name: '',
    description: '',
    price: 0,
    inventory_count: 0,
    category_id: '',
    image_url: ''
  }
}
</script>