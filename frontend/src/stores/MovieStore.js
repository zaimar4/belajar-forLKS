import { reactive } from 'vue'
import { getMovies, showMovie } from '@/services/MovieService'

export const movieStore = reactive({
  movies: [],
  selectedMovie: null,
  loading: false,
  error: null,
  currentPage: 1,
  lastPage: 1,

  async fetchMovies({ page = 1, search = '', perPage = 10 } = {}) {
    this.loading = true
    this.error = null

    try {
      const request = await getMovies(page, search, perPage)
      this.movies = request.data
      this.currentPage = request.meta?.current_page ?? 1
      this.lastPage = request.meta?.last_page ?? 1
    } catch (err) {
      this.error = err.message
    } finally {
      this.loading = false
    }
  },

  async fetchMovieDetail(slug) {
    this.loading = true
    this.error = null
    this.selectedMovie = null

    try {
      const res = await showMovie(slug)
      this.selectedMovie = res.movie ?? res.data ?? res
    } catch (err) {
      this.error = err.message || 'Gagal memuat detail film'
    } finally {
      this.loading = false
    }
  },
  async fetchCreateMovie = (param)
})
