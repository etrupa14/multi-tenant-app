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
      <div v-if="invoiceStore.loading" class="flex justify-center py-8">
        <svg class="animate-spin h-6 w-6 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
      </div>

      <!-- Invoice Table -->
      <div v-else class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                ID
              </th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Vendor
              </th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Amount
              </th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Status
              </th>
              <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Created
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="invoice in invoiceStore.invoices" :key="invoice.id" class="hover:bg-gray-50">
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                #{{ invoice.id }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                {{ invoice.vendor_name }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                ${{ parseFloat(invoice.amount).toFixed(2) }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <InvoiceStatusBadge :status="invoice.status" />
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ new Date(invoice.created_at).toLocaleDateString() }}
              </td>
            </tr>
            <tr v-if="invoiceStore.invoices.length === 0">
              <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                No invoices found
              </td>
            </tr>
          </tbody>
        </table>
      </div>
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
