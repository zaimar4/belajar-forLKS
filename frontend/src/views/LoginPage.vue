<script setup>
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/AuthStrore';
import { ref } from 'vue';

const router = useRouter()
const authStore = useAuthStore()
const email = ref('')
const password = ref('')

async function handleLogin() {
        await authStore.login({
            email : email.value,
            password : password.value
        })
        router.push('/')
}

</script>

<template>
    <form @submit.prevent ="handleLogin">
        <input v-model="email" type="email" placeholder="email" required>
        <input v-model="password" type="password" placeholder="password" required>
        <button type="submit" :disabled="authStore.loading">
            {{ authStore.loading ? 'Loading...' : 'Login' }}
        </button>
        <p v-if="authStore.error">{{ formstDate(movie.release_date) }}</p>
    </form>
</template>

<style scoped>

</style>