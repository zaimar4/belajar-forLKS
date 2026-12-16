<script setup>
import { onMounted } from 'vue'
import { movieStore } from '@/stores/MovieStore'
import Pagination from '@/components/Pagination.vue'
import LinkButton from '@/components/LinkButton.vue'

onMounted(() => {
  movieStore.fetchMovies()
})

function formatDate(dateString) {
  if (!dateString) return '-'
  return new Date(dateString).toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
  })
}

async function handleDelete(slug) {
  if (!confirm('Yakin ingin menghapus film ini?')) return
  await movieStore.fetchDeleteMovie(slug)
}
</script>

<template>
  <div class="page">
    <div class="header">
      <h1>Daftar Movies</h1>
      <LinkButton to="/admin/movies/create" color="#16a34a" label="+ Create Movie" />
    </div>

    <p v-if="movieStore.loading">Loading...</p>
    <p v-else-if="movieStore.error" class="error">{{ movieStore.error }}</p>

    <div v-else class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Thumbnail</th>
            <th>Title</th>
            <th>Director</th>
            <th>Rating</th>
            <th>Release Date</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="movie in movieStore.movies" :key="movie.id">
            <td>
              <img :src="movie.thumbnail" :alt="movie.title" class="thumb" />
            </td>
            <td>{{ movie.title }}</td>
            <td>{{ movie.director }}</td>
            <td>★ {{ movie.ratings }}</td>
            <td>{{ formatDate(movie.release_date) }}</td>
            <td class="actions">
              <RouterLink :to="`/movies/${movie.slug}`" class="btn-detail">Detail</RouterLink>
              <RouterLink :to="`/admin/movies/${movie.slug}/edit`" class="btn-edit">Edit</RouterLink>
              <button type="button" class="btn-delete" @click="handleDelete(movie.slug)">
                Delete
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <Pagination
      v-if="!movieStore.loading && !movieStore.error"
      :current-page="movieStore.currentPage"
      :last-page="movieStore.lastPage"
      @change-page="(page) => movieStore.fetchMovies({ page })"
    />
  </div>
</template>

<style scoped>
.page {
  color: #111827;
}

.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.header h1 {
  margin: 0;
  font-size: 24px;
}

.btn-create {
  background-color: #2563eb;
  color: #ffffff;
  padding: 10px 16px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 600;
  font-size: 14px;
}

.table-wrap {
  background-color: #ffffff;
  border-radius: 10px;
  border: 1px solid #e5e7eb;
  overflow: hidden;
}

table {
  width: 100%;
  border-collapse: collapse;
}

th,
td {
  padding: 12px 16px;
  text-align: left;
  border-bottom: 1px solid #e5e7eb;
  font-size: 14px;
}

th {
  background-color: #f9fafb;
  font-weight: 600;
}

.thumb {
  width: 48px;
  height: 64px;
  object-fit: cover;
  border-radius: 4px;
}

.btn-detail {
  color: #2563eb;
  text-decoration: none;
  font-weight: 600;
}

.btn-edit {
  color: #d97706;
  text-decoration: none;
  font-weight: 600;
}

.actions {
  display: flex;
  gap: 10px;
  align-items: center;
}

.btn-delete {
  background-color: #ef4444;
  color: #ffffff;
  border: none;
  padding: 6px 10px;
  border-radius: 4px;
  cursor: pointer;
  font-size: 13px;
  font-weight: 600;
}
.btn-delete {
  color: white  ;
  background-color: red;
  text-decoration: none;
  font-weight: 600;
  padding: 10px;
  margin-left: 10px;
  border-radius: 10px;
}

.error {
  color: #dc2626;
}
</style>
