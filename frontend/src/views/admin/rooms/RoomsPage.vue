<script setup>
import { onMounted } from 'vue'
import { RoomStore } from '@/stores/RoomStore'
import Pagination from '@/components/Pagination.vue'
import LinkButton from '@/components/LinkButton.vue'

onMounted(() => {
  RoomStore.fetchRooms()
})
async function handleDelete(slug) {
  if (!confirm('Yakin?, Aksi ini tidak bisa di batalkan')) return
  await RoomStore.fetchDeleteRoom(slug)
}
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
  <div class="page">
    <div class="head" >
      <h1>Daftar Rooms</h1>
      <LinkButton to="/admin/rooms/create" color="#16a34a" label="+ Create Room" />
    </div>


    <p v-if="RoomStore.loading">Loading...</p>
    <p v-else-if="RoomStore.error" class="error">{{ RoomStore.error }}</p>

    <div v-else class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Room Code</th>
            <th>Slug</th>
            <th>Room Name</th>
            <th>Capacity</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="room in RoomStore.rooms" :key="room.id">
            <td>{{ room.room_code }}</td>
            <td>{{ room.slug }}</td>
            <td>{{ room.name }}</td>
            <td>{{ room.capacity }}</td>
            <td>
            <span class="badge" :class="statusClass(room.status)">
                {{ room.status }}
            </span>
            </td>
            <td class="actions">
              <RouterLink :to="`/admin/rooms/${room.slug ?? room.id}`" class="btn-detail">
                Detail
              </RouterLink>
              <RouterLink :to="`/admin/rooms/${room.slug ?? room.id}/edit`" class="btn-edit">
                Edit
              </RouterLink>
              <button @click="handleDelete(room.slug)" type="button" class="btn-delete">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <Pagination
      v-if="!RoomStore.loading && !RoomStore.error"
      :current-page="RoomStore.currentPage"
      :last-page="RoomStore.lastPage"
      @change-page="(page) => RoomStore.fetchRooms({ page })"
    />
  </div>
</template>

<style scoped>
.page {
  color: #111827;
}
.head{
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

h1 {
  margin: 0;
  font-size: 24px;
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

.error {
  color: #dc2626;
}

.btn-detail {
  color: #2563eb;
  text-decoration: none;
  font-weight: 600;
}

.actions {
  display: flex;
  gap: 10px;
  align-items: center;
}

.btn-edit {
  color: #d97706;
  text-decoration: none;
  font-weight: 600;
}
.btn-delete{
  border: none;
  padding: 10px;
  color: red;
  background-color: white;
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
</style>
