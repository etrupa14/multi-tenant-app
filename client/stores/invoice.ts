import { defineStore } from 'pinia'
import type { Invoice, InvoiceFormData, InvoiceFilters, PaginatedResponse } from '~/types/invoice'

interface InvoiceState {
  invoices: Invoice[]
  currentInvoice: Invoice | null
  loading: boolean
  meta: {
    current_page: number
    last_page: number
    per_page: number
    total: number
  }
  filters: InvoiceFilters
}

export const useInvoiceStore = defineStore('invoice', {
  state: (): InvoiceState => ({
    invoices: [],
    currentInvoice: null,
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
    async fetchInvoices(filters: InvoiceFilters = {}) {
      this.loading = true
      this.filters = filters

      try {
        const { api } = useApi()
        const params = new URLSearchParams()

        if (filters.status) params.append('status', filters.status)
        if (filters.vendor_id) params.append('vendor_id', filters.vendor_id.toString())
        if (filters.per_page) params.append('per_page', filters.per_page.toString())
        if (filters.page) params.append('page', filters.page.toString())

        const queryString = params.toString()
        const url = `/api/invoices${queryString ? `?${queryString}` : ''}`

        const response = await api<PaginatedResponse<Invoice>>(url)

        this.invoices = response.data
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
          message: error.data?.message || 'Failed to fetch invoices',
        }
      } finally {
        this.loading = false
      }
    },

    async fetchInvoice(id: number) {
      this.loading = true

      try {
        const { api } = useApi()
        const response = await api<{ data: Invoice }>(`/api/invoices/${id}`)

        this.currentInvoice = response.data
        return { success: true, data: response.data }
      } catch (error: any) {
        return {
          success: false,
          message: error.data?.message || 'Failed to fetch invoice',
        }
      } finally {
        this.loading = false
      }
    },

    async createInvoice(data: InvoiceFormData) {
      this.loading = true

      try {
        const { api } = useApi()
        const response = await api<{ data: Invoice }>('/api/invoices', {
          method: 'POST',
          body: data,
        })

        return { success: true, data: response.data }
      } catch (error: any) {
        return {
          success: false,
          message: error.data?.message || 'Failed to create invoice',
          errors: error.data?.errors,
        }
      } finally {
        this.loading = false
      }
    },

    async updateInvoice(id: number, data: Partial<InvoiceFormData>) {
      this.loading = true

      try {
        const { api } = useApi()
        const response = await api<{ data: Invoice }>(`/api/invoices/${id}`, {
          method: 'PUT',
          body: data,
        })

        // Update in list if exists
        const index = this.invoices.findIndex(inv => inv.id === id)
        if (index !== -1) {
          this.invoices[index] = response.data
        }

        this.currentInvoice = response.data
        return { success: true, data: response.data }
      } catch (error: any) {
        return {
          success: false,
          message: error.data?.message || 'Failed to update invoice',
          errors: error.data?.errors,
        }
      } finally {
        this.loading = false
      }
    },

    async deleteInvoice(id: number) {
      this.loading = true

      try {
        const { api } = useApi()
        await api(`/api/invoices/${id}`, {
          method: 'DELETE',
        })

        // Remove from list
        this.invoices = this.invoices.filter(inv => inv.id !== id)
        this.meta.total -= 1

        return { success: true }
      } catch (error: any) {
        return {
          success: false,
          message: error.data?.message || 'Failed to delete invoice',
        }
      } finally {
        this.loading = false
      }
    },

    clearCurrentInvoice() {
      this.currentInvoice = null
    },

    clearInvoices() {
      this.invoices = []
      this.currentInvoice = null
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
