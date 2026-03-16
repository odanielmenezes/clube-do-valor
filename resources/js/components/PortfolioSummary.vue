<template>
  <section class="panel">
    <div class="panel-header">
      <h2>Resumo Consolidado</h2>
    </div>

    <div class="summary-grid">
      <div v-for="item in cards" :key="item.label" class="summary-card">
        <p class="summary-label">{{ item.label }}</p>
        <SkeletonLoader v-if="loading" width="75%" height="2rem" border-radius="0.4rem" />
        <p v-else class="summary-value">{{ formatCurrency(item.value) }}</p>
      </div>
    </div>
  </section>
</template>

<script setup>
import { computed } from 'vue'
import SkeletonLoader from './SkeletonLoader.vue'

const props = defineProps({
  loading: {
    type: Boolean,
    default: false,
  },
  portfolio: {
    type: Object,
    default: null,
  },
})

const cards = computed(() => [
  { label: 'Valor Bruto Total', value: props.portfolio?.gross_total ?? 0 },
  { label: 'Imposto Retido', value: props.portfolio?.tax_withheld ?? 0 },
  { label: 'Taxa de Consultoria', value: props.portfolio?.consulting_fee ?? 0 },
  { label: 'Valor Liquido Final', value: props.portfolio?.net_total ?? 0 },
])

const formatCurrency = (value) => {
  return new Intl.NumberFormat('pt-BR', {
    style: 'currency',
    currency: 'BRL',
  }).format(Number(value || 0))
}
</script>
