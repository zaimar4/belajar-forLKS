<script setup>
import { onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { ScheduleStore } from '@/stores/ScheduleStore'

const route = useRoute()

onMounted(() => {
  ScheduleStore.fetchDetailSchedule(route.params.id ?? route.params.slug)
})

function formatDate(dateString) {
  if (!dateString) return '-'
  return new Date(dateString).toLocaleString('id-ID', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}

function formatPrice(price) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
  }).format(price ?? 0)
}

function statusClass(status) {
  switch (status?.toLowerCase()) {
    case 'on going':
    case 'ongoing':
      return 'badge-green'
    case 'coming soon':
    case 'coming_soon':
      return 'badge-yellow'
    case 'ended':
      return 'badge-red'
    default:
      return 'badge-gray'
  }
}
</script>

<template>
  <div class="detail-page">
    <RouterLink to="/admin/schedules" class="back-btn">← Kembali</RouterLink>

    <p v-if="ScheduleStore.loading">Loading...</p>
    <p v-else-if="ScheduleStore.error" class="error">{{ ScheduleStore.error }}</p>

    <div v-else-if="ScheduleStore.selectedSchedule" class="card">
      <div class="card-header">
        <div>
          <p class="code">{{ ScheduleStore.selectedSchedule.schedule_code }}</p>
          <h1>{{ ScheduleStore.selectedSchedule.schedule_name }}</h1>
        </div>
        <span class="badge" :class="statusClass(ScheduleStore.selectedSchedule.status)">
          {{ ScheduleStore.selectedSchedule.status }}
        </span>
      </div>

      <div class="info-grid">
        <div class="info-item">
          <span class="label">Harga Tiket</span>
          <span class="value price">{{ formatPrice(ScheduleStore.selectedSchedule.price) }}</span>
        </div>
        <div class="info-item">
          <span class="label">Studio / Room</span>
          <span class="value">
            {{ ScheduleStore.selectedSchedule.room?.name ?? '-' }}
            <small v-if="ScheduleStore.selectedSchedule.room?.capacity">
              ({{ ScheduleStore.selectedSchedule.room.capacity }} kursi)
            </small>
          </span>
        </div>
        <div class="info-item">
          <span class="label">Mulai Tayang</span>
          <span class="value">{{ formatDate(ScheduleStore.selectedSchedule.start_date) }}</span>
        </div>
        <div class="info-item">
          <span class="label">Selesai Tayang</span>
          <span class="value">{{ formatDate(ScheduleStore.selectedSchedule.end_date) }}</span>
        </div>
      </div>

      <div v-if="ScheduleStore.selectedSchedule.movie" class="movie-box">
        <img
          :src="ScheduleStore.selectedSchedule.movie.thumbnail"
          :alt="ScheduleStore.selectedSchedule.movie.title"
          class="poster"
        />
        <div class="movie-info">
          <span class="label">Film</span>
          <h3>{{ ScheduleStore.selectedSchedule.movie.title }}</h3>
          <p><strong>Sutradara:</strong> {{ ScheduleStore.selectedSchedule.movie.director }}</p>
          <p class="rating">★ {{ ScheduleStore.selectedSchedule.movie.ratings }} / 10</p>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.detail-page {
  color: #111827;
}

.back-btn {
  display: inline-block;
  margin-bottom: 16px;
  color: #2563eb;
  text-decoration: none;
  font-weight: 600;
}

.card {
  background-color: #ffffff;
  border: 1px solid #e5e7eb;
  border-radius: 12px;
  padding: 24px;
}

.card-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  border-bottom: 1px solid #e5e7eb;
  padding-bottom: 16px;
  margin-bottom: 20px;
}

.code {
  margin: 0 0 4px;
  font-size: 12px;
  color: #6b7280;
  font-weight: 600;
}

.card-header h1 {
  margin: 0;
  font-size: 24px;
}

.badge {
  padding: 4px 12px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 600;
}
.badge-green  { background: #dcfce7; color: #166534; }
.badge-yellow { background: #fef9c3; color: #854d0e; }
.badge-red    { background: #fee2e2; color: #991b1b; }
.badge-gray   { background: #f3f4f6; color: #374151; }

.info-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 16px;
  margin-bottom: 24px;
}

.info-item {
  background-color: #f9fafb;
  padding: 14px;
  border-radius: 8px;
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.label {
  font-size: 12px;
  color: #6b7280;
  font-weight: 600;
}

.value {
  font-size: 15px;
  font-weight: 600;
}

.price {
  color: #16a34a;
}

.movie-box {
  display: flex;
  gap: 16px;
  align-items: center;
  padding: 16px;
  border: 1px solid #e5e7eb;
  border-radius: 10px;
  background-color: #f9fafb;
}

.poster {
  width: 80px;
  height: 110px;
  object-fit: cover;
  border-radius: 6px;
}

.movie-info h3 {
  margin: 4px 0 6px;
  font-size: 18px;
}

.movie-info p {
  margin: 0 0 4px;
  font-size: 14px;
}

.rating {
  color: #f59e0b;
  font-weight: 600;
}

.error {
  color: #dc2626;
}
</style>
