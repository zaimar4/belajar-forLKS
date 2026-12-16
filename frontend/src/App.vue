<script setup>
import { useRoute } from 'vue-router'
import Navbar from './components/NavbarComponent.vue'

const route = useRoute()
</script>

<template>
  <Navbar v-if="!route.meta.hideNavbar" />
  <RouterView />
</template>

<style scoped>
</style>
