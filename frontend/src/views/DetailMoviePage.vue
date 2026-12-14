<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { showMovie } from '@/services/MovieService'

const route = useRoute()
const movie = ref(null)
const loading = ref(true)
const error = ref(null)

function formatDate(dateString) {
  if (!dateString) return '-'
  return new Date(dateString).toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
  })
}

onMounted(async () => {
  try {
    const res = await showMovie(route.params.slug)
    movie.value = res.movie ?? res.data ?? res
  } catch (err) {
    error.value = err.message || 'Gagal memuat detail film'
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <div class="detail-container">
    <RouterLink to="/" class="back-btn">← Kembali</RouterLink>

    <p v-if="loading">Loading...</p>
    <p v-else-if="error">{{ error }}</p>

    <div v-else-if="movie" class="detail-card">
      <img :src="movie.thumbnail" :alt="movie.title" class="poster" />
      <div class="info">
        <h1>{{ movie.title }}</h1>
        <p class="rating">★ {{ movie.ratings }} / 10</p>
        <p><strong>Tanggal Rilis:</strong> {{ formatDate(movie.release_date) }}</p>
        <p><strong>Sutradara:</strong> {{ movie.director }}</p>
        <p><strong>Pemeran:</strong> {{ movie.casts?.join(', ') || '-' }}</p>
        <p class="synopsis">{{ movie.synopsis }}</p>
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
