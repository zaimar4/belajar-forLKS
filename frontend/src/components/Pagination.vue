<script setup>
defineProps({
  currentPage: {
    type: Number,
    required: true,
  },
  lastPage: {
    type: Number,
    required: true,
  },
})

const emit = defineEmits(['change-page'])
</script>

<template>
  <div v-if="lastPage > 1" class="pagination">
    <button
      type="button"
      :disabled="currentPage <= 1"
      @click="emit('change-page', currentPage - 1)"
    >
      Prev
    </button>

    <button
      v-for="page in lastPage"
      :key="page"
      type="button"
      :class="{ active: page === currentPage }"
      @click="emit('change-page', page)"
    >
      {{ page }}
    </button>

    <button
      type="button"
      :disabled="currentPage >= lastPage"
      @click="emit('change-page', currentPage + 1)"
    >
      Next
    </button>
  </div>
</template>

<style scoped>
.pagination {
  display: flex;
  gap: 6px;
  align-items: center;
  justify-content: center;
  margin-top: 20px;
}

button {
  padding: 6px 12px;
  border: 1px solid #d1d5db;
  background-color: #ffffff;
  color: #111827;
  border-radius: 6px;
  cursor: pointer;
  font-size: 14px;
}

button.active {
  background-color: #2563eb;
  color: #ffffff;
  border-color: #2563eb;
}

button:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}
</style>
