<template>
  <Form class="space-y-4" @submit="handleSubmit">
    <Field
      v-slot="{ field, errorMessage }"
      name="name"
      rules="required"
      :model-value="form.name"
    >
      <BaseInput
        v-bind="field"
        id="name"
        v-model="form.name"
        label="Vendor Name"
        placeholder="Enter vendor name"
        required
        :error="errorMessage"
      />
    </Field>

    <Field
      v-slot="{ field, errorMessage }"
      name="contact_email"
      rules="email"
      :model-value="form.contact_email"
    >
      <BaseInput
        v-bind="field"
        id="contact_email"
        v-model="form.contact_email"
        type="email"
        label="Contact Email"
        placeholder="vendor@example.com"
        :error="errorMessage"
      />
    </Field>

    <Field
      v-slot="{ field, errorMessage }"
      name="contact_phone"
      :model-value="form.contact_phone"
    >
      <BaseInput
        v-bind="field"
        id="contact_phone"
        v-model="form.contact_phone"
        type="tel"
        label="Contact Phone"
        placeholder="+1 (555) 123-4567"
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
import type { VendorFormData } from '~/types/vendor'

interface Props {
  initialData?: Partial<VendorFormData>
  loading?: boolean
  serverError?: string
  submitLabel?: string
}

const props = withDefaults(defineProps<Props>(), {
  loading: false,
  submitLabel: 'Save',
})

const emit = defineEmits<{
  submit: [data: VendorFormData]
  cancel: []
}>()

const form = reactive<VendorFormData>({
  name: props.initialData?.name || '',
  contact_email: props.initialData?.contact_email || '',
  contact_phone: props.initialData?.contact_phone || '',
})

// Watch for initialData changes (for edit mode)
watch(() => props.initialData, (newData) => {
  if (newData) {
    form.name = newData.name || ''
    form.contact_email = newData.contact_email || ''
    form.contact_phone = newData.contact_phone || ''
  }
}, { deep: true })

const handleSubmit = () => {
  emit('submit', { ...form })
}
</script>
