<template>
  <div>
    <div class="mb-6">
      <h3 class="text-2xl font-bold text-gray-900">
        Dashboard
      </h3>
      <p class="mt-1 text-sm text-gray-500">
        Welcome to CPRAS Billing System
      </p>
    </div>

    <!-- Recent Invoices -->
    <div class="bg-white shadow sm:rounded-lg mb-6">
      <div class="px-4 py-5 sm:px-6 border-b border-gray-200 flex justify-between items-center">
        <div>
          <h3 class="text-lg leading-6 font-medium text-gray-900">
            Recent Invoices
          </h3>
          <p class="mt-1 text-sm text-gray-500">
            Your organization's latest invoices
          </p>
        </div>
        <NuxtLink
          to="/invoices"
          class="text-sm text-indigo-600 hover:text-indigo-900"
        >
          View all
        </NuxtLink>
      </div>

      <!-- Loading State -->
      <LoadingSpinner v-if="invoiceStore.loading" />

      <!-- Invoice Table -->
      <InvoiceTable
        v-else
        :invoices="invoiceStore.invoices"
        :is-admin="authStore.isAdmin"
        :show-actions="false"
      />
    </div>

    <!-- Quick Actions -->
    <div class="bg-white shadow sm:rounded-lg">
      <div class="px-4 py-5 sm:p-6">
        <h3 class="text-lg leading-6 font-medium text-gray-900">
          Quick Actions
        </h3>
        <div class="mt-5">
          <div class="flex flex-col sm:flex-row gap-4">
            <NuxtLink
              to="/invoices"
              class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700"
            >
              View All Invoices
            </NuxtLink>
            <ClientOnly>
              <NuxtLink
                v-if="authStore.isAdmin"
                to="/invoices/create"
                class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
              >
                Create New Invoice
              </NuxtLink>
            </ClientOnly>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
definePageMeta({
  middleware: 'auth',
  layout: 'default',
})

const authStore = useAuthStore()
const invoiceStore = useInvoiceStore()

// Fetch recent invoices on mount
onMounted(async () => {
  await invoiceStore.fetchInvoices({ per_page: 5 })
})

// Cleanup on unmount
onUnmounted(() => {
  invoiceStore.clearInvoices()
})
</script>
