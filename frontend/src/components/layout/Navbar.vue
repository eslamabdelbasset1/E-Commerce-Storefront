<template>
  <nav class="bg-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4">
      <div class="flex justify-between h-16">
        <div class="flex items-center">
          <router-link to="/" class="flex-shrink-0 font-bold text-xl text-indigo-600">
            E-Commerce Store
          </router-link>
          <div class="hidden md:ml-6 md:flex md:space-x-8">
            <router-link
                to="/products"
                class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                :class="[$route.name === 'Products' ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700']"
            >
              Products
            </router-link>
          </div>
        </div>

        <div class="flex items-center">
          <div class="flex space-x-4">
            <router-link
                v-if="!authStore.isAuthenticated"
                to="/login"
                class="text-gray-700 hover:text-indigo-600 px-3 py-2 rounded-md text-sm font-medium"
            >
              Login
            </router-link>
            <router-link
                v-if="!authStore.isAuthenticated"
                to="/register"
                class="text-gray-700 hover:text-indigo-600 px-3 py-2 rounded-md text-sm font-medium"
            >
              Register
            </router-link>

            <template v-if="authStore.isAuthenticated">
              <router-link
                  to="/cart"
                  class="relative text-gray-700 hover:text-indigo-600 px-3 py-2 rounded-md text-sm font-medium"
              >
                Cart
                <span v-if="cartStore.cartCount > 0" class="absolute -top-1 -right-1 bg-indigo-600 text-white rounded-full text-xs h-5 w-5 flex items-center justify-center">
                  {{ cartStore.cartCount }}
                </span>
              </router-link>

              <router-link
                  to="/wishlist"
                  class="relative text-gray-700 hover:text-indigo-600 px-3 py-2 rounded-md text-sm font-medium"
              >
                Wishlist
                <span v-if="wishlistStore.wishlistCount > 0" class="absolute -top-1 -right-1 bg-indigo-600 text-white rounded-full text-xs h-5 w-5 flex items-center justify-center">
                  {{ wishlistStore.wishlistCount }}
                </span>
              </router-link>

              <router-link
                  to="/orders"
                  class="text-gray-700 hover:text-indigo-600 px-3 py-2 rounded-md text-sm font-medium"
              >
                Orders
              </router-link>

              <div v-if="authStore.isAdmin" class="relative group">
                <button class="text-gray-700 hover:text-indigo-600 px-3 py-2 rounded-md text-sm font-medium">
                  Admin
                </button>
                <div class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-10">
                  <router-link
                      to="/admin"
                      class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                  >
                    Dashboard
                  </router-link>
                  <router-link
                      to="/admin/products"
                      class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                  >
                    Products
                  </router-link>
                  <router-link
                      to="/admin/categories"
                      class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                  >
                    Categories
                  </router-link>
                  <router-link
                      to="/admin/orders"
                      class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                  >
                    Orders
                  </router-link>
                </div>
              </div>

              <div class="relative group">
                <button class="text-gray-700 hover:text-indigo-600 px-3 py-2 rounded-md text-sm font-medium">
                  {{ authStore.user?.name }}
                </button>
                <div class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-10">
                  <button
                      @click="handleLogout"
                      class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                  >
                    Logout
                  </button>
                </div>
              </div>
            </template>
          </div>
        </div>
      </div>
    </div>
  </nav>
</template>

<script setup>
import { useAuthStore } from '@/stores/auth'
import { useCartStore } from '@/stores/cart'
import { useWishlistStore } from '@/stores/wishlist'
import { useNotificationStore } from '@/stores/notification'

const authStore = useAuthStore()
const cartStore = useCartStore()
const wishlistStore = useWishlistStore()
const notificationStore = useNotificationStore()

const handleLogout = async () => {
  const result = await authStore.logout()
  if (result.success) {
    cartStore.clearCart()
    notificationStore.showNotification('Logged out successfully', 'success')
  } else {
    notificationStore.showNotification(result.message, 'error')
  }
}
</script>