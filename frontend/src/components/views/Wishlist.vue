<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-8">
      <h1 class="text-2xl font-bold text-gray-900">Your Wishlist</h1>
      <span v-if="!loading" class="text-gray-600">{{ wishlistCount }} items</span>
    </div>

    <!-- Error Message -->
    <div v-if="wishlistStore.hasError" class="bg-red-50 border border-red-200 rounded-md p-4 mb-6">
      <div class="flex items-center">
        <div class="flex-shrink-0">
          <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
          </svg>
        </div>
        <div class="ml-3">
          <p class="text-sm text-red-700">{{ wishlistStore.error }}</p>
        </div>
        <div class="ml-auto pl-3">
          <button @click="wishlistStore.clearError()" class="text-red-500 hover:text-red-700">
            <span class="sr-only">Dismiss</span>
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      </div>
    </div>

    <div v-if="loading" class="flex justify-center items-center h-64">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
      <span class="ml-3 text-gray-600">Loading your wishlist...</span>
    </div>

    <div v-else-if="wishlist.length === 0" class="text-center py-12">
      <svg class="mx-auto h-24 w-24 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
      </svg>
      <h3 class="mt-4 text-lg font-medium text-gray-900">Your wishlist is empty</h3>
      <p class="mt-2 text-sm text-gray-500">Start shopping to add items you love to your wishlist.</p>
      <div class="mt-6">
        <router-link
            to="/products"
            class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
        >
          <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
          </svg>
          Continue Shopping
        </router-link>
      </div>
    </div>

    <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <div v-for="product in wishlist" :key="product.id" class="bg-white rounded-lg shadow-md overflow-hidden card-hover">
        <router-link :to="`/products/${product.id}`">
          <img
              :src="product.image_url || '/placeholder-product.jpg'"
              :alt="product.name"
              class="w-full h-48 object-cover"
              @error="handleImageError"
          >
        </router-link>
        <div class="p-4">
          <div class="flex items-start justify-between mb-2">
            <h3 class="text-lg font-semibold text-gray-900">
              <router-link :to="`/products/${product.id}`" class="hover:text-indigo-600">
                {{ product.name }}
              </router-link>
            </h3>
            <button
                @click="removeFromWishlist(product.id)"
                class="p-1 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-full transition-colors duration-200"
                :disabled="removingProductId === product.id"
                title="Remove from wishlist"
            >
              <svg
                  v-if="removingProductId !== product.id"
                  class="h-5 w-5"
                  fill="currentColor"
                  viewBox="0 0 24 24"
              >
                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
              </svg>
              <div v-else class="animate-spin h-5 w-5 border-2 border-red-400 border-t-transparent rounded-full"></div>
            </button>
          </div>

          <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ product.description }}</p>

          <div class="flex items-center justify-between mb-3">
            <span class="text-2xl font-bold text-indigo-600">${{ product.price }}</span>
            <span class="text-sm px-2 py-1 rounded-full" :class="product.inventory_count > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'">
              {{ product.inventory_count > 0 ? 'In Stock' : 'Out of Stock' }}
            </span>
          </div>

          <div class="flex space-x-2">
            <button
                @click="addToCart(product.id)"
                :disabled="product.inventory_count === 0 || addingToCartId === product.id"
                :class="[
                  'flex-1 py-2 px-4 rounded-md font-medium transition-colors duration-200',
                  product.inventory_count === 0
                    ? 'bg-gray-300 text-gray-500 cursor-not-allowed'
                    : 'bg-indigo-600 text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500'
                ]"
            >
              <span v-if="addingToCartId !== product.id">Add to Cart</span>
              <span v-else>Adding...</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useWishlistStore } from '@/stores/wishlist'
import { useCartStore } from '@/stores/cart'
import { useNotificationStore } from '@/stores/notification'
import { useAuthStore } from '@/stores/auth'

const wishlistStore = useWishlistStore()
const cartStore = useCartStore()
const notificationStore = useNotificationStore()
const authStore = useAuthStore()

const loading = ref(false)
const removingProductId = ref(null)
const addingToCartId = ref(null)

const wishlist = computed(() => wishlistStore.wishlist)
const wishlistCount = computed(() => wishlistStore.wishlistCount)

onMounted(async () => {
  if (authStore.isAuthenticated) {
    await fetchWishlist()
  }
})

const fetchWishlist = async () => {
  loading.value = true
  const result = await wishlistStore.fetchWishlist()
  loading.value = false

  if (!result.success && result.message) {
    notificationStore.showNotification(result.message, 'error')
  }
}

const addToCart = async (productId) => {
  addingToCartId.value = productId
  const result = await cartStore.addToCart(productId, 1)
  addingToCartId.value = null

  if (result.success) {
    notificationStore.showNotification('Product added to cart', 'success')
  } else {
    notificationStore.showNotification(result.message, 'error')
  }
}

const removeFromWishlist = async (productId) => {
  removingProductId.value = productId
  const result = await wishlistStore.removeFromWishlist(productId)
  removingProductId.value = null

  if (result.success) {
    notificationStore.showNotification(result.message, 'success')
  } else {
    notificationStore.showNotification(result.message, 'error')
  }
}

const handleImageError = (event) => {
  event.target.src = '/placeholder-product.jpg'
}
</script>

<style scoped>
.card-hover {
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card-hover:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>