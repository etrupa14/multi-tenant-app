<template>
  <BaseBadge :variant="variant">
    {{ status }}
  </BaseBadge>
</template>

<script setup lang="ts">
interface Props {
  status: 'pending' | 'paid' | 'cancelled'
}

const props = defineProps<Props>()

const variant = computed(() => {
  const variants: Record<string, 'warning' | 'success' | 'danger'> = {
    pending: 'warning',
    paid: 'success',
    cancelled: 'danger',
  }
  return variants[props.status] || 'default'
})
</script>
