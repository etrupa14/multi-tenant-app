<template>
  <BaseBadge :variant="variant">
    {{ status }}
  </BaseBadge>
</template>

<script setup lang="ts">
import type { InvoiceStatusType } from '~/constants/enums'
import { InvoiceStatusVariant } from '~/constants/enums'

interface Props {
  status: InvoiceStatusType
}

const props = defineProps<Props>()

const variant = computed(() => {
  return InvoiceStatusVariant[props.status] || 'default'
})
</script>
