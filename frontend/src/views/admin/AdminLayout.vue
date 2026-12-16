<script setup>
import Sidebar from '@/components/SidebarComponent.vue'
</script>

<template>
  <div class="admin-layout">
    <Sidebar />

    <main class="content">
      <RouterView />
    </main>
  </div>
</template>

<style scoped>
.admin-layout {
  display: flex;
  min-height: 100vh;
  background-color: #f3f4f6;
}

.content {
  flex: 1;
  padding: 28px;
  overflow-x: auto;
}
</style>
