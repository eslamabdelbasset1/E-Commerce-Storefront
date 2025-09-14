<template>
  <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
    <router-link :to="`/products/${product.id}`">
      <img
          :src="product.image_url || '/placeholder-product.jpg'"
          :alt="product.name"
          class="w-full h-48 object-cover"
      />
    </router-link>
    <div class="p-4">
      <h3 class="text-lg font-semibold text-gray-900 mb-2">
        <router-link :to="`/products/${product.id}`" class="hover:text-indigo-600">
          {{ product.name }}
        </router-link>
      </h3>
      <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ product.description }}</p>
      <div class="flex items-center justify-between">
        <span class="text-2xl font-bold text-indigo-600">${{ product.price }}</span>
        <span class="text-sm text-gray-500" :class="{ 'text-red-500': product.inventory_count === 0 }">
          {{ product.inventory_count }} in stock
        </span>
      </div>
      <div class="mt-4 flex space-x-2">
        <button
            @click="addToCart"
            :disabled="product.inventory_count === 0"
            class="flex-1 bg-indigo-600 text-white py-2 px-4 rounded hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed"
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
</template>

<script setup>
import { computed } from 'vue'
import { useCartStore } from '@/stores/cart'
import { useWishlistStore } from '@/stores/wishlist'
import { useNotificationStore } from '@/stores/notification'
import { useAuthStore } from '@/stores/auth'

const props = defineProps({
  product: {
    type: Object,
    required: true
  }
})

const authStore = useAuthStore()
const cartStore = useCartStore()
const wishlistStore = useWishlistStore()
const notificationStore = useNotificationStore()

const isInWishlist = computed(() => {
  return wishlistStore.isInWishlist(props.product.id)
})

const addToCart = async () => {
  if (!authStore.isAuthenticated) {
    notificationStore.showNotification('Please login to add items to cart', 'error')
    return
  }

  const result = await cartStore.addToCart(props.product.id, 1)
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
    const result = await wishlistStore.removeFromWishlist(props.product.id)
    if (result.success) {
      notificationStore.showNotification('Product removed from wishlist', 'success')
    } else {
      notificationStore.showNotification(result.message, 'error')
    }
  } else {
    const result = await wishlistStore.addToWishlist(props.product.id)
    if (result.success) {
      notificationStore.showNotification('Product added to wishlist', 'success')
    } else {
      notificationStore.showNotification(result.message, 'error')
    }
  }
}
</script>