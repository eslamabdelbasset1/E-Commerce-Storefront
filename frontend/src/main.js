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

// Mount the app
app.mount('#app')