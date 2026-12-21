<script setup lang="ts">
defineProps<{ kind: string; label: string }>()
</script>

<template>
  <span class="pill" :class="`pill-${kind}`">{{ label }}</span>
</template>
