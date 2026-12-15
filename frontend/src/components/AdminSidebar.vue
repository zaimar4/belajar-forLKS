<script setup>
import { reactive } from 'vue'
import { useRouter } from 'vue-router'
import { authStore } from '@/stores/AuthStrore'

const router = useRouter()

const openModules = reactive({
  movies: true,
})

function toggleModule(name) {
  openModules[name] = !openModules[name]
}

function handleLogout() {
  authStore.logout()
  router.push('/login')
}
</script>

<template>
  <aside class="sidebar">
    <div class="brand">
      <h2>Admin Panel</h2>
      <p>{{ authStore.user?.name ?? 'Admin' }}</p>
    </div>

    <nav class="menu">
      <button type="button" class="menu-toggle" @click="toggleModule('movies')">
        <span>MODUL MOVIES</span>
        <span>{{ openModules.movies ? '▾' : '▸' }}</span>
      </button>
      <div v-show="openModules.movies" class="submenu">
        <RouterLink to="/admin/movies" class="menu-item">List Movies</RouterLink>
        <RouterLink to="/admin/movies/create" class="menu-item">+ Create Movie</RouterLink>
      </div>
    </nav>

    <div class="sidebar-footer">
      <RouterLink to="/" class="menu-item">← Ke Home</RouterLink>
      <button type="button" class="btn-logout" @click="handleLogout">Logout</button>
    </div>
  </aside>
</template>

<style scoped>
.sidebar {
  width: 240px;
  background-color: #111827;
  color: #ffffff;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  padding: 24px 16px;
  box-sizing: border-box;
  flex-shrink: 0;
}

.brand h2 {
  margin: 0 0 4px;
  font-size: 20px;
}

.brand p {
  margin: 0 0 24px;
  font-size: 13px;
  color: #9ca3af;
}

.menu {
  display: flex;
  flex-direction: column;
  gap: 6px;
  flex: 1;
}

.menu-toggle {
  display: flex;
  justify-content: space-between;
  align-items: center;
  width: 100%;
  background: transparent;
  border: none;
  font-size: 11px;
  font-weight: 700;
  color: #9ca3af;
  padding: 8px 10px;
  letter-spacing: 0.05em;
  cursor: pointer;
}

.menu-toggle:hover {
  color: #ffffff;
}

.submenu {
  display: flex;
  flex-direction: column;
  gap: 4px;
  padding-left: 8px;
}

.menu-item {
  display: block;
  padding: 10px 12px;
  border-radius: 6px;
  color: #d1d5db;
  text-decoration: none;
  font-size: 14px;
}

.menu-item:hover,
.menu-item.router-link-exact-active {
  background-color: #1f2937;
  color: #ffffff;
}

.sidebar-footer {
  display: flex;
  flex-direction: column;
  gap: 8px;
  border-top: 1px solid #374151;
  padding-top: 16px;
}

.btn-logout {
  padding: 10px 12px;
  background-color: #dc2626;
  color: #ffffff;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-weight: 600;
}
</style>
