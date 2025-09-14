<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-8">Shopping Cart</h1>

    <div v-if="loading" class="flex justify-center items-center h-64">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
    </div>

    <div v-else-if="!cart" class="text-center py-12">
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
      </svg>
      <h3 class="mt-2 text-sm font-medium text-gray-900">Your cart is empty</h3>
      <p class="mt-1 text-sm text-gray-500">Start shopping to add items to your cart.</p>
      <div class="mt-6">
        <router-link to="/products" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
          Continue Shopping
        </router-link>
      </div>
    </div>

    <div v-else class="lg:grid lg:grid-cols-12 lg:gap-x-12 lg:items-start">
      <div class="lg:col-span-7">
        <div class="bg-white shadow overflow-hidden sm:rounded-md">
          <ul class="divide-y divide-gray-200">
            <li v-for="item in cart.items" :key="item.id" class="p-6">
              <div class="flex items-center">
                <img :src="item.product.image_url || '/placeholder-product.jpg'" :alt="item.product.name" class="flex-shrink-0 h-20 w-20 rounded-md object-cover object-center">
                <div class="ml-6 flex-1">
                  <div class="flex items-start justify-between">
                    <div>
                      <h3 class="text-sm font-medium text-gray-900">
                        {{ item.product.name }}
                      </h3>
                      <p class="mt-1 text-sm text-gray-500">${{ item.price }} each</p>
                      <p class="mt-1 text-sm" :class="item.product.inventory_count < item.quantity ? 'text-red-600' : 'text-green-600'">
                        {{ item.product.inventory_count }} available in stock
                      </p>
                      <p v-if="item.product.inventory_count < item.quantity" class="mt-1 text-sm text-red-600">
                        Only {{ item.product.inventory_count }} available. Please reduce quantity.
                      </p>
                    </div>
                    <p class="text-sm font-medium text-gray-900">${{ (item.price * item.quantity).toFixed(2) }}</p>
                  </div>
                  <div class="mt-4 flex items-center justify-between">
                    <div class="flex items-center">
                      <button @click="updateQuantity(item.id, item.quantity - 1)" :disabled="item.quantity <= 1" class="p-1 rounded-md border border-gray-300 text-gray-400 hover:text-gray-500 disabled:opacity-50">
                        <span class="sr-only">Decrease quantity</span>
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                        </svg>
                      </button>
                      <span class="mx-2 text-sm font-medium text-gray-900">{{ item.quantity }}</span>
                      <button @click="updateQuantity(item.id, item.quantity + 1)" :disabled="item.quantity >= item.product.inventory_count" class="p-1 rounded-md border border-gray-300 text-gray-400 hover:text-gray-500 disabled:opacity-50">
                        <span class="sr-only">Increase quantity</span>
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                      </button>
                    </div>
                    <button @click="removeItem(item.id)" class="text-sm font-medium text-red-600 hover:text-red-500">
                      Remove
                    </button>
                  </div>
                </div>
              </div>
            </li>
          </ul>
        </div>
      </div>

      <div class="mt-16 lg:mt-0 lg:col-span-5">
        <div class="bg-white shadow rounded-lg p-6">
          <h2 class="text-lg font-medium text-gray-900 mb-4">Order summary</h2>
          <dl class="space-y-4">
            <div class="flex items-center justify-between">
              <dt class="text-sm text-gray-600">Subtotal</dt>
              <dd class="text-sm font-medium text-gray-900">${{ cart.total_price }}</dd>
            </div>
            <div class="flex items-center justify-between">
              <dt class="text-sm text-gray-600">Shipping</dt>
              <dd class="text-sm font-medium text-gray-900">$0.00</dd>
            </div>
            <div class="flex items-center justify-between border-t border-gray-200 pt-4">
              <dt class="text-base font-medium text-gray-900">Order total</dt>
              <dd class="text-base font-medium text-gray-900">${{ cart.total_price }}</dd>
            </div>
          </dl>

          <div v-if="hasLowInventory" class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-md">
            <p class="text-sm text-yellow-800">
              ⚠️ Some items have limited inventory. Please review your cart.
            </p>
          </div>

          <div class="mt-6">
            <button
                @click="showCheckout = true"
                :disabled="hasLowInventory"
                class="w-full bg-indigo-600 border border-transparent rounded-md shadow-sm py-3 px-4 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              Checkout
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Checkout Modal -->
    <div v-if="showCheckout" class="fixed inset-0 overflow-y-auto z-50">
      <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
          <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
          <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
              Checkout
            </h3>
            <form @submit.prevent="handleCheckout">
              <div class="mb-4">
                <label for="shipping_address" class="block text-sm font-medium text-gray-700">Shipping Address</label>
                <textarea
                    id="shipping_address"
                    v-model="checkoutForm.shipping_address"
                    required
                    rows="3"
                    class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 sm:text-sm"
                ></textarea>
              </div>
              <div class="mb-4">
                <label for="shipping_phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                <input
                    id="shipping_phone"
                    v-model="checkoutForm.shipping_phone"
                    type="tel"
                    required
                    class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 sm:text-sm"
                >
              </div>
            </form>
          </div>
          <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
            <button
                type="button"
                @click="handleCheckout"
                :disabled="checkoutLoading"
                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50"
            >
              {{ checkoutLoading ? 'Processing...' : 'Complete Order' }}
            </button>
            <button
                type="button"
                @click="showCheckout = false"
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
import { ref, onMounted, computed } from 'vue'
import { useRouter } from 'vue-router'
import { useCartStore } from '@/stores/cart'
import { useNotificationStore } from '@/stores/notification'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const cartStore = useCartStore()
const notificationStore = useNotificationStore()
const authStore = useAuthStore()

const loading = ref(false)
const showCheckout = ref(false)
const checkoutLoading = ref(false)
const checkoutForm = ref({
  shipping_address: '',
  shipping_phone: ''
})

const cart = ref(null)

// Compute if any items have low inventory
const hasLowInventory = computed(() => {
  if (!cart.value?.items) return false
  return cart.value.items.some(item => item.quantity > item.product.inventory_count)
})

onMounted(async () => {
  if (authStore.isAuthenticated) {
    await fetchCart()
  }
})

const fetchCart = async () => {
  loading.value = true
  const result = await cartStore.fetchCart()
  if (result.success) {
    cart.value = cartStore.cart
  }
  loading.value = false
}

const updateQuantity = async (itemId, quantity) => {
  if (quantity < 1) return

  const result = await cartStore.updateQuantity(itemId, quantity)
  if (result.success) {
    cart.value = cartStore.cart
    notificationStore.showNotification('Quantity updated', 'success')
  } else {
    notificationStore.showNotification(result.message, 'error')
  }
}

const removeItem = async (itemId) => {
  const result = await cartStore.removeItem(itemId)
  if (result.success) {
    cart.value = cartStore.cart
    notificationStore.showNotification('Item removed from cart', 'success')
  } else {
    notificationStore.showNotification(result.message, 'error')
  }
}

const handleCheckout = async () => {
  checkoutLoading.value = true
  const result = await cartStore.checkout(checkoutForm.value)
  checkoutLoading.value = false

  if (result.success) {
    notificationStore.showNotification('Order placed successfully!', 'success')
    showCheckout.value = false
    await router.push('/orders')
  } else {
    notificationStore.showNotification(result.message, 'error')
  }
}
</script>