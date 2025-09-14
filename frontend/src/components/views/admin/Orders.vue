<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-8">
      <h1 class="text-2xl font-bold text-gray-900">Order Management</h1>
      <div class="flex space-x-4">
        <router-link to="/admin/orders/statistics" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
          View Statistics
        </router-link>
      </div>
    </div>

    <!-- Filters and Search -->
    <div class="bg-white shadow rounded-lg p-6 mb-6">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Status Filter</label>
          <select v-model="filters.status" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="">Select Statuses</option>
            <option value="pending">Pending</option>
            <option value="processing">Processing</option>
            <option value="shipped">Shipped</option>
            <option value="delivered">Delivered</option>
            <option value="completed">Completed</option>
            <option value="cancelled">Cancelled</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
          <input
              v-model="filters.search"
              type="text"
              placeholder="Search orders or customers..."
              class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
          >
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Sort By</label>
          <select v-model="filters.sort_by" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="created_at">Date Created</option>
            <option value="total_price">Total Amount</option>
            <option value="status">Status</option>
          </select>
        </div>
      </div>
    </div>

    <div v-if="loading" class="flex justify-center items-center h-64">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
    </div>

    <div v-else-if="orders.length === 0" class="text-center py-12 bg-white shadow rounded-lg">
      <p class="text-gray-500">No orders found.</p>
    </div>

    <div v-else class="bg-white shadow overflow-hidden sm:rounded-md">
      <ul class="divide-y divide-gray-200">
        <li v-for="order in orders" :key="order.id" class="p-6">
          <div class="flex items-center justify-between">
            <div class="flex-1 min-w-0">
              <div class="flex items-center justify-between">
                <div>
                  <h3 class="text-lg font-semibold text-gray-900">Order #{{ order.id }}</h3>
                  <p class="text-sm text-gray-700">Customer: {{ order.user?.name }} ({{ order.user?.email }})</p>
                  <p class="text-sm text-gray-500">Placed on: {{ formatDate(order.created_at) }}</p>
                </div>
                <div class="text-right">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" :class="statusClass(order.status)">
                    {{ order.status }}
                  </span>
                  <p class="text-lg font-bold text-gray-900 mt-1">${{ order.total_price }}</p>
                </div>
              </div>

              <div class="mt-4">
                <h4 class="text-sm font-medium text-gray-700">Items:</h4>
                <ul class="mt-2 space-y-1">
                  <li v-for="item in order.items" :key="item.id" class="text-sm text-gray-600">
                    {{ item.quantity }} x {{ item.product.name }} - ${{ item.price }} each
                  </li>
                </ul>
              </div>

              <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <h4 class="text-sm font-medium text-gray-700">Shipping Address:</h4>
                  <p class="text-sm text-gray-600">{{ order.shipping_address }}</p>
                </div>
                <div>
                  <h4 class="text-sm font-medium text-gray-700">Contact:</h4>
                  <p class="text-sm text-gray-600">{{ order.shipping_phone }}</p>
                </div>
              </div>
            </div>
          </div>

          <div class="mt-4 flex flex-wrap gap-2">
            <template v-for="nextStatus in getNextStatuses(order.status)" :key="nextStatus">
              <button
                  @click="updateOrderStatus(order.id, nextStatus)"
                  class="px-3 py-1 text-xs font-medium rounded-md"
                  :class="statusButtonClass(nextStatus)"
              >
                Mark as {{ nextStatus }}
              </button>
            </template>

            <router-link
                :to="`/admin/orders/${order.id}`"
                class="px-3 py-1 text-xs font-medium text-indigo-600 bg-indigo-100 rounded-md hover:bg-indigo-200"
            >
              View Details
            </router-link>
          </div>
        </li>
      </ul>
    </div>

    <!-- Pagination -->
    <div v-if="pagination && pagination.total > pagination.per_page" class="mt-6 flex justify-center">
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
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import { api } from '@/api'
import { useNotificationStore } from '@/stores/notification'

const notificationStore = useNotificationStore()

const loading = ref(false)
const orders = ref([])
const pagination = ref(null)

const filters = ref({
  status: '',
  search: '',
  sort_by: 'created_at',
  sort_order: 'desc'
})

// Watch filters and reload orders when they change
watch(filters.value, () => {
  fetchOrders()
}, { deep: true })

onMounted(async () => {
  await fetchOrders()
})

const fetchOrders = async (url = null) => {
  loading.value = true
  try {
    const endpoint = url || '/admin/orders'
    const params = url ? {} : { ...filters.value }

    const response = await api.get(endpoint, { params })
    orders.value = response.data.data
    pagination.value = {
      current_page: response.data.current_page,
      last_page: response.data.last_page,
      per_page: response.data.per_page,
      total: response.data.total,
      links: response.data.links
    }
  } catch (error) {
    console.error('Failed to fetch orders:', error)
    notificationStore.showNotification('Failed to load orders', 'error')
  } finally {
    loading.value = false
  }
}

const updateOrderStatus = async (orderId, newStatus) => {
  console.log(`Updating order ${orderId} to status ${newStatus}`)
  try {
    const response = await api.patch(`/admin/orders/${orderId}/status`, {
      status: newStatus
    })

    notificationStore.showNotification('Order status updated successfully', 'success')

    // Refresh the orders list
    await fetchOrders()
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

const loadPage = (url) => {
  if (url) {
    fetchOrders(url)
  }
}
</script>