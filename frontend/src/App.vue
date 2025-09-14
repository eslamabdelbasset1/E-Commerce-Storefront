<template>
  <div class="min-h-screen flex flex-col bg-gray-50">
    <Navbar />
    <main class="flex-grow">
      <router-view />
    </main>
    <Footer />
    <NotificationContainer />
  </div>
</template>



<script setup>
import Navbar from './components/layout/Navbar.vue'
import Footer from './components/layout/Footer.vue'
import NotificationContainer from './components/layout/NotificationContainer.vue'
import { useAuthStore } from './stores/auth'
import { useWishlistStore } from './stores/wishlist'
import { onMounted, watch } from 'vue'
const authStore = useAuthStore()
const wishlistStore = useWishlistStore()

// Watch for authentication changes to fetch wishlist
watch(
    () => authStore.isAuthenticated,
    (isAuthenticated) => {
      if (isAuthenticated) {
        wishlistStore.fetchWishlist()
      } else {
        // Clear wishlist when user logs out
        wishlistStore.wishlist = []
        wishlistStore.wishlistCount = 0
      }
    },
    { immediate: true } // Run immediately on component mount
)

// Also watch for user data to be loaded
watch(
    () => authStore.user,
    (user) => {
      if (user && authStore.isAuthenticated) {
        wishlistStore.fetchWishlist()
      }
    },
    { immediate: true }
)
</script>