<script setup>
defineProps({ etiqueta: String, error: String })
</script>

<template>
  <label class="block">
    <span class="text-sm font-medium">{{ etiqueta }}</span>
    <slot />
    <span v-if="error" class="text-sm text-red-600">{{ error }}</span>
  </label>
</template>