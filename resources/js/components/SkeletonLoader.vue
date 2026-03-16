<template>
  <div class="skeleton" :style="styleObject" />
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  width: {
    type: String,
    default: '100%',
  },
  height: {
    type: String,
    default: '1rem',
  },
  borderRadius: {
    type: String,
    default: '0.5rem',
  },
})

const styleObject = computed(() => ({
  width: props.width,
  height: props.height,
  borderRadius: props.borderRadius,
}))
</script>
