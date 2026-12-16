<script setup>
import { onMounted } from 'vue'
import { authStore } from '@/stores/AuthStrore'
import { movieStore } from '@/stores/MovieStore'

onMounted(() => {
  if (!movieStore.movies.length) {
    movieStore.fetchMovies()
  }
})
</script>

<template>
  <div class="dashboard">
    <h1>Dashboard Admin</h1>
    <p class="subtitle">Selamat datang kembali, {{ authStore.user?.name ?? 'Admin' }}.</p>

    <div class="cards">
      <div class="card">
        <h3>Modul Movies</h3>
        <p class="count">{{ movieStore.movies.length }} film dimuat</p>
        <RouterLink to="/admin/movies" class="link">Kelola Movies →</RouterLink>
      </div>

      <div class="card">
        <h3>Tambah Film</h3>
        <p class="count">Buat data film baru</p>
        <RouterLink to="/admin/movies/create" class="link">+ Create Movie →</RouterLink>
      </div>
    </div>
  </div>
</template>

<style scoped>
.dashboard {
  color: #111827;
}

h1 {
  margin: 0 0 6px;
  font-size: 26px;
}

.subtitle {
  margin: 0 0 24px;
  color: #4b5563;
}

.cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 16px;
}

.card {
  background-color: #ffffff;
  border: 1px solid #e5e7eb;
  border-radius: 10px;
  padding: 20px;
}

.card h3 {
  margin: 0 0 8px;
  font-size: 16px;
}

.count {
  margin: 0 0 14px;
  color: #6b7280;
  font-size: 14px;
}

.link {
  color: #2563eb;
  text-decoration: none;
  font-weight: 600;
  font-size: 14px;
}
</style>
