<template>
  <div class="relative">
    <label v-if="label" :for="id" class="block text-sm font-medium text-gray-700 mb-1">
      {{ label }} <span v-if="required" class="text-red-500">*</span>
    </label>

    <!-- Selected Vendor Display -->
    <div
      v-if="selectedVendor"
      class="flex items-center justify-between p-3 border border-gray-300 rounded-md bg-gray-50"
    >
      <div>
        <div class="text-sm font-medium text-gray-900">{{ selectedVendor.name }}</div>
        <div v-if="selectedVendor.contact_email" class="text-xs text-gray-500">
          {{ selectedVendor.contact_email }}
        </div>
      </div>
      <button
        type="button"
        class="text-gray-400 hover:text-gray-600"
        @click="clearSelection"
      >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>

    <!-- Search Input -->
    <div v-else class="relative">
      <input
        :id="id"
        v-model="searchQuery"
        type="text"
        :placeholder="placeholder"
        :required="required"
        class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
        :class="{ 'border-red-500': error }"
        @input="handleSearch"
        @focus="showDropdown = true"
      />

      <!-- Dropdown -->
      <div
        v-if="showDropdown && (searchResults.length > 0 || searching)"
        class="absolute z-10 mt-1 w-full bg-white shadow-lg max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm"
      >
        <!-- Loading -->
        <div v-if="searching" class="px-4 py-2 text-sm text-gray-500">
          Searching...
        </div>

        <!-- Results -->
        <div
          v-for="vendor in searchResults"
          :key="vendor.id"
          class="cursor-pointer select-none relative py-2 px-4 hover:bg-gray-100"
          @click="selectVendor(vendor)"
        >
          <div class="font-medium text-gray-900">{{ vendor.name }}</div>
          <div v-if="vendor.contact_email" class="text-xs text-gray-500">
            {{ vendor.contact_email }}
          </div>
        </div>

        <!-- No Results -->
        <div v-if="!searching && searchResults.length === 0 && searchQuery.length > 0" class="px-4 py-2 text-sm text-gray-500">
          No vendors found
        </div>
      </div>
    </div>

    <p v-if="error" class="mt-1 text-sm text-red-600">{{ error }}</p>
  </div>
</template>

<script setup lang="ts">
import type { Vendor } from '~/types/vendor'

interface Props {
  id?: string
  label?: string
  placeholder?: string
  required?: boolean
  error?: string
  modelValue?: number | null
  initialVendor?: Vendor | null
}

const props = withDefaults(defineProps<Props>(), {
  id: 'vendor-search',
  placeholder: 'Search for a vendor...',
  required: false,
})

const emit = defineEmits<{
  'update:modelValue': [value: number | null]
  'update:vendor': [vendor: Vendor | null]
}>()

const vendorStore = useVendorStore()

const searchQuery = ref('')
const searchResults = ref<Vendor[]>([])
const selectedVendor = ref<Vendor | null>(props.initialVendor || null)
const showDropdown = ref(false)
const searching = ref(false)
let searchTimeout: NodeJS.Timeout | null = null

// If modelValue is provided and we have an initial vendor, set it
watch(() => props.initialVendor, (vendor) => {
  if (vendor) {
    selectedVendor.value = vendor
  }
}, { immediate: true })

// Watch for modelValue changes (e.g., when parent clears the filter)
watch(() => props.modelValue, (value) => {
  if (value === null || value === undefined) {
    selectedVendor.value = null
    searchQuery.value = ''
  }
})

const handleSearch = () => {
  if (searchTimeout) {
    clearTimeout(searchTimeout)
  }

  if (searchQuery.value.length < 2) {
    searchResults.value = []
    return
  }

  searching.value = true

  searchTimeout = setTimeout(async () => {
    const result = await vendorStore.searchVendors(searchQuery.value)
    if (result.success) {
      searchResults.value = result.data
    }
    searching.value = false
  }, 300)
}

const selectVendor = (vendor: Vendor) => {
  selectedVendor.value = vendor
  searchQuery.value = ''
  searchResults.value = []
  showDropdown.value = false
  emit('update:modelValue', vendor.id)
  emit('update:vendor', vendor)
}

const clearSelection = () => {
  selectedVendor.value = null
  searchQuery.value = ''
  searchResults.value = []
  emit('update:modelValue', null)
  emit('update:vendor', null)
}

// Close dropdown when clicking outside
onMounted(() => {
  document.addEventListener('click', (e) => {
    const target = e.target as HTMLElement
    if (!target.closest(`#${props.id}`)) {
      showDropdown.value = false
    }
  })
})
</script>
