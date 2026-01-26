export default defineNuxtRouteMiddleware(async (to, from) => {
  // Skip on server-side
  if (import.meta.server) {
    return
  }

  const authStore = useAuthStore()

  // Wait for auth to initialize if needed
  if (!authStore.token) {
    await authStore.initializeAuth()
  }

  // Redirect if not admin
  if (!authStore.isAdmin) {
    return navigateTo('/invoices')
  }
})
