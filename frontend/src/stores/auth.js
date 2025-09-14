import { defineStore } from 'pinia'
import { api } from '@/api'
import {useWishlistStore} from "@/stores/wishlist.js";

export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: null,
        isAuthenticated: false,
        token: localStorage.getItem('auth_token') || null
    }),
    getters: {
        isAdmin: (state) => {
            return state.user?.role === 'admin'
        },
        isLoading: (state) => state.loading,
        hasError: (state) => state.error !== null
    },

    actions: {

        async register(userData) {
            try {
                // Then make the POST request to register
                const response = await api.post('/register', userData)

                // Store the token and user data
                this.token = response.data.token
                this.user = response.data.user
                this.isAuthenticated = true

                // Store token in localStorage
                localStorage.setItem('auth_token', this.token)
                localStorage.setItem('user', JSON.stringify(this.user))

                return { success: true }
            } catch (error) {
                console.error('Registration error:', error)

                let errorMessage = 'Registration failed'
                if (error.response?.status === 419) {
                    errorMessage = 'CSRF token validation failed. Please try again.'
                } else if (error.response?.data?.message) {
                    errorMessage = error.response.data.message
                } else if (error.message) {
                    errorMessage = error.message
                }

                return {
                    success: false,
                    message: errorMessage
                }
            }
        },

        async login(credentials) {
            try {
                // Then make the login request
                const response = await api.post('/login', credentials);

                // Store the token and user data
                this.token = response.data.token
                this.user = response.data.user
                this.isAuthenticated = true

                // Store token in localStorage
                localStorage.setItem('auth_token', this.token)
                localStorage.setItem('user', JSON.stringify(this.user))

                return { success: true }
            } catch (error) {
                console.error('Login error:', error)

                let errorMessage = 'Login failed'
                if (error.response?.status === 419) {
                    errorMessage = 'CSRF token validation failed. Please try again.'
                } else if (error.response?.data?.message) {
                    errorMessage = error.response.data.message
                } else if (error.message) {
                    errorMessage = error.message
                }

                return {
                    success: false,
                    message: errorMessage
                }
            }
        },

        async logout() {
            const wishlistStore = useWishlistStore()
            try {
                await api.post('/logout')
                this.clearAuthData()
                return { success: true }
            } catch (error) {
                console.error('Logout error:', error)
                this.clearAuthData()
                return {
                    success: false,
                    message: error.response?.data?.message || 'Logout failed'
                }
            } finally {
                this.user = null
                this.isAuthenticated = false
                localStorage.removeItem('auth_token')
                wishlistStore.clearWishlist()
            }
        },

        clearAuthData() {
            this.user = null
            this.isAuthenticated = false
            this.token = null
            localStorage.removeItem('auth_token')
            localStorage.removeItem('user')
        },

        async fetchUser() {

            this.loading = true
            this.error = null

            try {
                const response = await api.get('/user')
                this.user = response.data
                this.isAuthenticated = true
                return { success: true }
            } catch (error) {
                console.error('Failed to fetch user:', error)
                this.user = null
                this.isAuthenticated = false
                localStorage.removeItem('auth_token')
                this.error = 'Session expired. Please login again.'
                return {
                    success: false,
                    message: this.error
                }
            } finally {
                this.loading = false
            }
        },

        async initialize() {
            // Check if user is logged in (e.g., from localStorage)
            const token = localStorage.getItem('auth_token')
            if (token) {
                this.isAuthenticated = true
                await this.fetchUser() // Fetch user data if token exists
            }
        },
    }
})