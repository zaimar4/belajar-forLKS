<script setup>
import { ref } from 'vue'
import { movieStore } from '@/stores/MovieStore'
import MovieCard from '@/components/MovieCard.vue'

const search = ref('')

function handleSearch() {
  movieStore.fetchMovies({ page: 1, search: search.value })
}

function resetSearch() {
  search.value = ''
  movieStore.fetchMovies({ page: 1, search: '' })
}
</script>

<template>
  <div class="movies-page">
    <form class="search-bar" @submit.prevent="handleSearch">
      <input
        v-model="search"
        type="text"
        placeholder="Cari judul film..."
      />
      <button type="submit">Cari</button>
      <button v-if="search" type="button" class="btn-reset" @click="resetSearch">
        Reset
      </button>
    </form>

    <MovieCard />
  </div>
</template>

<style scoped>
.movies-page {
  padding: 20px;
}

.search-bar {
  display: flex;
  gap: 8px;
  max-width: 480px;
  margin: 0 auto 12px;
}

input {
  flex: 1;
  padding: 10px 12px;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  font-size: 14px;
}

button {
  padding: 10px 16px;
  border: none;
  border-radius: 6px;
  background-color: #2563eb;
  color: #ffffff;
  font-weight: 600;
  cursor: pointer;
}

.btn-reset {
  background-color: #e5e7eb;
  color: #111827;
}
</style>
