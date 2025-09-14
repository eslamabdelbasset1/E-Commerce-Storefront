import { defineStore } from 'pinia'
import { api } from '@/api'
import { useAuthStore } from './auth'

export const useCartStore = defineStore('cart', {
    state: () => ({
        cart: null,
        cartCount: 0
    }),

    getters: {
        cartTotal: (state) => state.cart?.total_price || 0,
        cartItems: (state) => state.cart?.items || [],
        isEmpty: (state) => state.cartCount === 0
    },

    actions: {
        async fetchCart() {
            const authStore = useAuthStore()
            if (!authStore.isAuthenticated) {
                this.cart = null
                this.cartCount = 0
                return { success: false, message: 'Not authenticated' }
            }

            try {
                const response = await api.get('/cart')
                this.cart = response.data.data
                this.cartCount = this.cart.items?.reduce((total, item) => total + item.quantity, 0) || 0

                return { success: true }
            } catch (error) {
                console.error('Failed to fetch cart:', error)
                this.cart = null
                this.cartCount = 0
                return {
                    success: false,
                    message: error.response?.data?.message || 'Failed to fetch cart'
                }
            }
        },

        async addToCart(productId, quantity = 1) {
            try {
                const response = await api.post('/cart', {
                    product_id: productId,
                    quantity: quantity
                })

                // Refresh the wishlist to get the latest data
                await this.fetchCart()

                return {
                    success: true,
                    message: response.data.message || 'Product added to cart'
                }

            } catch (error) {
                console.error('Failed to add to cart:', error)
                return {
                    success: false,
                    message: error.response?.data?.message || 'Failed to add to cart'
                }
            }
        },

        async updateQuantity(itemId, quantity) {
            if (quantity < 1) {
                // If quantity is 0 or less, remove the item instead
                return this.removeItem(itemId)
            }

            try {
                const response = await api.patch(`/cart/${itemId}`, { quantity })
                this.cart = response.data.data
                this.cartCount = this.cart.items.reduce((total, item) => total + item.quantity, 0)
                return { success: true }
            } catch (error) {
                console.error('Failed to update quantity:', error)
                return {
                    success: false,
                    message: error.response?.data?.message || 'Failed to update quantity'
                }
            }
        },

        async removeItem(itemId) {
            try {
                const response = await api.delete(`/cart/${itemId}`)
                this.cart = response.data.data
                this.cartCount = this.cart.items.reduce((total, item) => total + item.quantity, 0)
                return { success: true }
            } catch (error) {
                console.error('Failed to remove item:', error)
                return {
                    success: false,
                    message: error.response?.data?.message || 'Failed to remove item'
                }
            }
        },

        async checkout(checkoutData) {
            try {
                const response = await api.post('/checkout', checkoutData)
                this.cart = null
                this.cartCount = 0
                return { success: true, order: response.data }
            } catch (error) {
                console.error('Checkout failed:', error)

                // Handle inventory errors specifically
                let errorMessage = 'Checkout failed'
                if (error.response?.status === 422 && error.response?.data?.message) {
                    errorMessage = error.response.data.message
                } else if (error.response?.data?.message) {
                    errorMessage = error.response.data.message
                }

                return {
                    success: false,
                    message: errorMessage,
                    data: error.response?.data
                }
            }
        },

        clearCart() {
            this.cart = null
            this.cartCount = 0
        }
    }
})