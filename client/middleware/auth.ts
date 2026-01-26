export default defineNuxtRouteMiddleware(async (to, from) => {
  // Skip auth check on server-side - let client handle it
  if (import.meta.server) {
    return
  }

  const authStore = useAuthStore()

  // Initialize auth from localStorage if not already done
  if (!authStore.token) {
    await authStore.initializeAuth()
  }

  // If still not authenticated after init, redirect to login
  if (!authStore.isAuthenticated) {
    return navigateTo('/login')
  }
})
