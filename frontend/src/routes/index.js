import { createRouter, createWebHistory } from 'vue-router'
import { authStore } from '@/stores/AuthStrore'
import HomePage from '@/views/guest/HomePage.vue'
import DetailMoviePage from '@/views/guest/movies/DetailMoviePage.vue'
import LoginPage from '@/views/auth/LoginPage.vue'
import RegisterPage from '@/views/auth/RegisterPage.vue'
import AdminLayout from '@/views/admin/AdminLayout.vue'
import AdminDashboardPage from '@/views/admin/AdminDashboardPage.vue'
import AdminMoviesPage from '@/views/admin/movies/AdminMoviesPage.vue'
import CreateMoviePage from '@/views/admin/movies/CreateMoviePage.vue'
import EditMoviePage from '@/views/admin/movies/EditMoviePage.vue'
import RoomsPage from '@/views/admin/rooms/RoomsPage.vue'
import CreateRoom from '@/views/admin/rooms/CreateRoom.vue'
import EditRoom from '@/views/admin/rooms/EditRoom.vue'
import DetailRoomPage from '@/views/admin/rooms/DetailRoomPage.vue'
import SchedulesPage from '@/views/admin/schedules/SchedulesPage.vue'
import ScheduleCreate from '@/views/admin/schedules/ScheduleCreate.vue'
import ScheduleDetail from '@/views/admin/schedules/ScheduleDetail.vue'
import MoviesPage from '@/views/guest/movies/MoviesPage.vue'

const routes = [
  // Guest / Publik (tanpa login)
  { path: '/', name: 'home', component: HomePage },
  { path: '/login', name: 'login', component: LoginPage },
  { path: '/register', name: 'register', component: RegisterPage },
  {path : '/movies',name : 'movies',component:MoviesPage},
  { path: '/movies/:slug', name: 'movie-detail', component: DetailMoviePage },

  // Admin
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
      { path: 'schedules', name: 'admin-schedules', component: SchedulesPage },
      { path: 'schedules/create', name: 'admin-create-schedule', component: ScheduleCreate },
      { path: 'schedules/:id', name: 'admin-schedule-detail', component: ScheduleDetail },
      {path:'rooms/delete',name:'admin-delete-room,c'}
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
