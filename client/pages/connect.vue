<template>
  <div style="padding: 2rem; font-family: system-ui, sans-serif;">
    <h1>API Connection Test</h1>

    <div style="margin-top: 2rem; padding: 1rem; border: 1px solid #ddd; border-radius: 8px;">
      <div v-if="loading" style="color: #666;">
        Testing connection to backend...
      </div>

      <div v-else-if="apiStatus === 'success'" style="color: #22c55e; font-weight: bold;">
        ✓ Successfully connected to backend API
        <div style="margin-top: 0.5rem; font-size: 0.9rem; color: #666;">
          API URL: {{ config.public.apiUrl }}
        </div>
        <div style="margin-top: 0.5rem; font-size: 0.9rem; color: #666;">
          Response: {{ apiResponse }}
        </div>
      </div>

      <div v-else-if="apiStatus === 'error'" style="color: #ef4444; font-weight: bold;">
        ✗ Failed to connect to backend API
        <div style="margin-top: 0.5rem; font-size: 0.9rem; color: #666;">
          API URL: {{ config.public.apiUrl }}
        </div>
        <div style="margin-top: 0.5rem; font-size: 0.9rem; color: #666;">
          Error: {{ errorMessage }}
        </div>
      </div>

      <button
        @click="testConnection"
        style="margin-top: 1rem; padding: 0.5rem 1rem; background: #3b82f6; color: white; border: none; border-radius: 4px; cursor: pointer;"
      >
        Test Connection Again
      </button>
    </div>

    <div style="margin-top: 2rem;">
      <NuxtLink to="/" style="color: #3b82f6; text-decoration: underline;">
        ← Back to Home
      </NuxtLink>
    </div>
  </div>
</template>

<script setup lang="ts">
const config = useRuntimeConfig()
const loading = ref(true)
const apiStatus = ref<'success' | 'error' | null>(null)
const apiResponse = ref<any>(null)
const errorMessage = ref<string>('')

const testConnection = async () => {
  loading.value = true
  apiStatus.value = null
  errorMessage.value = ''

  try {
    const response = await $fetch(`${config.public.apiUrl}/api/health`)
    apiResponse.value = JSON.stringify(response)
    apiStatus.value = 'success'
  } catch (error: any) {
    apiStatus.value = 'error'
    errorMessage.value = error.message || 'Unknown error'
  } finally {
    loading.value = false
  }
}

// Test connection on mount
onMounted(() => {
  testConnection()
})
</script>
