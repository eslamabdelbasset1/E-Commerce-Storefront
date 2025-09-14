<!-- src/components/NotificationContainer.vue -->
<template>
  <div class="fixed inset-0 flex flex-col items-end justify-start p-4 pointer-events-none z-50">
    <transition-group
        name="notification"
        tag="div"
        class="w-full max-w-sm space-y-2"
    >
      <div
          v-for="notification in notifications"
          :key="notification.id"
          class="relative flex items-center w-full p-4 rounded-lg shadow-lg pointer-events-auto transform transition-all duration-300"
          :class="notificationClasses(notification.type)"
          @mouseenter="pauseAutoRemove(notification.id)"
          @mouseleave="resumeAutoRemove(notification.id)"
      >
        <!-- Icon -->
        <div class="flex-shrink-0">
          <svg
              v-if="notification.type === 'success'"
              class="w-6 h-6 text-green-500"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
              xmlns="http://www.w3.org/2000/svg"
          >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
          </svg>
          <svg
              v-else-if="notification.type === 'error'"
              class="w-6 h-6 text-red-500"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
              xmlns="http://www.w3.org/2000/svg"
          >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
          <svg
              v-else-if="notification.type === 'warning'"
              class="w-6 h-6 text-yellow-500"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
              xmlns="http://www.w3.org/2000/svg"
          >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
          </svg>
          <svg
              v-else
              class="w-6 h-6 text-blue-500"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
              xmlns="http://www.w3.org/2000/svg"
          >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
        </div>

        <!-- Message -->
        <div class="ml-3 flex-1">
          <p class="text-sm font-medium" :class="textClasses(notification.type)">
            {{ notification.message }}
          </p>
        </div>

        <!-- Close button -->
        <button
            class="flex-shrink-0 ml-4 text-gray-400 hover:text-gray-500 focus:outline-none"
            @click="removeNotification(notification.id)"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>

        <!-- Progress bar (optional) -->
        <div
            v-if="notification.duration > 0"
            class="absolute bottom-0 left-0 right-0 h-1 bg-current opacity-25 rounded-b-lg"
            :style="`animation: progressBar ${notification.duration}ms linear;`"
        ></div>
      </div>
    </transition-group>
  </div>
</template>

<script setup>
import { useNotificationStore } from '@/stores/notification'
import { onUnmounted } from 'vue'

const notificationStore = useNotificationStore()
const { notifications, removeNotification } = notificationStore

// Store timeouts for pausing/resuming
const timeouts = new Map()

const notificationClasses = (type) => {
  const baseClasses = 'bg-white border'

  switch (type) {
    case 'success':
      return `${baseClasses} border-green-200`
    case 'error':
      return `${baseClasses} border-red-200`
    case 'warning':
      return `${baseClasses} border-yellow-200`
    default:
      return `${baseClasses} border-blue-200`
  }
}

const textClasses = (type) => {
  switch (type) {
    case 'success':
      return 'text-green-800'
    case 'error':
      return 'text-red-800'
    case 'warning':
      return 'text-yellow-800'
    default:
      return 'text-blue-800'
  }
}

const pauseAutoRemove = (id) => {
  const notification = notifications.value.find(n => n.id === id)
  if (notification && notification.duration > 0) {
    // Clear the timeout
    if (timeouts.has(id)) {
      clearTimeout(timeouts.get(id))
      timeouts.delete(id)
    }
  }
}

const resumeAutoRemove = (id) => {
  const notification = notifications.value.find(n => n.id === id)
  if (notification && notification.duration > 0) {
    // Set a new timeout
    const timeoutId = setTimeout(() => {
      removeNotification(id)
      timeouts.delete(id)
    }, notification.duration)

    timeouts.set(id, timeoutId)
  }
}

// Clean up any remaining timeouts when component is destroyed
onUnmounted(() => {
  timeouts.forEach((timeoutId, id) => {
    clearTimeout(timeoutId)
  })
  timeouts.clear()
})
</script>

<style scoped>
.notification-enter-from,
.notification-leave-to {
  opacity: 0;
  transform: translateX(100%);
}

.notification-enter-to,
.notification-leave-from {
  opacity: 1;
  transform: translateX(0);
}

.notification-enter-active {
  transition: all 0.3s ease-out;
}

.notification-leave-active {
  transition: all 0.3s ease-in;
  position: absolute;
}

@keyframes progressBar {
  from {
    width: 100%;
  }
  to {
    width: 0%;
  }
}
</style>