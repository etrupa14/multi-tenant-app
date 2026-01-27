export const InvoiceStatus = {
  PENDING: 'pending',
  PAID: 'paid',
  CANCELLED: 'cancelled',
} as const

export type InvoiceStatusType = typeof InvoiceStatus[keyof typeof InvoiceStatus]

export const InvoiceStatusOptions = [
  { value: InvoiceStatus.PENDING, label: 'Pending' },
  { value: InvoiceStatus.PAID, label: 'Paid' },
  { value: InvoiceStatus.CANCELLED, label: 'Cancelled' },
]

export const UserRole = {
  ADMIN: 'admin',
  ACCOUNTANT: 'accountant',
} as const

export type UserRoleType = typeof UserRole[keyof typeof UserRole]

export const InvoiceStatusVariant = {
  [InvoiceStatus.PENDING]: 'warning',
  [InvoiceStatus.PAID]: 'success',
  [InvoiceStatus.CANCELLED]: 'danger',
} as const
