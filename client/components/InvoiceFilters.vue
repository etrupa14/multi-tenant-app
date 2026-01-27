<template>
  <div class="bg-white shadow rounded-lg p-4 mb-6">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
      <VendorSearchSelect
        v-model="filters.vendor_id"
        label="Filter by Vendor"
        placeholder="Search for a vendor..."
        @update:model-value="handleVendorChange"
      />

      <BaseSelect
        v-model="filters.status"
        label="Status"
        placeholder="All statuses"
        :options="statusOptions"
        @update:model-value="$emit('filter', filters)"
      />

      <div class="flex items-end">
        <BaseButton variant="secondary" @click="clearFilters">
          Clear Filters
        </BaseButton>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { InvoiceFilters } from '~/types/invoice'

const emit = defineEmits<{
  filter: [filters: InvoiceFilters]
}>()

const filters = reactive<InvoiceFilters>({
  vendor_id: undefined,
  status: '',
})

const statusOptions = [
  { value: '', label: 'All statuses' },
  { value: 'pending', label: 'Pending' },
  { value: 'paid', label: 'Paid' },
  { value: 'cancelled', label: 'Cancelled' },
]

const handleVendorChange = (vendorId: number | null) => {
  filters.vendor_id = vendorId || undefined
  emit('filter', filters)
}

const clearFilters = () => {
  filters.vendor_id = undefined
  filters.status = ''
  emit('filter', filters)
}
</script>
