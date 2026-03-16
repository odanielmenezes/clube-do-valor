<template>
  <section class="panel">
    <div class="panel-header">
      <h2>Auditoria</h2>
      <p class="muted">Gere e acompanhe o relatorio assincrono.</p>
    </div>

    <div class="audit-actions">
      <button
        class="btn btn-primary"
        :disabled="isGenerating"
        @click="$emit('generate')"
      >
        {{ generateLabel }}
      </button>

      <button
        class="btn btn-secondary"
        :disabled="!canView"
        @click="$emit('view')"
      >
        Visualizar Relatorio
      </button>
    </div>

    <p v-if="showStatusLine" class="status-line" :class="`status-${status}`">
      <span>Status: {{ statusText }}</span>
      <span v-if="isGenerating" class="status-spinner" aria-hidden="true"></span>
    </p>
  </section>
</template>

<script setup>
import { computed, onBeforeUnmount, ref, watch } from 'vue'

const props = defineProps({
  status: {
    type: String,
    default: 'idle',
  },
})

defineEmits(['generate', 'view'])

const showCompletedLabel = ref(false)
let completedLabelTimer = null

const isGenerating = computed(() => ['pending', 'processing'].includes(props.status))

const showStatusLine = computed(() => ['pending', 'processing', 'completed'].includes(props.status))

const canView = computed(() => props.status === 'completed')

watch(
  () => props.status,
  (status) => {
    if (completedLabelTimer) {
      clearTimeout(completedLabelTimer)
      completedLabelTimer = null
    }

    if (status === 'completed') {
      showCompletedLabel.value = true
      completedLabelTimer = setTimeout(() => {
        showCompletedLabel.value = false
      }, 5000)
      return
    }

    showCompletedLabel.value = false
  },
  { immediate: true }
)

onBeforeUnmount(() => {
  if (completedLabelTimer) {
    clearTimeout(completedLabelTimer)
  }
})

const generateLabel = computed(() => {
  if (props.status === 'pending' || props.status === 'processing') {
    return 'Processando...'
  }

  if (showCompletedLabel.value) {
    return 'Concluido'
  }

  if (props.status === 'failed') {
    return 'Tentar Novamente'
  }

  return 'Gerar Relatorio de Auditoria'
})

const statusText = computed(() => {
  if (props.status === 'pending' || props.status === 'processing') return 'pending'
  if (props.status === 'completed') return 'concluido'
  return props.status
})
</script>
