<template>
  <section class="panel">
    <div class="panel-header">
      <h2>Ativos Consolidados</h2>
    </div>

    <div class="table-wrap">
      <table class="assets-table" v-if="!loading">
        <thead>
          <tr>
            <th>Ativo</th>
            <th>Tipo</th>
            <th>Corretora</th>
            <th class="text-right">Valor</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(asset, index) in normalizedAssets" :key="`${asset.asset}-${index}`">
            <td>{{ asset.asset }}</td>
            <td>{{ asset.type }}</td>
            <td>{{ asset.broker }}</td>
            <td class="text-right">{{ formatCurrency(asset.value) }}</td>
          </tr>
          <tr v-if="normalizedAssets.length === 0">
            <td colspan="4" class="empty-row">Nenhum ativo encontrado.</td>
          </tr>
        </tbody>
      </table>

      <div v-else class="skeleton-table">
        <SkeletonLoader height="2.5rem" border-radius="0.4rem" />
        <SkeletonLoader height="2.5rem" border-radius="0.4rem" />
        <SkeletonLoader height="2.5rem" border-radius="0.4rem" />
        <SkeletonLoader height="2.5rem" border-radius="0.4rem" />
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
  assets: {
    type: Array,
    default: () => [],
  },
})

const normalizeType = (type) => {
  if (type === 'fixed_income') {
    return 'Renda Fixa'
  }

  if (type === 'variable_income') {
    return 'Renda Variavel'
  }

  return type || '-'
}

const inferBroker = (asset) => {
  if (asset.broker) {
    return asset.broker
  }

  if (asset.type === 'fixed_income') {
    return 'Alpha'
  }

  if (asset.type === 'variable_income') {
    return 'Beta'
  }

  return '-'
}

const normalizedAssets = computed(() => {
  return props.assets.map((asset) => ({
    asset: asset.asset || '-',
    type: normalizeType(asset.type),
    broker: inferBroker(asset),
    value: asset.gross_value ?? asset.value ?? 0,
  }))
})

const formatCurrency = (value) => {
  return new Intl.NumberFormat('pt-BR', {
    style: 'currency',
    currency: 'BRL',
  }).format(Number(value || 0))
}
</script>
