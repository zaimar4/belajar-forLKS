<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { authStore } from '@/stores/AuthStrore'

const router = useRouter()
const email = ref('')
const password = ref('')
const showPassword = ref(false)

async function handleLogin() {
  try {
    await authStore.login({
      email: email.value,
      password: password.value,
    })

    if (authStore.user?.role === 'admin') {
      router.push('/admin')
    } else {
      router.push('/')
    }
  } catch (error) {
    alert(error.message || authStore.error || 'Login Gagal')
  }
}
</script>

<template>
  <form @submit.prevent="handleLogin">
    <h2>Login</h2>

    <input v-model="email" type="email" placeholder="Email" required />

    <div class="password-row">
      <input
        v-model="password"
        :type="showPassword ? 'text' : 'password'"
        placeholder="Password"
        required
      />
      <button type="button" class="btn-toggle" @click="showPassword = !showPassword">
        {{ showPassword ? 'Hide' : 'Show' }}
      </button>
    </div>

    <button type="submit" :disabled="authStore.loading">
      {{ authStore.loading ? 'Loading...' : 'Login' }}
    </button>
  </form>
</template>

<style scoped>
form {
  display: flex;
  flex-direction: column;
  gap: 12px;
  max-width: 420px;
  margin: 40px auto;
  padding: 24px;
  border: 1px solid #e5e7eb;
  border-radius: 10px;
  background-color: #ffffff;
}

h2 {
  margin: 0 0 4px;
  text-align: center;
}

input {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  font-size: 14px;
  box-sizing: border-box;
}

.password-row {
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

.btn-toggle {
  background-color: #e5e7eb;
  color: #111827;
  white-space: nowrap;
}
</style>
