import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

// Public views
import ProductList from '@/components/views/ProductList.vue'
import ProductDetail from '@/components/views/ProductDetail.vue'

import Login from '@/components/views/Login.vue'
import Register from '@/components/views/Register.vue'

// Authenticated views
import Cart from '@/components/views/Cart.vue'
import Wishlist from '@/components/views/Wishlist.vue'
import Orders from '@/components/views/Orders.vue'
import OrderDetail from '@/components/views/OrderDetail.vue'

// Admin views
import AdminDashboard from '@/components/views/admin/Dashboard.vue'
import AdminProducts from '@/components/views/admin/Products.vue'
import AdminCategories from '@/components/views/admin/Categories.vue'
import AdminOrders from '@/components/views/admin/Orders.vue'
import AdminOrderDetail from '@/components/views/admin/OrderDetail.vue'
import AdminOrderStatistics from '@/components/views/admin/OrderStatistics.vue'


const routes = [
    // Public routes
    { path: '/', name: 'Home', component: ProductList },
    { path: '/products', name: 'Products', component: ProductList },
    { path: '/products/:id', name: 'ProductDetail', component: ProductDetail },
    { path: '/login', name: 'Login', component: Login, meta: { guestOnly: true } },
    { path: '/register', name: 'Register', component: Register, meta: { guestOnly: true } },

    // Authenticated routes
    { path: '/cart', name: 'Cart', component: Cart, meta: { requiresAuth: true } },
    { path: '/wishlist', name: 'Wishlist', component: Wishlist, meta: { requiresAuth: true } },
    { path: '/orders', name: 'Orders', component: Orders, meta: { requiresAuth: true } },
    { path: '/orders/:id', name: 'OrderDetail', component: OrderDetail, meta: { requiresAuth: true } },

    // Admin routes
    { path: '/admin', name: 'AdminDashboard', component: AdminDashboard, meta: { requiresAuth: true, requiresAdmin: true } },
    { path: '/admin/products', name: 'AdminProducts', component: AdminProducts, meta: { requiresAuth: true, requiresAdmin: true } },
    { path: '/admin/categories', name: 'AdminCategories', component: AdminCategories, meta: { requiresAuth: true, requiresAdmin: true } },
    { path: '/admin/orders', name: 'AdminOrders', component: AdminOrders, meta: { requiresAuth: true, requiresAdmin: true } },
    { path: '/admin/orders/:id', name: 'AdminOrderDetail', component: AdminOrderDetail, meta: { requiresAuth: true, requiresAdmin: true } },
    { path: '/admin/orders/statistics', name: 'AdminOrderStatistics', component: AdminOrderStatistics, meta: { requiresAuth: true, requiresAdmin: true } },
]

const router = createRouter({
    history: createWebHistory(),
    routes
})

// Store the auth store instance
let authStore = null

router.beforeEach(async (to, from, next) => {
    // Initialize auth store if not already done
    if (!authStore) {
        authStore = useAuthStore()
        // Initialize the store (load user from localStorage)
        await authStore.initialize()
    }

    // Check if route requires authentication
    if (to.meta.requiresAuth && !authStore.isAuthenticated) {
        next({ name: 'Login', query: { redirect: to.fullPath } })
        return
    }

    // Check if route requires admin role
    if (to.meta.requiresAdmin) {
        // Make sure user data is loaded
        if (!authStore.user) {
            // Try to fetch user data if not loaded
            await authStore.fetchUser()
        }

        if (!authStore.isAdmin) {
            // Show notification or redirect with message
            next({ name: 'Home' })
            return
        }
    }

    // Check if route is for guests only
    if (to.meta.guestOnly && authStore.isAuthenticated) {
        next({ name: 'Home' })
        return
    }

    next()
})

export default router