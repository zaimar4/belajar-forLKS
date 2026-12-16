<script setup>
import { onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { ScheduleStore } from '@/stores/ScheduleStore'
import Pagination from '@/components/Pagination.vue'
import LinkButton from '@/components/LinkButton.vue'

const router = useRouter()

onMounted(() => {
  ScheduleStore.fetchSchedules()
})

function formatDate(dateString) {
  if (!dateString) return '-'
  return new Date(dateString).toLocaleString('id-ID', {
    day: 'numeric',
    month: 'short',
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
  <div class="page">
    <div class="head">
      <h1>Daftar Schedules</h1>
      <LinkButton to="/admin/schedules/create" color="#16a34a" label="+ Create Schedule" />
    </div>

    <p v-if="ScheduleStore.loading">Loading...</p>
    <p v-else-if="ScheduleStore.error" class="error">{{ ScheduleStore.error }}</p>

    <div v-else class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Schedule Code</th>
            <th>Schedule Name</th>
            <th>Movie</th>
            <th>Room</th>
            <th>Price</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <tr
            v-for="schedule in ScheduleStore.schedules"
            :key="schedule.id"
            class="clickable-row"
            @click="router.push(`/admin/schedules/${schedule.id}`)"
          >
            <td>{{ schedule.schedule_code }}</td>
            <td>{{ schedule.schedule_name }}</td>
            <td>{{ schedule.movie?.title ?? '-' }}</td>
            <td>{{ schedule.room?.name ?? '-' }}</td>
            <td>{{ formatPrice(schedule.price) }}</td>
            <td>{{ formatDate(schedule.start_date) }}</td>
            <td>{{ formatDate(schedule.end_date) }}</td>
            <td>
              <span class="badge" :class="statusClass(schedule.status)">
                {{ schedule.status }}
              </span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <Pagination
      v-if="!ScheduleStore.loading && !ScheduleStore.error"
      :current-page="ScheduleStore.currentPage"
      :last-page="ScheduleStore.lastPage"
      @change-page="(page) => ScheduleStore.fetchSchedules({ page })"
    />
  </div>
</template>

<style scoped>
.page {
  color: #111827;
}

.head {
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
  overflow-x: auto;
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

.badge {
  padding: 4px 10px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 600;
  white-space: nowrap;
}

.badge-green  { background: #dcfce7; color: #166534; }
.badge-yellow { background: #fef9c3; color: #854d0e; }
.badge-red    { background: #fee2e2; color: #991b1b; }
.badge-gray   { background: #f3f4f6; color: #374151; }

.error {
  color: #dc2626;
}

.clickable-row {
  cursor: pointer;
}

.clickable-row:hover {
  background-color: #f3f4f6;
}
</style>
