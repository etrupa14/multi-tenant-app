import { defineStore } from 'pinia'
import type { Vendor, VendorFormData, VendorFilters } from '~/types/vendor'

interface PaginatedResponse<T> {
  data: T[]
  meta: {
    current_page: number
    last_page: number
    per_page: number
    total: number
  }
}

interface VendorState {
  vendors: Vendor[]
  currentVendor: Vendor | null
  loading: boolean
  meta: {
    current_page: number
    last_page: number
    per_page: number
    total: number
  }
  filters: VendorFilters
}

export const useVendorStore = defineStore('vendor', {
  state: (): VendorState => ({
    vendors: [],
    currentVendor: null,
    loading: false,
    meta: {
      current_page: 1,
      last_page: 1,
      per_page: 15,
      total: 0,
    },
    filters: {},
  }),

  actions: {
    async fetchVendors(filters: VendorFilters = {}) {
      this.loading = true
      this.filters = filters

      try {
        const { api } = useApi()
        const params = new URLSearchParams()

        if (filters.search) params.append('search', filters.search)

        const queryString = params.toString()
        const url = `/api/vendors${queryString ? `?${queryString}` : ''}`

        const response = await api<PaginatedResponse<Vendor>>(url)

        this.vendors = response.data
        this.meta = {
          current_page: response.meta.current_page,
          last_page: response.meta.last_page,
          per_page: response.meta.per_page,
          total: response.meta.total,
        }

        return { success: true }
      } catch (error: any) {
        return {
          success: false,
          message: error.data?.message || 'Failed to fetch vendors',
        }
      } finally {
        this.loading = false
      }
    },

    async searchVendors(query: string, limit = 10) {
      try {
        const { api } = useApi()
        const params = new URLSearchParams()
        params.append('q', query)
        params.append('limit', limit.toString())

        const response = await api<{ data: Vendor[] }>(`/api/vendors/search?${params.toString()}`)

        return { success: true, data: response.data }
      } catch (error: any) {
        return {
          success: false,
          message: error.data?.message || 'Failed to search vendors',
          data: [],
        }
      }
    },

    async fetchVendor(id: number) {
      this.loading = true

      try {
        const { api } = useApi()
        const response = await api<{ data: Vendor }>(`/api/vendors/${id}`)

        this.currentVendor = response.data
        return { success: true, data: response.data }
      } catch (error: any) {
        return {
          success: false,
          message: error.data?.message || 'Failed to fetch vendor',
        }
      } finally {
        this.loading = false
      }
    },

    async createVendor(data: VendorFormData) {
      this.loading = true

      try {
        const { api } = useApi()
        const response = await api<{ data: Vendor }>('/api/vendors', {
          method: 'POST',
          body: data,
        })

        return { success: true, data: response.data }
      } catch (error: any) {
        return {
          success: false,
          message: error.data?.message || 'Failed to create vendor',
          errors: error.data?.errors,
        }
      } finally {
        this.loading = false
      }
    },

    async updateVendor(id: number, data: Partial<VendorFormData>) {
      this.loading = true

      try {
        const { api } = useApi()
        const response = await api<{ data: Vendor }>(`/api/vendors/${id}`, {
          method: 'PUT',
          body: data,
        })

        // Update in list if exists
        const index = this.vendors.findIndex(v => v.id === id)
        if (index !== -1) {
          this.vendors[index] = response.data
        }

        this.currentVendor = response.data
        return { success: true, data: response.data }
      } catch (error: any) {
        return {
          success: false,
          message: error.data?.message || 'Failed to update vendor',
          errors: error.data?.errors,
        }
      } finally {
        this.loading = false
      }
    },

    async deleteVendor(id: number) {
      this.loading = true

      try {
        const { api } = useApi()
        await api(`/api/vendors/${id}`, {
          method: 'DELETE',
        })

        // Remove from list
        this.vendors = this.vendors.filter(v => v.id !== id)
        this.meta.total -= 1

        return { success: true }
      } catch (error: any) {
        return {
          success: false,
          message: error.data?.message || 'Failed to delete vendor',
        }
      } finally {
        this.loading = false
      }
    },

    clearCurrentVendor() {
      this.currentVendor = null
    },

    clearVendors() {
      this.vendors = []
      this.currentVendor = null
      this.meta = {
        current_page: 1,
        last_page: 1,
        per_page: 15,
        total: 0,
      }
      this.filters = {}
    },
  },
})
