import { createRouter, createWebHistory } from 'vue-router'
import { authStore } from '@/stores/AuthStrore'
import HomePage from '@/views/HomePage.vue'
import LoginPage from '@/views/LoginPage.vue'
import RegisterPage from '@/views/RegisterPage.vue'
import DetailMoviePage from '@/views/Movies/DetailMoviePage.vue'
import CreateMoviePage from '@/views/Movies/CreateMoviePage.vue'
import EditMoviePage from '@/views/Movies/EditMoviePage.vue'
import RoomsPage from '@/views/Rooms/RoomsPage.vue'
import CreateRoom from '@/views/Rooms/CreateRoom.vue'
import EditRoom from '@/views/Rooms/EditRoom.vue'
import DetailRoomPage from '@/views/Rooms/DetailRoomPage.vue'
import AdminLayout from '@/views/Admin/AdminLayout.vue'
import AdminDashboardPage from '@/views/Admin/AdminDashboardPage.vue'
import AdminMoviesPage from '@/views/Movies/AdminMoviesPage.vue'

const routes = [
  { path: '/', name: 'home', component: HomePage },
  { path: '/login', name: 'login', component: LoginPage },
  { path: '/register', name: 'register', component: RegisterPage },
  { path: '/movies/:slug', name: 'movie-detail', component: DetailMoviePage },
  {
    path: '/admin',
    component: AdminLayout,
    meta: { requireAdmin: true, hideNavbar: true },
    children: [
      { path: '', name: 'admin-dashboard', component: AdminDashboardPage },
      { path: 'movies', name: 'admin-movies', component: AdminMoviesPage },
      { path: 'movies/create', name: 'admin-create-movie', component: CreateMoviePage },
      { path: 'movies/:slug/edit', name: 'admin-edit-movie', component: EditMoviePage },
      { path: 'rooms', name: 'admin-rooms', component: RoomsPage },
      { path: 'rooms/create', name: 'admin-create-room', component: CreateRoom },
      { path: 'rooms/:slug/edit', name: 'admin-edit-room', component: EditRoom },
      { path: 'rooms/:slug', name: 'admin-room-detail', component: DetailRoomPage },
    ],
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

router.beforeEach((to) => {
  if (to.matched.some((record) => record.meta.requireAdmin)) {
    if (!authStore.token) return '/login'
    if (authStore.user?.role !== 'admin') return '/'
  }
})

export default router
