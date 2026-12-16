<script setup>
import { onMounted } from 'vue'
import { movieStore } from '@/stores/MovieStore'
import Pagination from '@/components/Pagination.vue'

onMounted(() => {
  movieStore.fetchMovies()
})

function formatDate(dateString) {
  if (!dateString) return '-'
  return new Date(dateString).toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
  })
}
</script>

<template>
  <div class="wrapper">
    <p v-if="movieStore.loading" class="status">Loading...</p>
    <p v-else-if="movieStore.error" class="status error">{{ movieStore.error }}</p>

    <template v-else>
      <div class="card-grid">
        <RouterLink
          v-for="movie in movieStore.movies"
          :key="movie.id"
          :to="`/movies/${movie.slug}`"
          class="card"
        >
          <div class="img-wrap">
            <img :src="movie.thumbnail" :alt="movie.title" />
          </div>
          <div class="inf-wrap">
            <h3 class="title">{{ movie.title }}</h3>
            <p class="star">★ {{ movie.ratings }} / 10</p>
            <p class="rdate">{{ formatDate(movie.release_date) }}</p>
          </div>
        </RouterLink>
      </div>

      <Pagination
        :current-page="movieStore.currentPage"
        :last-page="movieStore.lastPage"
        @change-page="(page) => movieStore.fetchMovies({ page })"
      />
    </template>
  </div>
</template>

<style scoped>
.wrapper {
  padding: 20px;
}

.status {
  text-align: center;
  color: #374151;
}

.error {
  color: #dc2626;
}

.card-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
  gap: 20px;
}

.card {
  display: flex;
  flex-direction: column;
  border: 1px solid #e5e7eb;
  border-radius: 10px;
  overflow: hidden;
  background-color: #ffffff;
  color: #111827;
  text-decoration: none;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
  transition: transform 0.2s ease;
}

.card:hover {
  transform: translateY(-4px);
}

.img-wrap img {
  width: 100%;
  height: 280px;
  object-fit: cover;
  display: block;
}

.inf-wrap {
  padding: 14px;
}

.title {
  margin: 0 0 6px;
  font-size: 16px;
}

.star {
  margin: 0 0 4px;
  color: #f59e0b;
  font-weight: 600;
  font-size: 14px;
}

.rdate {
  margin: 0;
  color: #6b7280;
  font-size: 13px;
}
</style>
