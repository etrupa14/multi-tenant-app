export interface Vendor {
  id: number
  name: string
  contact_email: string | null
  contact_phone: string | null
  created_at: string
  updated_at: string
}

export interface VendorFormData {
  name: string
  contact_email?: string
  contact_phone?: string
}

export interface VendorFilters {
  search?: string
}
