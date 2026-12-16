<script setup>
defineProps({
  to: {
    type: [String, Object],
    required: true,
  },
  label: {
    type: String,
    default: '',
  },
  color: {
    type: String,
    default: '#16a34a',
  },
})
</script>

<template>
  <RouterLink :to="to" class="btn" :style="{ backgroundColor: color }">
    <slot>{{ label }}</slot>
  </RouterLink>
</template>

<style scoped>
.btn {
  display: inline-block;
  padding: 10px 16px;
  color: #ffffff;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 600;
  font-size: 14px;
}

.btn:hover {
  opacity: 0.9;
}
</style>
