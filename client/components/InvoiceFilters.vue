<template>
  <div class="bg-white shadow rounded-lg p-4 mb-6">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
      <BaseInput
        v-model="filters.vendor_name"
        label="Search Vendor"
        placeholder="Enter vendor name..."
        @update:model-value="debouncedSearch"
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
  vendor_name: '',
  status: '',
})

const statusOptions = [
  { value: '', label: 'All statuses' },
  { value: 'pending', label: 'Pending' },
  { value: 'paid', label: 'Paid' },
  { value: 'cancelled', label: 'Cancelled' },
]

let debounceTimer: ReturnType<typeof setTimeout> | null = null

const debouncedSearch = () => {
  if (debounceTimer) clearTimeout(debounceTimer)
  debounceTimer = setTimeout(() => {
    emit('filter', filters)
  }, 300)
}

const clearFilters = () => {
  filters.vendor_name = ''
  filters.status = ''
  emit('filter', filters)
}
</script>
