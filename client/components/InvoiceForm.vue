<template>
  <Form class="space-y-4" @submit="handleSubmit">
    <Field
      v-slot="{ field, errorMessage }"
      name="vendor_id"
      rules="required"
      :model-value="form.vendor_id"
    >
      <VendorSearchSelect
        v-bind="field"
        id="vendor_id"
        v-model="form.vendor_id"
        label="Vendor"
        placeholder="Search for a vendor..."
        required
        :error="errorMessage"
        :initial-vendor="initialVendor"
      />
    </Field>

    <Field
      v-slot="{ field, errorMessage }"
      name="amount"
      rules="required|min_value:0.01"
      :model-value="form.amount"
    >
      <BaseInput
        v-bind="field"
        id="amount"
        v-model="form.amount"
        type="number"
        label="Amount"
        placeholder="0.00"
        required
        :error="errorMessage"
      />
    </Field>

    <Field
      v-slot="{ field, errorMessage }"
      name="status"
      rules="required"
      :model-value="form.status"
    >
      <BaseSelect
        v-bind="field"
        id="status"
        v-model="form.status"
        label="Status"
        :options="statusOptions"
        required
        :error="errorMessage"
      />
    </Field>

    <div v-if="serverError" class="rounded-md bg-red-50 p-4">
      <div class="text-sm text-red-700">{{ serverError }}</div>
    </div>

    <div class="flex justify-end space-x-3 pt-4">
      <BaseButton type="button" variant="secondary" @click="$emit('cancel')">
        Cancel
      </BaseButton>
      <BaseButton type="submit" :loading="loading">
        {{ submitLabel }}
      </BaseButton>
    </div>
  </Form>
</template>

<script setup lang="ts">
import { Form, Field } from 'vee-validate'
import type { InvoiceFormData } from '~/types/invoice'

interface Props {
  initialData?: Partial<InvoiceFormData>
  loading?: boolean
  serverError?: string
  submitLabel?: string
}

const props = withDefaults(defineProps<Props>(), {
  loading: false,
  submitLabel: 'Save',
})

const emit = defineEmits<{
  submit: [data: InvoiceFormData]
  cancel: []
}>()

const form = reactive<InvoiceFormData>({
  vendor_id: props.initialData?.vendor_id || 0,
  amount: props.initialData?.amount || '',
  status: props.initialData?.status || 'pending',
})

const initialVendor = computed(() => {
  if (props.initialData && 'vendor' in props.initialData) {
    return (props.initialData as any).vendor || null
  }
  return null
})

const statusOptions = [
  { value: 'pending', label: 'Pending' },
  { value: 'paid', label: 'Paid' },
  { value: 'cancelled', label: 'Cancelled' },
]

// Watch for initialData changes (for edit mode)
watch(() => props.initialData, (newData) => {
  if (newData) {
    form.vendor_id = newData.vendor_id || 0
    form.amount = newData.amount || ''
    form.status = newData.status || 'pending'
  }
}, { deep: true })

const handleSubmit = () => {
  emit('submit', { ...form })
}
</script>
