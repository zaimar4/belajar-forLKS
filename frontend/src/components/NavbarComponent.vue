<script setup>
import { useRouter } from 'vue-router'
import { authStore } from '@/stores/AuthStrore'

const router = useRouter()

function handleLogout() {
  authStore.logout()
  router.push('/login')
}
</script>

<template>
  <nav class="navbar">
    <div class="menu">
      <RouterLink to="/" class="brand">MovieApp</RouterLink>
      <RouterLink to="/movies">Movies</RouterLink>
    </div>

    <div class="links">

      <template v-if="!authStore.token">
        <RouterLink to="/login">Login</RouterLink>
        <RouterLink to="/register">Register</RouterLink>
      </template>

      <template v-else>
        <span>Halo, {{ authStore.user?.name ?? 'User' }}</span>
        <RouterLink :to="authStore.user?.role === 'admin' ? '/admin' : '/'">
          {{ authStore.user?.role === 'admin' ? 'Admin Dashboard' : 'Dashboard' }}
        </RouterLink>
        <button type="button" @click="handleLogout">Logout</button>
      </template>
    </div>
  </nav>
</template>

<style scoped>
.navbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 24px;
  border-bottom: 1px solid #e5e7eb;
  position: sticky;
  top: 0;
  left:0;
  width: 100%;
  box-sizing: border-box;
  z-index: 50;
  background-color: #e5e7eb;
}
.links {
  display: flex;
  gap: 16px;
  align-items: center;
}
.menu{
  display: flex;
  align-items: center;
  gap: 16px;
}
</style>