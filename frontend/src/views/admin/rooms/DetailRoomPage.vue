<script setup>
import { onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { RoomStore } from '@/stores/RoomStore'

const route = useRoute()

onMounted(() => {
  RoomStore.fetchDetailRoom(route.params.slug)
})

function statusClass(status) {
  switch (status?.toLowerCase()) {
    case 'available':
      return 'badge-green'
    case 'maintenance':
      return 'badge-yellow'
    case 'unavailable':
      return 'badge-red'
    default:
      return 'badge-gray'
  }
}
</script>

<template>
  <div class="detail-page">
    <RouterLink to="/admin/rooms" class="back-btn">← Kembali</RouterLink>

    <p v-if="RoomStore.loading">Loading...</p>
    <p v-else-if="RoomStore.error" class="error">{{ RoomStore.error }}</p>

    <div v-else-if="RoomStore.selectedRoom" class="card">
      <div class="card-header">
        <h1>{{ RoomStore.selectedRoom.name }}</h1>
        <span v-if="RoomStore.selectedRoom.status" class="badge" :class="statusClass(RoomStore.selectedRoom.status)">
          {{ RoomStore.selectedRoom.status }}
        </span>
      </div>

      <p><strong>Kode Room:</strong> {{ RoomStore.selectedRoom.room_code ?? '-' }}</p>
      <p><strong>Kapasitas:</strong> {{ RoomStore.selectedRoom.capacity }} kursi</p>

      <div v-if="RoomStore.selectedRoom.seats?.length" class="seats-section">
        <h3>Daftar Kursi ({{ RoomStore.selectedRoom.seats.length }})</h3>
        <div class="seats-grid">
          <span v-for="seat in RoomStore.selectedRoom.seats" :key="seat.id" class="seat-chip">
            {{ seat.seat_number }}
          </span>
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
  border-radius: 10px;
  padding: 24px;
}

.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 16px;
}

.card-header h1 {
  margin: 0;
  font-size: 24px;
}

.badge {
  padding: 4px 10px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 600;
  text-transform: capitalize;
}
.badge-green  { background: #dcfce7; color: #166534; }
.badge-yellow { background: #fef9c3; color: #854d0e; }
.badge-red    { background: #fee2e2; color: #991b1b; }
.badge-gray   { background: #f3f4f6; color: #374151; }

.seats-section {
  margin-top: 20px;
}

.seats-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.seat-chip {
  padding: 6px 12px;
  background-color: #f3f4f6;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  font-size: 13px;
  font-weight: 600;
}

.error {
  color: #dc2626;
}
</style>
