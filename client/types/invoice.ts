export interface Invoice {
  id: number
  vendor_name: string
  amount: string
  status: 'pending' | 'paid' | 'cancelled'
  organization?: {
    id: number
    name: string
  }
  created_at: string
  updated_at: string
}

export interface InvoiceFormData {
  vendor_name: string
  amount: number | string
  status: 'pending' | 'paid' | 'cancelled'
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
  vendor_name?: string
  per_page?: number
  page?: number
}
