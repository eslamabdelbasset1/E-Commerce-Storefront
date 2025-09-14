import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useNotificationStore = defineStore('notification', () => {
    const notifications = ref([])

    const showNotification = (message, type = 'info', duration = 3000) => {
        const id = Date.now() + Math.random()
        const notification = {
            id,
            message,
            type,
            duration
        }

        notifications.value.push(notification)

        // Auto remove notification after duration
        if (duration > 0) {
            setTimeout(() => {
                removeNotification(id)
            }, duration)
        }

        return id
    }

    const removeNotification = (id) => {
        const index = notifications.value.findIndex(n => n.id === id)
        if (index !== -1) {
            notifications.value.splice(index, 1)
        }
    }

    const clearAll = () => {
        notifications.value = []
    }

    return {
        notifications,
        showNotification,
        removeNotification,
        clearAll
    }
})