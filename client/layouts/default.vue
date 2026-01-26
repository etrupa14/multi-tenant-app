<template>
  <ClientOnly>
    <div class="min-h-screen bg-gray-100">
      <!-- Top Header Bar with Organization Info -->
      <div v-if="authStore.user" class="bg-indigo-700 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div class="flex justify-between items-center py-2 text-sm">
            <div>
              <span class="font-medium">{{ authStore.user.organization?.name }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Navigation -->
      <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div class="flex justify-between h-16">
            <div class="flex">
              <div class="flex-shrink-0 flex items-center">
                <NuxtLink to="/dashboard" class="text-xl font-bold text-indigo-600">
                  CPRAS
                </NuxtLink>
              </div>
              <div class="ml-6 flex space-x-8">
                <NuxtLink
                  to="/dashboard"
                  class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                  :class="isActive('/dashboard')
                    ? 'border-indigo-500 text-gray-900'
                    : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'"
                >
                  Dashboard
                </NuxtLink>
                <NuxtLink
                  to="/invoices"
                  class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                  :class="isActive('/invoices')
                    ? 'border-indigo-500 text-gray-900'
                    : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'"
                >
                  Invoices
                </NuxtLink>
              </div>
            </div>
            <div class="flex items-center">
              <!-- Profile Dropdown -->
              <div class="relative">
                <button
                  @click="showProfileMenu = !showProfileMenu"
                  class="flex items-center space-x-3 px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-100 focus:outline-none"
                >
                  <div class="text-right">
                    <div class="font-medium text-gray-900">{{ authStore.user?.name }}</div>
                    <div class="text-xs text-gray-500">{{ authStore.user?.role }}</div>
                  </div>
                  <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                  </svg>
                </button>

                <!-- Dropdown Menu -->
                <div
                  v-if="showProfileMenu"
                  class="absolute right-0 mt-2 w-64 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-200"
                >
                  <div class="px-4 py-3 border-b border-gray-200">
                    <p class="text-sm font-medium text-gray-900">{{ authStore.user?.name }}</p>
                    <p class="text-sm text-gray-500">{{ authStore.user?.email }}</p>
                    <p class="text-xs text-gray-400 mt-1">Organization: {{ authStore.user?.organization?.name }}</p>
                    <span class="inline-block mt-2 px-2 py-1 rounded text-xs font-medium" :class="{
                      'bg-purple-100 text-purple-800': authStore.isAdmin,
                      'bg-blue-100 text-blue-800': authStore.isAccountant,
                    }">
                      {{ authStore.user?.role }}
                    </span>
                  </div>
                  <button
                    @click="handleLogout"
                    class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                  >
                    Logout
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </nav>

      <!-- Page Content -->
      <main>
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
          <slot />
        </div>
      </main>
    </div>
  </ClientOnly>
</template>

<script setup lang="ts">
const authStore = useAuthStore()
const router = useRouter()
const route = useRoute()

const showProfileMenu = ref(false)

const isActive = (path: string) => {
  return route.path === path || route.path.startsWith(path + '/')
}

const handleLogout = async () => {
  showProfileMenu.value = false
  await authStore.logout()
  router.push('/login')
}

// Close dropdown when clicking outside
onMounted(() => {
  const handleClickOutside = (event: MouseEvent) => {
    const target = event.target as HTMLElement
    if (!target.closest('.relative')) {
      showProfileMenu.value = false
    }
  }
  document.addEventListener('click', handleClickOutside)
  onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside)
  })
})
</script>
