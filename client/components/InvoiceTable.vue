<template>
  <div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
            ID
          </th>
          <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
            Vendor
          </th>
          <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
            Amount
          </th>
          <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
            Status
          </th>
          <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
            Created
          </th>
          <th v-if="showActions" scope="col" class="relative px-6 py-3">
            <span class="sr-only">Actions</span>
          </th>
        </tr>
      </thead>
      <tbody class="bg-white divide-y divide-gray-200">
        <tr v-for="invoice in invoices" :key="invoice.id" class="hover:bg-gray-50">
          <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
            #{{ invoice.id }}
          </td>
          <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
            {{ invoice.vendor?.name || 'N/A' }}
          </td>
          <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
            ${{ formatAmount(invoice.amount) }}
          </td>
          <td class="px-6 py-4 whitespace-nowrap">
            <InvoiceStatusBadge :status="invoice.status" />
          </td>
          <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
            {{ formatDate(invoice.created_at) }}
          </td>
          <td v-if="showActions" class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
            <button
              class="text-indigo-600 hover:text-indigo-900"
              @click="$emit('view', invoice)"
            >
              View
            </button>
            <ClientOnly>
              <button
                v-if="isAdmin"
                class="text-indigo-600 hover:text-indigo-900"
                @click="$emit('edit', invoice)"
              >
                Edit
              </button>
              <button
                v-if="isAdmin"
                class="text-red-600 hover:text-red-900"
                @click="$emit('delete', invoice)"
              >
                Delete
              </button>
            </ClientOnly>
          </td>
        </tr>
        <tr v-if="invoices.length === 0">
          <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
            No invoices found
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup lang="ts">
import type { Invoice } from '~/types/invoice'

interface Props {
  invoices: Invoice[]
  isAdmin: boolean
  showActions?: boolean
}

const props = withDefaults(defineProps<Props>(), {
  showActions: true,
})

defineEmits<{
  view: [invoice: Invoice]
  edit: [invoice: Invoice]
  delete: [invoice: Invoice]
}>()

const formatAmount = (amount: string | number) => {
  return parseFloat(String(amount)).toFixed(2)
}

const formatDate = (dateString: string) => {
  return new Date(dateString).toLocaleDateString()
}
</script>
