<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" v-if="product">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
      <div class="md:flex">
        <div class="md:flex-shrink-0 md:w-1/2">
          <img
              :src="product.image_url || '/placeholder-product.jpg'"
              :alt="product.name"
              class="h-96 w-full object-cover md:h-full"
          />
        </div>
        <div class="p-8 md:w-1/2">
          <div class="uppercase tracking-wide text-sm text-indigo-600 font-semibold">
            {{ product.category?.name }}
          </div>
          <h1 class="mt-2 text-2xl font-bold text-gray-900">{{ product.name }}</h1>
          <p class="mt-3 text-gray-600">{{ product.description }}</p>

          <div class="mt-6">
            <span class="text-3xl font-bold text-indigo-600">${{ product.price }}</span>
            <span class="ml-4 text-sm" :class="product.inventory_count > 0 ? 'text-green-600' : 'text-red-600'">
              {{ product.inventory_count > 0 ? 'In stock' : 'Out of stock' }}
            </span>
          </div>

          <div class="mt-8 flex space-x-4">
            <div class="flex-1">
              <input
                  type="number"
                  min="1"
                  :max="product.inventory_count"
                  v-model.number="quantity"
                  class="w-full border-gray-300 rounded-md shadow-sm"
                  :disabled="product.inventory_count === 0"
              >
            </div>
            <button
                @click="addToCart"
                :disabled="product.inventory_count === 0"
                class="flex-1 bg-indigo-600 text-white py-2 px-6 rounded-md hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              Add to Cart
            </button>
            <button
                @click="toggleWishlist"
                class="p-2 text-gray-500 hover:text-red-500 rounded-full hover:bg-gray-100"
                :class="{ 'text-red-500': isInWishlist }"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
              </svg>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div v-else-if="loading" class="flex justify-center items-center h-64">
    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
  </div>

  <div v-else class="text-center py-12">
    <p class="text-gray-500">Product not found.</p>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { api } from '@/api'
import { useCartStore } from '@/stores/cart'
import { useWishlistStore } from '@/stores/wishlist'
import { useNotificationStore } from '@/stores/notification'
import { useAuthStore } from '@/stores/auth'

const route = useRoute()
const product = ref(null)
const loading = ref(true)
const quantity = ref(1)

const authStore = useAuthStore()
const cartStore = useCartStore()
const wishlistStore = useWishlistStore()
const notificationStore = useNotificationStore()

const isInWishlist = computed(() => {
  return product.value ? wishlistStore.isInWishlist(product.value.id) : false
})

onMounted(async () => {
  await fetchProduct()
})

const fetchProduct = async () => {
  try {
    const response = await api.get(`/products/${route.params.id}`)
    product.value = response.data.data
  } catch (error) {
    console.error('Failed to fetch product:', error)
  } finally {
    loading.value = false
  }
}

const addToCart = async () => {
  if (!authStore.isAuthenticated) {
    notificationStore.showNotification('Please login to add items to cart', 'error')
    return
  }

  const result = await cartStore.addToCart(product.value.id, quantity.value)
  if (result.success) {
    notificationStore.showNotification('Product added to cart', 'success')
  } else {
    notificationStore.showNotification(result.message, 'error')
  }
}

const toggleWishlist = async () => {
  if (!authStore.isAuthenticated) {
    notificationStore.showNotification('Please login to manage your wishlist', 'error')
    return
  }

  if (isInWishlist.value) {
    const result = await wishlistStore.removeFromWishlist(product.value.id)
    if (result.success) {
      notificationStore.showNotification('Product removed from wishlist', 'success')
    } else {
      notificationStore.showNotification(result.message, 'error')
    }
  } else {
    const result = await wishlistStore.addToWishlist(product.value.id)
    if (result.success) {
      notificationStore.showNotification('Product added to wishlist', 'success')
    } else {
      notificationStore.showNotification(result.message, 'error')
    }
  }
}
</script>