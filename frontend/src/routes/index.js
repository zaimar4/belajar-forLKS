import { createRouter,createWebHistory } from "vue-router";
import HomePage from "@/views/HomePage.vue";
import LoginPage from "@/views/LoginPage.vue";
import RegisterPage from "@/views/RegisterPage.vue";
import DetailMoviePage from "@/views/DetailMoviePage.vue";

const routes = [
    {path : '/', name : 'home', component : HomePage},
    {path : '/login', name : 'login', component : LoginPage},
    {path : '/register', name : 'register', component : RegisterPage},
    {path : '/movies/:slug', name : 'movie-detail', component : DetailMoviePage}
]
const router = createRouter({
  history: createWebHistory(),
  routes,
})

export default router