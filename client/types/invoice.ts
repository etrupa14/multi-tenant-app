import type { InvoiceStatusType } from '~/constants/enums'

export interface Invoice {
  id: number
  vendor_id: number
  vendor?: {
    id: number
    name: string
    contact_email: string | null
    contact_phone: string | null
  }
  amount: string
  status: InvoiceStatusType
  organization?: {
    id: number
    name: string
  }
  created_at: string
  updated_at: string
}

export interface InvoiceFormData {
  vendor_id: number
  amount: number | string
  status: InvoiceStatusType
}

export interface PaginatedResponse<T> {
  data: T[]
  links: {
    first: string | null
    last: string | null
    prev: string | null
    next: string | null
  }
  meta: {
    current_page: number
    from: number | null
    last_page: number
    per_page: number
    to: number | null
    total: number
  }
}

export interface InvoiceFilters {
  status?: string
  vendor_id?: number
  per_page?: number
  page?: number
}
