<script setup>
import { reactive, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { RoomStore } from '@/stores/RoomStore'

const route = useRoute()
const router = useRouter()

const form = reactive({
  name: '',
  capacity: '',
  status: 'available',
})

onMounted(async () => {
  await RoomStore.fetchDetailRoom(route.params.slug)
  const r = RoomStore.selectedRoom
  if (r) {
    form.name = r.name ?? ''
    form.capacity = r.capacity ?? ''
    form.status = r.status ?? 'available'
  }
})

async function HandleForm() {
  try {
    await RoomStore.fetchUpdateRoom(route.params.slug, form)
    router.push('/admin/rooms')
  } catch (err) {
    alert(err.message || RoomStore.error || 'Gagal mengupdate room')
  }
}
</script>

<template>
  <div>
    <form @submit.prevent="HandleForm">
      <div class="field">
        <label>Name</label>
        <input type="text" placeholder="Nama Room" v-model="form.name" required />
      </div>

      <div class="field">
        <label>Capacity</label>
        <input type="number" min="1" placeholder="Kapasitas kursi" v-model="form.capacity" required />
      </div>

      <div class="field full">
        <label>Status</label>
        <select v-model="form.status" required>
          <option value="available">Available</option>
          <option value="maintenance">Maintenance</option>
          <option value="closed">Closed</option>
        </select>
      </div>

      <button type="submit" class="full" :disabled="RoomStore.loading">
        {{ RoomStore.loading ? 'Updating...' : 'Update Room' }}
      </button>

      <p v-if="RoomStore.error" class="error full">{{ RoomStore.error }}</p>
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
