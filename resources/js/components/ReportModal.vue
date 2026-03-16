<template>
  <div v-if="open" class="modal-backdrop" @click.self="$emit('close')">
    <div class="modal-card report-modal-card">
      <div class="modal-header report-modal-header">
        <div>
          <p class="report-kicker">Documento oficial de auditoria</p>
          <h3>Relatorio de Auditoria</h3>
        </div>
        <button class="btn-close" @click="$emit('close')" aria-label="Fechar modal">x</button>
      </div>

      <div class="modal-body report-modal-body">
        <div class="report-stack">
          <div class="report-row">
            <p class="report-label">Valor Bruto Total</p>
            <p class="report-value">{{ formatCurrency(data?.gross_total) }}</p>
          </div>

          <div class="report-row report-row-negative">
            <p class="report-label">Imposto Retido na Fonte</p>
            <p class="report-value">- {{ formatCurrency(data?.tax_withheld) }}</p>
          </div>

          <div class="report-row report-row-fee">
            <p class="report-label">Taxa de Consultoria (0.5%)</p>
            <p class="report-value">- {{ formatCurrency(data?.consulting_fee) }}</p>
          </div>

          <div class="report-total-card">
            <p class="report-total-label">Valor Liquido Final</p>
            <p class="report-total-value">{{ formatCurrency(data?.net_total) }}</p>
          </div>

          <p class="generated-at">Gerado em: {{ generatedAt }}</p>
          <p class="report-footnote">Clube do Valor - Relatorio consolidado do sistema</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  open: {
    type: Boolean,
    default: false,
  },
  data: {
    type: Object,
    default: null,
  },
  generatedAt: {
    type: String,
    default: '-',
  },
})

defineEmits(['close'])

const formatCurrency = (value) => {
  return new Intl.NumberFormat('pt-BR', {
    style: 'currency',
    currency: 'BRL',
  }).format(Number(value || 0))
}
</script>
