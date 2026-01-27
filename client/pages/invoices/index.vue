<template>
  <div>
    <div class="flex items-center justify-between mb-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Invoices</h1>
        <p class="mt-1 text-sm text-gray-500">
          Manage your organization's invoices
        </p>
      </div>
      <ClientOnly>
        <div v-if="authStore.isAdmin">
          <NuxtLink
            to="/invoices/create"
            class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700"
          >
            Create Invoice
          </NuxtLink>
        </div>
      </ClientOnly>
    </div>

    <!-- Filters -->
    <InvoiceFilters @filter="handleFilter" />

    <!-- Loading State -->
    <div v-if="invoiceStore.loading" class="flex justify-center py-12">
      <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
      </svg>
    </div>

    <!-- Invoice Table -->
    <div v-else class="bg-white shadow rounded-lg overflow-hidden">
      <InvoiceTable
        :invoices="invoiceStore.invoices"
        :is-admin="authStore.isAdmin"
        @view="viewInvoice"
        @edit="editInvoice"
        @delete="confirmDelete"
      />

      <!-- Pagination -->
      <BasePagination
        v-if="invoiceStore.meta.total > 0"
        :current-page="invoiceStore.meta.current_page"
        :last-page="invoiceStore.meta.last_page"
        :total="invoiceStore.meta.total"
        :per-page="invoiceStore.meta.per_page"
        @page-change="handlePageChange"
      />
    </div>

    <!-- View Modal -->
    <BaseModal v-model="showViewModal" :title="`Invoice #${selectedInvoice?.id}`" size="md">
      <div v-if="selectedInvoice" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-500">Vendor</label>
          <p class="mt-1 text-sm text-gray-900">{{ selectedInvoice.vendor?.name || 'N/A' }}</p>
          <p v-if="selectedInvoice.vendor?.contact_email" class="mt-1 text-xs text-gray-500">
            {{ selectedInvoice.vendor.contact_email }}
          </p>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-500">Amount</label>
          <p class="mt-1 text-sm text-gray-900">${{ parseFloat(selectedInvoice.amount).toFixed(2) }}</p>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-500">Status</label>
          <InvoiceStatusBadge :status="selectedInvoice.status" class="mt-1" />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-500">Created</label>
          <p class="mt-1 text-sm text-gray-900">{{ new Date(selectedInvoice.created_at).toLocaleString() }}</p>
        </div>
      </div>
      <template #footer>
        <BaseButton variant="secondary" @click="showViewModal = false">
          Close
        </BaseButton>
      </template>
    </BaseModal>

    <!-- Delete Confirmation Modal -->
    <BaseModal v-model="showDeleteModal" title="Delete Invoice" size="sm">
      <p class="text-sm text-gray-500">
        Are you sure you want to delete invoice #{{ selectedInvoice?.id }}? This action cannot be undone.
      </p>
      <template #footer>
        <BaseButton
          variant="danger"
          :loading="invoiceStore.loading"
          class="ml-3"
          @click="deleteInvoice"
        >
          Delete
        </BaseButton>
        <BaseButton variant="secondary" @click="showDeleteModal = false">
          Cancel
        </BaseButton>
      </template>
    </BaseModal>
  </div>
</template>

<script setup lang="ts">
import type { Invoice, InvoiceFilters } from '~/types/invoice'

definePageMeta({
  middleware: 'auth',
  layout: 'default',
})

const router = useRouter()
const authStore = useAuthStore()
const invoiceStore = useInvoiceStore()

const showViewModal = ref(false)
const showDeleteModal = ref(false)
const selectedInvoice = ref<Invoice | null>(null)
const currentFilters = ref<InvoiceFilters>({})

// Fetch invoices on mount
onMounted(async () => {
  await invoiceStore.fetchInvoices()
})

const handleFilter = async (filters: InvoiceFilters) => {
  currentFilters.value = filters
  await invoiceStore.fetchInvoices({ ...filters, page: 1 })
}

const handlePageChange = async (page: number) => {
  await invoiceStore.fetchInvoices({ ...currentFilters.value, page })
}

const viewInvoice = (invoice: Invoice) => {
  selectedInvoice.value = invoice
  showViewModal.value = true
}

const editInvoice = (invoice: Invoice) => {
  router.push(`/invoices/${invoice.id}/edit`)
}

const confirmDelete = (invoice: Invoice) => {
  selectedInvoice.value = invoice
  showDeleteModal.value = true
}

const deleteInvoice = async () => {
  if (!selectedInvoice.value) return

  const result = await invoiceStore.deleteInvoice(selectedInvoice.value.id)

  if (result.success) {
    showDeleteModal.value = false
    selectedInvoice.value = null
  }
}

// Cleanup on unmount
onUnmounted(() => {
  invoiceStore.clearInvoices()
})
</script>
