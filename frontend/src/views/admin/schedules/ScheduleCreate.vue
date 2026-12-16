<script setup>
import { reactive, onMounted } from 'vue'
import router from '@/routes'
import { movieStore } from '@/stores/MovieStore'
import { RoomStore } from '@/stores/RoomStore'
import { ScheduleStore } from '@/stores/ScheduleStore'

const form = reactive({
  movie_id: '',
  room_id: '',
  schedule_name: '',
  price: '',
  start_date: '',
  end_date: '',
})

onMounted(() => {
  movieStore.fetchMovies({ perPage: 100 })
  RoomStore.fetchRooms({ perPage: 100 })
})

async function handleForm() {
  const res = await ScheduleStore.fetchCreateSchedule(form)
  if (res && !ScheduleStore.error) {
    router.push('/admin/schedules')
  }
}
</script>

<template>
  <div>
    <form @submit.prevent="handleForm">
      <div class="field">
        <label>Movie</label>
        <select v-model="form.movie_id" required>
          <option value="" disabled>Pilih Film</option>
          <option v-for="movie in movieStore.movies" :key="movie.id" :value="movie.id">
            {{ movie.title }}
          </option>
        </select>
      </div>

      <div class="field">
        <label>Room / Studio</label>
        <select v-model="form.room_id" required>
          <option value="" disabled>Pilih Room</option>
          <option v-for="room in RoomStore.rooms" :key="room.id" :value="room.id">
            {{ room.name }} ({{ room.capacity }} kursi)
          </option>
        </select>
      </div>

      <div class="field">
        <label>Schedule Name</label>
        <input type="text" v-model="form.schedule_name" placeholder="Contoh: Weekend Malam" required />
      </div>

      <div class="field">
        <label>Price (IDR)</label>
        <input type="number" min="0" v-model="form.price" placeholder="Contoh: 50000" required />
      </div>

      <div class="field">
        <label>Start Date</label>
        <input type="datetime-local" v-model="form.start_date" required />
      </div>

      <div class="field">
        <label>End Date</label>
        <input type="datetime-local" v-model="form.end_date" required />
      </div>

      <button type="submit" class="full" :disabled="ScheduleStore.loading">
        {{ ScheduleStore.loading ? 'Saving...' : 'Create Schedule' }}
      </button>

      <p v-if="ScheduleStore.error" class="error full">{{ ScheduleStore.error }}</p>
    </form>
  </div>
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

input,
select {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  font-size: 14px;
  background-color: #ffffff;
  box-sizing: border-box;
}

button[type='submit'] {
  padding: 10px 14px;
  border: none;
  border-radius: 6px;
  background-color: #2563eb;
  color: #ffffff;
  font-weight: 600;
  cursor: pointer;
}

.error {
  color: #dc2626;
  font-size: 14px;
  margin: 0;
}
</style>
