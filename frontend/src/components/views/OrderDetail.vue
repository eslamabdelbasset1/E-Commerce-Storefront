<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div v-if="loading" class="flex justify-center items-center h-64">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
    </div>

    <div v-else-if="!order" class="text-center py-12">
      <h3 class="text-lg font-medium text-gray-900">Order not found</h3>
      <p class="mt-1 text-sm text-gray-500">The order you're looking for doesn't exist.</p>
      <div class="mt-6">
        <router-link to="/orders" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700">
          Back to Orders
        </router-link>
      </div>
    </div>

    <div v-else>
      <div class="flex justify-between items-center mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Order #{{ order.id }}</h1>
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" :class="statusClass(order.status)">
          {{ order.status }}
        </span>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
          <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
              <h3 class="text-lg leading-6 font-medium text-gray-900">Order Items</h3>
            </div>
            <div class="border-t border-gray-200">
              <ul class="divide-y divide-gray-200">
                <li v-for="item in order.items" :key="item.id" class="px-4 py-5 sm:px-6">
                  <div class="flex items-center">
                    <img :src="item.product.image_url || '/placeholder-product.jpg'" :alt="item.product.name" class="flex-shrink-0 h-16 w-16 rounded-md object-cover object-center">
                    <div class="ml-6 flex-1">
                      <div class="flex items-start justify-between">
                        <div>
                          <h4 class="text-sm font-medium text-gray-900">{{ item.product.name }}</h4>
                          <p class="mt-1 text-sm text-gray-500">Quantity: {{ item.quantity }}</p>
                        </div>
                        <p class="text-sm font-medium text-gray-900">${{ (item.price * item.quantity).toFixed(2) }}</p>
                      </div>
                    </div>
                  </div>
                </li>
              </ul>
            </div>
          </div>
        </div>

        <div class="space-y-6">
          <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Order Summary</h3>
            <dl class="space-y-4">
              <div class="flex items-center justify-between">
                <dt class="text-sm text-gray-600">Subtotal</dt>
                <dd class="text-sm font-medium text-gray-900">${{ order.total_price }}</dd>
              </div>
              <div class="flex items-center justify-between">
                <dt class="text-sm text-gray-600">Shipping</dt>
                <dd class="text-sm font-medium text-gray-900">$0.00</dd>
              </div>
              <div class="flex items-center justify-between border-t border-gray-200 pt-4">
                <dt class="text-base font-medium text-gray-900">Total</dt>
                <dd class="text-base font-medium text-gray-900">${{ order.total_price }}</dd>
              </div>
            </dl>
          </div>

          <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Shipping Information</h3>
            <dl class="space-y-3">
              <div>
                <dt class="text-sm font-medium text-gray-500">Address</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ order.shipping_address }}</dd>
              </div>
              <div>
                <dt class="text-sm font-medium text-gray-500">Phone</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ order.shipping_phone }}</dd>
              </div>
              <div>
                <dt class="text-sm font-medium text-gray-500">Order Date</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ formatDate(order.created_at) }}</dd>
              </div>
            </dl>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { api } from '@/api'

const route = useRoute()
const loading = ref(false)
const order = ref(null)

onMounted(async () => {
  await fetchOrder()
})

const fetchOrder = async () => {
  loading.value = true
  try {
    const response = await api.get(`/orders/${route.params.id}`)
    order.value = response.data.data
  } catch (error) {
    console.error('Failed to fetch order:', error)
  } finally {
    loading.value = false
  }
}

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

const statusClass = (status) => {
  switch (status) {
    case 'completed':
      return 'bg-green-100 text-green-800'
    case 'pending':
      return 'bg-yellow-100 text-yellow-800'
    case 'cancelled':
      return 'bg-red-100 text-red-800'
    default:
      return 'bg-gray-100 text-gray-800'
  }
}
</script>