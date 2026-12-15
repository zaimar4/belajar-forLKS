<script setup>
import { onMounted } from 'vue';
import { movieStore } from '@/stores/MovieStore';
import Pagination from '@/components/Pagination.vue';

onMounted(() => {
     movieStore.fetchMovies()
})

function formatDate(dateString) {
  if (!dateString) return '-'
  return new Date(dateString).toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
  })
}
</script>

<template>
    <div>
        <p v-if="movieStore.loading">
            loading
        </p>
        <p v-else-if="movieStore.error">
            {{ movieStore.error }}
        </p>
        <RouterLink
            class="card"
            v-for="movie in movieStore.movies"
            :key="movie.id"
            :to="`/movies/${movie.slug}`"
        >
            <div class="img-warp">
            <img :src="movie.thumbnail " alt="thumbnail">
            </div>
            <div class="inf-wrap">
                <h3 class="title">{{ movie.title }} </h3>
                <p class=" star">{{ movie.ratings }} / 10</p>
                <p class="Rdate">{{ formatDate(movie.release_date) }}</p>
            </div>

        </RouterLink>
        <Pagination
            v-if="!movieStore.loading && !movieStore.error"
            :current-page="movieStore.currentPage"
            :last-page="movieStore.lastPage"
            @change-page="(page) => movieStore.fetchMovies({ page })"
        />
    </div>
</template>

<style  scoped>

    .card {
        padding: 20px;
        margin: 10px;
        border: 1px white solid;
        display: flex;
          box-shadow: 0px 4px 10px 0px rgba(0, 0, 0, 0.2);
    }
    .img-warp{
        margin: 10px;
    }
    .img-warp img{
        height: 70px;
        width: 50px;
    }
</style>