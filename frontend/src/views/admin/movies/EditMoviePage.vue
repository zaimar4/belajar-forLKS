<script setup>
import { reactive, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { movieStore } from '@/stores/MovieStore'

const route = useRoute()
const router = useRouter()

const form = reactive({
  title: '',
  thumbnail: '',
  synopsis: '',
  director: '',
  casts: [''],
  release_date: '',
  budget: '',
  revenue: '',
  ratings: '',
})

onMounted(async () => {
  await movieStore.fetchMovieDetail(route.params.slug)
  const m = movieStore.selectedMovie
  if (m) {
    form.title = m.title ?? ''
    form.thumbnail = m.thumbnail ?? ''
    form.synopsis = m.synopsis ?? ''
    form.director = m.director ?? ''
    form.casts = m.casts?.length ? [...m.casts] : ['']
    form.release_date = m.release_date?.slice(0, 10) ?? ''
    form.budget = m.budget ?? ''
    form.revenue = m.revenue ?? ''
    form.ratings = m.ratings ?? ''
  }
})

async function HandleForm() {
  try {
    await movieStore.fetchUpdateMovie(route.params.slug, form)
    router.push('/admin/movies')
  } catch (err) {
    alert(err.message || movieStore.error || 'Gagal mengupdate film')
  }
}

function addCast() {
  form.casts.push('')
}

function removeCast(index) {
  if (form.casts.length > 1) {
    form.casts.splice(index, 1)
  }
}
</script>

<template>
  <form @submit.prevent="HandleForm">
    <div class="field">
      <label>Title</label>
      <input type="text" v-model="form.title" placeholder="Title" required />
    </div>

    <div class="field">
      <label>Thumbnail URL</label>
      <input type="text" v-model="form.thumbnail" placeholder="Thumbnail URL (opsional)" />
    </div>

    <div class="field full">
      <label>Synopsis</label>
      <textarea v-model="form.synopsis" placeholder="Synopsis"></textarea>
    </div>

    <div class="field">
      <label>Director</label>
      <input type="text" v-model="form.director" placeholder="Director" required />
    </div>

    <div class="field">
      <label>Release Date</label>
      <input type="date" v-model="form.release_date" required />
    </div>

    <div class="field full casts-section">
      <label>Casts</label>
      <div v-for="(cast, index) in form.casts" :key="index" class="cast-row">
        <input v-model="form.casts[index]" type="text" placeholder="Artist Name" required />
        <button type="button" class="btn-remove" @click="removeCast(index)">Remove</button>
      </div>
      <button type="button" class="btn-add" @click="addCast">+ Add Artist</button>
    </div>

    <div class="field">
      <label>Budget</label>
      <input type="number" v-model="form.budget" placeholder="Budget" required />
    </div>

    <div class="field">
      <label>Revenue</label>
      <input type="number" v-model="form.revenue" placeholder="Revenue" required />
    </div>

    <div class="field full">
      <label>Ratings (0 - 10)</label>
      <input type="number" step="0.1" min="0" max="10" v-model="form.ratings" placeholder="Ratings (0-10)" required />
    </div>

    <button type="submit" class="full" :disabled="movieStore.loading">
      {{ movieStore.loading ? 'Updating...' : 'Update Movie' }}
    </button>

    <p v-if="movieStore.error" class="error full">{{ movieStore.error }}</p>
  </form>
</template>

<style scoped>
form {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 14px;
  width: 100%;
  margin: 0;
  padding: 24px;
  border: 1px solid #e5e7eb;
  border-radius: 10px;
  background-color: #ffffff;
  color: #111827;
  box-sizing: border-box;
}

.full {
  grid-column: 1 / -1;
}

.field {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

label {
  font-size: 13px;
  font-weight: 600;
  color: #374151;
}

.casts-section {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

input,
textarea {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  font-size: 14px;
  box-sizing: border-box;
}

textarea {
  min-height: 90px;
  resize: vertical;
}

.cast-row {
  display: flex;
  gap: 8px;
}

button {
  padding: 10px 14px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-weight: 600;
}

button[type='submit'] {
  background-color: #2563eb;
  color: #ffffff;
}

.btn-add {
  background-color: #e5e7eb;
  color: #111827;
}

.btn-remove {
  background-color: #ef4444;
  color: #ffffff;
  white-space: nowrap;
}

.error {
  color: #dc2626;
  font-size: 14px;
  margin: 0;
}
</style>
