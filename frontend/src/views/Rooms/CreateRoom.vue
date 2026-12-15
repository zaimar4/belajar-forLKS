<script setup>
import { reactive } from 'vue';
import { RoomStore } from '@/stores/RoomStore';
import router from '@/routes';

const form = reactive({
    name: '',
    capacity: '',
});

async function HandleForm() {
    const res = await RoomStore.fetchCreateRoom(form);
    if (res && !RoomStore.error) {
        router.push('/admin/rooms');
    }
}
</script>

<template>
    <div>
        <form @submit.prevent="HandleForm">
            <div class="field">
                <label>Name</label>
                <input type="text" placeholder="Nama Room (misal: Studio 1)" v-model="form.name" required />
            </div>

            <div class="field">
                <label>Capacity</label>
                <input type="number" min="1" placeholder="Kapasitas kursi" v-model="form.capacity" required />
            </div>

            <button type="submit" class="full" :disabled="RoomStore.loading">
                {{ RoomStore.loading ? 'Saving...' : 'Create Room' }}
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

input {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 14px;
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
