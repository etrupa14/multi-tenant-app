<template>
  <div>
    <div class="mb-6">
      <NuxtLink
        to="/vendors"
        class="inline-flex items-center text-sm text-gray-500 hover:text-gray-700"
      >
        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Back to Vendors
      </NuxtLink>
    </div>

    <div class="bg-white shadow rounded-lg">
      <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
        <h1 class="text-lg font-medium text-gray-900">Create Vendor</h1>
        <p class="mt-1 text-sm text-gray-500">Fill in the details to create a new vendor.</p>
      </div>

      <div class="px-4 py-5 sm:p-6">
        <VendorForm
          :loading="vendorStore.loading"
          :server-error="serverError"
          submit-label="Create Vendor"
          @submit="handleSubmit"
          @cancel="router.push('/vendors')"
        />
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { VendorFormData } from '~/types/vendor'

definePageMeta({
  middleware: ['auth', 'admin'],
  layout: 'default',
})

const router = useRouter()
const vendorStore = useVendorStore()

const serverError = ref('')

const handleSubmit = async (data: VendorFormData) => {
  serverError.value = ''

  const result = await vendorStore.createVendor(data)

  if (result.success) {
    router.push('/vendors')
  } else {
    serverError.value = result.message || 'Failed to create vendor'
  }
}
</script>
