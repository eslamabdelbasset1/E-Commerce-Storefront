<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div v-if="loading" class="flex justify-center items-center h-64">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
    </div>

    <div v-else-if="!order" class="text-center py-12">
      <p class="text-gray-500">Order not found.</p>
    </div>

    <div v-else class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <div class="lg:col-span-2">

        <div class="flex items-center justify-between mb-8">
          <div>
            <h1 class="text-2xl font-bold text-gray-900">Order #{{ order.id }}</h1>
            <p class="text-sm text-gray-500">Placed on {{ formatDate(order.created_at) }}</p>
          </div>
          <span
              class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium"
              :class="statusClass(order.status)"
          >
            {{ order.status }}
          </span>
        </div>


        <!-- Order Items -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
          <div class="px-4 py-5 sm:px-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Order Items</h3>
          </div>
          <div class="border-t border-gray-200">
            <ul class="divide-y divide-gray-200">
              <li v-for="item in order.items" :key="item.id" class="px-4 py-5 sm:px-6">
                <div class="flex items-center">
                  <img :src="item.product.image_url || '/placeholder-product.jpg'" :alt="item.product.name" class="flex-shrink-0 h-16 w-16 rounded-md object-cover">
                  <div class="ml-6 flex-1">
                    <h4 class="text-sm font-medium text-gray-900">{{ item.product.name }}</h4>
                    <p class="text-sm text-gray-500">Quantity: {{ item.quantity }}</p>
                    <p class="text-sm text-gray-500">Price: ${{ item.price }} each</p>
                    <p class="text-sm font-medium text-gray-900">Total: ${{ (item.quantity * item.price).toFixed(2) }}</p>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </div>

        <!-- Customer Information -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
          <div class="px-4 py-5 sm:px-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Customer Information</h3>
          </div>
          <div class="border-t border-gray-200 px-4 py-5 sm:p-6">
            <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
              <div>
                <dt class="text-sm font-medium text-gray-500">Name</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ order.user?.name }}</dd>
              </div>
              <div>
                <dt class="text-sm font-medium text-gray-500">Email</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ order.user?.email }}</dd>
              </div>
              <div>
                <dt class="text-sm font-medium text-gray-500">Shipping Address</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ order.shipping_address }}</dd>
              </div>
              <div>
                <dt class="text-sm font-medium text-gray-500">Phone</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ order.shipping_phone }}</dd>
              </div>
            </dl>
          </div>
        </div>
      </div>

      <div class="space-y-6">
        <!-- Order Summary -->
        <div class="bg-white shadow rounded-lg p-6">
          <h3 class="text-lg font-medium text-gray-900 mb-4">Order Summary</h3>
          <dl class="space-y-3">
            <div class="flex justify-between">
              <dt class="text-sm text-gray-600">Subtotal</dt>
              <dd class="text-sm font-medium text-gray-900">${{ order.total_price }}</dd>
            </div>
            <div class="flex justify-between">
              <dt class="text-sm text-gray-600">Shipping</dt>
              <dd class="text-sm font-medium text-gray-900">$0.00</dd>
            </div>
            <div class="flex justify-between pt-3 border-t border-gray-200">
              <dt class="text-base font-medium text-gray-900">Total</dt>
              <dd class="text-base font-medium text-gray-900">${{ order.total_price }}</dd>
            </div>
          </dl>
        </div>

        <!-- Status Management -->
        <div class="bg-white shadow rounded-lg p-6">
          <h3 class="text-lg font-medium text-gray-900 mb-4">Update Status</h3>
          <div class="space-y-2">
            <button
                v-for="nextStatus in getNextStatuses(order.status)"
                :key="nextStatus"
                @click="updateOrderStatus(nextStatus)"
                class="w-full px-4 py-2 text-sm font-medium rounded-md text-center"
                :class="statusButtonClass(nextStatus)"
            >
              Mark as {{ nextStatus }}
            </button>
          </div>
        </div>

        <!-- Order Timeline -->
        <div class="bg-white shadow rounded-lg p-6">
          <h3 class="text-lg font-medium text-gray-900 mb-4">Order Timeline</h3>
          <div class="space-y-4">
            <div v-for="(event, index) in orderTimeline" :key="index" class="flex items-start">
              <div class="flex-shrink-0">
                <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center">
                  <svg class="h-5 w-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                  </svg>
                </div>
              </div>
              <div class="ml-3">
                <p class="text-sm font-medium text-gray-900">{{ event.status }}</p>
                <p class="text-sm text-gray-500">{{ event.date }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { api } from '@/api'
import { useNotificationStore } from '@/stores/notification'

const route = useRoute()
const router = useRouter()
const notificationStore = useNotificationStore()

const loading = ref(false)
const order = ref(null)

const orderTimeline = computed(() => {
  if (!order.value) return []

  return [
    { status: 'Order Placed', date: formatDate(order.value.created_at) },
    { status: 'Payment Confirmed', date: formatDate(order.value.created_at) },
    { status: order.value.status, date: 'Latest update' }
  ]
})

onMounted(async () => {
  await fetchOrder()
})

const fetchOrder = async () => {
  loading.value = true
  try {
    console.log('Fetching order with ID:', route.params.id)
    const response = await api.get(`/admin/orders/${route.params.id}`)
    order.value = response.data.data
  } catch (error) {
    console.error('Failed to fetch order:', error)
    notificationStore.showNotification('Failed to load order details', 'error')
  } finally {
    loading.value = false
  }
}


const updateOrderStatus = async (newStatus) => {
  try {
    const response = await api.patch(`/admin/orders/${order.value.id}/status`, {
      status: newStatus
    })

    notificationStore.showNotification('Order status updated successfully', 'success')
    order.value = response.data.order
  } catch (error) {
    console.error('Failed to update order status:', error)
    notificationStore.showNotification(
        error.response?.data?.message || 'Failed to update order status',
        'error'
    )
  }
}

const getNextStatuses = (currentStatus) => {
  const statusFlow = {
    pending: ['processing', 'cancelled'],
    processing: ['shipped', 'cancelled'],
    shipped: ['delivered'],
    delivered: ['completed'],
    completed: [],
    cancelled: []
  }

  return statusFlow[currentStatus] || []
}

const statusClass = (status) => {
  const classes = {
    pending: 'bg-yellow-100 text-yellow-800',
    processing: 'bg-blue-100 text-blue-800',
    shipped: 'bg-indigo-100 text-indigo-800',
    delivered: 'bg-purple-100 text-purple-800',
    completed: 'bg-green-100 text-green-800',
    cancelled: 'bg-red-100 text-red-800'
  }
  return classes[status] || 'bg-gray-100 text-gray-800'
}

const statusButtonClass = (status) => {
  const classes = {
    processing: 'bg-blue-100 text-blue-800 hover:bg-blue-200',
    shipped: 'bg-indigo-100 text-indigo-800 hover:bg-indigo-200',
    delivered: 'bg-purple-100 text-purple-800 hover:bg-purple-200',
    completed: 'bg-green-100 text-green-800 hover:bg-green-200',
    cancelled: 'bg-red-100 text-red-800 hover:bg-red-200'
  }
  return classes[status] || 'bg-gray-100 text-gray-800 hover:bg-gray-200'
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
</script>