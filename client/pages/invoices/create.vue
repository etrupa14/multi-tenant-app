<template>
  <div>
    <div class="mb-6">
      <NuxtLink
        to="/invoices"
        class="inline-flex items-center text-sm text-gray-500 hover:text-gray-700"
      >
        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Back to Invoices
      </NuxtLink>
    </div>

    <div class="bg-white shadow rounded-lg">
      <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
        <h1 class="text-lg font-medium text-gray-900">Create Invoice</h1>
        <p class="mt-1 text-sm text-gray-500">Fill in the details to create a new invoice.</p>
      </div>

      <div class="px-4 py-5 sm:p-6">
        <InvoiceForm
          :loading="invoiceStore.loading"
          :server-error="serverError"
          submit-label="Create Invoice"
          @submit="handleSubmit"
          @cancel="router.push('/invoices')"
        />
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { InvoiceFormData } from '~/types/invoice'

definePageMeta({
  middleware: 'auth',
  layout: 'default',
})

const router = useRouter()
const authStore = useAuthStore()
const invoiceStore = useInvoiceStore()

const serverError = ref('')

// Check if user is admin
onMounted(() => {
  if (!authStore.isAdmin) {
    router.push('/invoices')
  }
})

const handleSubmit = async (data: InvoiceFormData) => {
  serverError.value = ''

  const result = await invoiceStore.createInvoice(data)

  if (result.success) {
    router.push('/invoices')
  } else {
    serverError.value = result.message || 'Failed to create invoice'
  }
}
</script>
