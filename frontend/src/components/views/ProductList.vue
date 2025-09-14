<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col md:flex-row gap-8">
      <!-- Filters sidebar -->
      <div class="w-full md:w-64 flex-shrink-0">
        <div class="bg-white p-4 rounded-lg shadow-md">
          <h2 class="text-lg font-semibold mb-4">Filters</h2>

          <!-- Category filter -->
          <div class="mb-6">
            <h3 class="font-medium mb-2">Categories</h3>
            <div v-for="category in categories" :key="category.id" class="ml-4">
              <label class="flex items-center">
                <input
                    type="radio"
                    name="category"
                    :value="category.id"
                    v-model="filters.category_id"
                    class="mr-2"
                >
                {{ category.name }}
              </label>
              <div v-for="child in category.children" :key="child.id" class="ml-6">
                <label class="flex items-center">
                  <input
                      type="radio"
                      name="category"
                      :value="child.id"
                      v-model="filters.category_id"
                      class="mr-2"
                  >
                  {{ child.name }}
                </label>
              </div>
            </div>
            <button
                v-if="filters.category_id"
                @click="filters.category_id = null"
                class="text-sm text-indigo-600 mt-2"
            >
              Clear category
            </button>
          </div>

          <!-- Price filter -->
          <div class="mb-6">
            <h3 class="font-medium mb-2">Price Range</h3>
            <div class="flex space-x-2">
              <input
                  type="number"
                  placeholder="Min"
                  v-model="filters.min_price"
                  class="w-full border-gray-300 rounded-md shadow-sm"
              >
              <input
                  type="number"
                  placeholder="Max"
                  v-model="filters.max_price"
                  class="w-full border-gray-300 rounded-md shadow-sm"
              >
            </div>
          </div>

          <!-- Search -->
          <div class="mb-6">
            <h3 class="font-medium mb-2">Search</h3>
            <input
                type="text"
                placeholder="Product name..."
                v-model="filters.search"
                class="w-full border-gray-300 rounded-md shadow-sm"
            >
          </div>

          <button
              @click="applyFilters"
              class="w-full bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700"
          >
            Apply Filters
          </button>
        </div>
      </div>

      <!-- Products grid -->
      <div class="flex-1">
        <div class="flex justify-between items-center mb-6">
          <h1 class="text-2xl font-bold text-gray-900">Products</h1>
          <div class="text-sm text-gray-500">
            Showing {{ products.length }} products
          </div>
        </div>

        <div v-if="loading" class="flex justify-center items-center h-64">
          <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
        </div>

        <div v-else-if="products.length === 0" class="text-center py-12">
          <p class="text-gray-500">No products found matching your criteria.</p>
        </div>

        <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          <ProductCard
              v-for="product in products"
              :key="product.id"
              :product="product"
          />
        </div>

        <!-- Pagination -->
        <div v-if="pagination && pagination.total > pagination.per_page" class="mt-8 flex justify-center">
          <nav class="flex items-center space-x-2">
            <button
                v-for="(link, index) in pagination.links"
                :key="index"
                @click="loadPage(link.url)"
                :disabled="!link.url || link.active"
                class="px-3 py-1 rounded-md text-sm font-medium"
                :class="{
                'bg-indigo-600 text-white': link.active,
                'text-gray-500 hover:text-gray-700': !link.active && link.url,
                'text-gray-400 cursor-not-allowed': !link.url
              }"
                v-html="link.label"
            ></button>
          </nav>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { api } from '@/api'
import ProductCard from './../../components/views/ProductCard.vue'

const products = ref([])
const categories = ref([])
const loading = ref(false)
const pagination = ref(null)
const filters = ref({
  category_id: null,
  min_price: null,
  max_price: null,
  search: null
})

onMounted(async () => {
  await fetchCategories()
  await fetchProducts()
})

const fetchCategories = async () => {
  try {
    const response = await api.get('/categories')
    categories.value = response.data
  } catch (error) {
    console.error('Failed to fetch categories:', error)
  }
}

const fetchProducts = async (url = null) => {
  loading.value = true
  try {
    const endpoint = url || '/products'
    const params = url ? {} : { ...filters.value }

    const response = await api.get(endpoint, { params })
    products.value = response.data.data
    pagination.value = {
      current_page: response.data.current_page,
      last_page: response.data.last_page,
      per_page: response.data.per_page,
      total: response.data.total,
      links: response.data.links
    }
  } catch (error) {
    console.error('Failed to fetch products:', error)
  } finally {
    loading.value = false
  }
}

const applyFilters = () => {
  fetchProducts()
}

const loadPage = (url) => {
  if (url) {
    fetchProducts(url)
  }
}
</script>