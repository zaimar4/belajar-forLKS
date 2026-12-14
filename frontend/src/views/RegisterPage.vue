<script setup>
import { ref } from 'vue'
import { useAuthStore } from '@/stores/AuthStrore'

const authStore = useAuthStore()
const name = ref('')
const email = ref('')
const password = ref('')
const passwordConfirmation = ref('')
const showPassword = ref(false)

async function handleRegister() {
  await authStore.register({
    name: name.value,
    email: email.value,
    password: password.value,
    password_confirmation: passwordConfirmation.value,
  })
}
</script>

<template>
  <form @submit.prevent="handleRegister">
    <input v-model="name" type="text" placeholder="Nama" required />
    <input v-model="email" type="email" placeholder="Email" required />
    <div>
      <input
        v-model="password"
        :type="showPassword ? 'text' : 'password'"
        placeholder="Password"
        required
      />
      <button type="button" @click="showPassword = !showPassword">
        {{ showPassword ? 'Hide' : 'Show' }}
      </button>
    </div>
    <input
      v-model="passwordConfirmation"
      :type="showPassword ? 'text' : 'password'"
      placeholder="Konfirmasi Password"
      required
    />

    <button type="submit" :disabled="authStore.loading">
      {{ authStore.loading ? 'Loading...' : 'Register' }}
    </button>

    <p v-if="authStore.error">{{ authStore.error }}</p>
  </form>
</template>