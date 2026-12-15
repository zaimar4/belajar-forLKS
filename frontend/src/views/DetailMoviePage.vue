<script setup>
import { onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { movieStore } from '@/stores/MovieStore'

const route = useRoute()

function formatDate(dateString) {
  if (!dateString) return '-'
  return new Date(dateString).toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
  })
}

onMounted(() => {
  movieStore.fetchMovieDetail(route.params.slug)
})
</script>

<template>
  <div class="detail-container">
    <RouterLink to="/" class="back-btn">← Kembali</RouterLink>

    <p v-if="movieStore.loading">Loading...</p>
    <p v-else-if="movieStore.error">{{ movieStore.error }}</p>

    <div v-else-if="movieStore.selectedMovie" class="detail-card">
      <img :src="movieStore.selectedMovie.thumbnail" :alt="movieStore.selectedMovie.title" class="poster" />
      <div class="info">
        <h1>{{ movieStore.selectedMovie.title }}</h1>
        <p class="rating">★ {{ movieStore.selectedMovie.ratings }} / 10</p>
        <p><strong>Tanggal Rilis:</strong> {{ formatDate(movieStore.selectedMovie.release_date) }}</p>
        <p><strong>Sutradara:</strong> {{ movieStore.selectedMovie.director }}</p>
        <p><strong>Pemeran:</strong> {{ movieStore.selectedMovie.casts?.join(', ') || '-' }}</p>
        <p class="synopsis">{{ movieStore.selectedMovie.synopsis }}</p>
      </div>
    </div>
  </div>
</template>

<style scoped>
.detail-container {
  max-width: 960px;
  margin: 24px auto;
  padding: 0 20px;
}

.back-btn {
  display: inline-block;
  margin-bottom: 16px;
}

.detail-card {
  display: flex;
  gap: 24px;
  flex-wrap: wrap;
}

.poster {
  width: 300px;
  max-width: 100%;
  border-radius: 10px;
  object-fit: cover;
}

.info {
  flex: 1;
  min-width: 260px;
}

.rating {
  font-weight: 700;
  color: #f59e0b;
}

.synopsis {
  margin-top: 12px;
  line-height: 1.6;
}
</style>
