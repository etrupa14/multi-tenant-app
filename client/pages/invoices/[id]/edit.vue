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

    <!-- Loading State -->
    <div v-if="loading" class="flex justify-center py-12">
      <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
      </svg>
    </div>

    <!-- Not Found -->
    <div v-else-if="notFound" class="text-center py-12">
      <h3 class="text-lg font-medium text-gray-900">Invoice not found</h3>
      <p class="mt-1 text-sm text-gray-500">The invoice you're looking for doesn't exist.</p>
      <NuxtLink
        to="/invoices"
        class="mt-4 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700"
      >
        Go to Invoices
      </NuxtLink>
    </div>

    <!-- Edit Form -->
    <div v-else class="bg-white shadow rounded-lg">
      <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
        <h1 class="text-lg font-medium text-gray-900">Edit Invoice #{{ invoiceId }}</h1>
        <p class="mt-1 text-sm text-gray-500">Update the invoice details below.</p>
      </div>

      <div class="px-4 py-5 sm:p-6">
        <InvoiceForm
          :initial-data="initialData"
          :loading="invoiceStore.loading"
          :server-error="serverError"
          submit-label="Update Invoice"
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

const route = useRoute()
const router = useRouter()
const authStore = useAuthStore()
const invoiceStore = useInvoiceStore()

const invoiceId = computed(() => Number(route.params.id))
const loading = ref(true)
const notFound = ref(false)
const serverError = ref('')
const initialData = ref<Partial<InvoiceFormData>>({})

// Check if user is admin and fetch invoice
onMounted(async () => {
  if (!authStore.isAdmin) {
    router.push('/invoices')
    return
  }

  const result = await invoiceStore.fetchInvoice(invoiceId.value)

  if (result.success && result.data) {
    initialData.value = {
      vendor_name: result.data.vendor_name,
      amount: result.data.amount,
      status: result.data.status,
    }
  } else {
    notFound.value = true
  }

  loading.value = false
})

const handleSubmit = async (data: InvoiceFormData) => {
  serverError.value = ''

  const result = await invoiceStore.updateInvoice(invoiceId.value, data)

  if (result.success) {
    router.push('/invoices')
  } else {
    serverError.value = result.message || 'Failed to update invoice'
  }
}

// Cleanup on unmount
onUnmounted(() => {
  invoiceStore.clearCurrentInvoice()
})
</script>
