import { createApp } from 'vue'
import { createPinia } from 'pinia'
import router from './router'
import './style.css'
import App from './App.vue'

const app = createApp(App)
const pinia = createPinia()

// Use Pinia first
app.use(pinia)

// Use router
app.use(router)

// Now initialize stores AFTER pinia is mounted
// import { useWishlistStore } from '@/stores/wishlist'

// Initialize wishlist store
// const wishlistStore = useWishlistStore()
// wishlistStore.initializeWishlist()

// Mount the app
app.mount('#app')