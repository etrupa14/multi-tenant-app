<template>
  <div>
    <div class="flex items-center justify-between mb-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Vendors</h1>
        <p class="mt-1 text-sm text-gray-500">
          Manage your organization's vendors
        </p>
      </div>
      <ClientOnly>
        <div v-if="authStore.isAdmin">
          <NuxtLink
            to="/vendors/create"
            class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700"
          >
            Create Vendor
          </NuxtLink>
        </div>
      </ClientOnly>
    </div>

    <!-- Search -->
    <div class="mb-6">
      <div class="max-w-md">
        <BaseInput
          v-model="searchQuery"
          type="search"
          placeholder="Search vendors..."
          @update:model-value="handleSearch"
        />
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="vendorStore.loading" class="flex justify-center py-12">
      <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
      </svg>
    </div>

    <!-- Vendor Table -->
    <div v-else class="bg-white shadow rounded-lg overflow-hidden">
      <VendorTable
        :vendors="vendorStore.vendors"
        :is-admin="authStore.isAdmin"
        @edit="editVendor"
        @delete="confirmDelete"
      />

      <!-- Pagination -->
      <BasePagination
        v-if="vendorStore.meta.total > 0"
        :current-page="vendorStore.meta.current_page"
        :last-page="vendorStore.meta.last_page"
        :total="vendorStore.meta.total"
        :per-page="vendorStore.meta.per_page"
        @page-change="handlePageChange"
      />
    </div>

    <!-- Delete Confirmation Modal -->
    <BaseModal v-model="showDeleteModal" title="Delete Vendor" size="sm">
      <p class="text-sm text-gray-500">
        Are you sure you want to delete vendor "{{ selectedVendor?.name }}"? This action cannot be undone.
      </p>
      <template #footer>
        <BaseButton
          variant="danger"
          :loading="vendorStore.loading"
          class="ml-3"
          @click="deleteVendor"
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
import type { Vendor } from '~/types/vendor'

definePageMeta({
  middleware: 'auth',
  layout: 'default',
})

const router = useRouter()
const authStore = useAuthStore()
const vendorStore = useVendorStore()

const showDeleteModal = ref(false)
const selectedVendor = ref<Vendor | null>(null)
const searchQuery = ref('')
let searchTimeout: NodeJS.Timeout | null = null

// Fetch vendors on mount
onMounted(async () => {
  await vendorStore.fetchVendors()
})

const handleSearch = (query: string) => {
  if (searchTimeout) {
    clearTimeout(searchTimeout)
  }

  searchTimeout = setTimeout(async () => {
    await vendorStore.fetchVendors({ search: query })
  }, 300)
}

const handlePageChange = async (page: number) => {
  await vendorStore.fetchVendors({ search: searchQuery.value, page })
}

const editVendor = (vendor: Vendor) => {
  router.push(`/vendors/${vendor.id}/edit`)
}

const confirmDelete = (vendor: Vendor) => {
  selectedVendor.value = vendor
  showDeleteModal.value = true
}

const deleteVendor = async () => {
  if (!selectedVendor.value) return

  const result = await vendorStore.deleteVendor(selectedVendor.value.id)

  if (result.success) {
    showDeleteModal.value = false
    selectedVendor.value = null
  }
}

// Cleanup on unmount
onUnmounted(() => {
  vendorStore.clearVendors()
})
</script>
