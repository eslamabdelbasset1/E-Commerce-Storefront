import { defineStore } from 'pinia'
import { api } from '@/api'
import { useAuthStore } from './auth'

export const useWishlistStore = defineStore('wishlist', {
    state: () => ({
        wishlist: [],
        wishlistCount: 0,
        loading: false,
        error: null
    }),

    getters: {
        isLoading: (state) => state.loading,
        hasError: (state) => state.error !== null,
        isInWishlist: (state) => (productId) => {
            if (!Array.isArray(state.wishlist)) {
                return false
            }
            return state.wishlist.some(item => item.id === productId)
        }
    },

    actions: {
        async fetchWishlist() {
            const authStore = useAuthStore()
            if (!authStore.isAuthenticated) {
                this.wishlist = []
                this.wishlistCount = 0
                return { success: false, message: 'Not authenticated' }
            }

            this.loading = true
            this.error = null

            try {
                const response = await api.get('/wishlist')
                // FIX: Access response.data.data instead of response.data
                this.wishlist = Array.isArray(response.data.data) ? response.data.data : []

                this.wishlistCount = this.wishlist.length
                return { success: true }
            } catch (error) {
                console.error('Failed to fetch wishlist:', error)
                this.error = error.response?.data?.message || 'Failed to fetch wishlist'
                this.wishlist = []
                this.wishlistCount = 0
                return {
                    success: false,
                    message: this.error
                }
            } finally {
                this.loading = false
            }
        },

        async addToWishlist(productId) {
            this.error = null

            try {
                const response = await api.post(`/wishlist/${productId}`)

                // Refresh the wishlist to get the latest data
                await this.fetchWishlist()

                return {
                    success: true,
                    message: response.data.message || 'Product added to wishlist'
                }
            } catch (error) {
                console.error('Failed to add to wishlist:', error)
                this.error = error.response?.data?.message || 'Failed to add to wishlist'
                return {
                    success: false,
                    message: this.error
                }
            }
        },

        async removeFromWishlist(productId) {
            this.error = null

            try {
                const response = await api.delete(`/wishlist/${productId}`)

                // Remove the product from local state immediately for better UX
                this.wishlist = this.wishlist.filter(item => item.id !== productId)
                this.wishlistCount = this.wishlist.length

                return {
                    success: true,
                    message: response.data.message || 'Product removed from wishlist'
                }
            } catch (error) {
                console.error('Failed to remove from wishlist:', error)
                this.error = error.response?.data?.message || 'Failed to remove from wishlist'
                return {
                    success: false,
                    message: this.error
                }
            }
        },

        clearError() {
            this.error = null
        }
    }
})