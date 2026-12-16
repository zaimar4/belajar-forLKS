import { reactive } from 'vue'
import { getMovies, showMovie, createMovie, deleteMovies, updateMovie } from '@/services/MovieService'

export const movieStore = reactive({
  movies: [],
  selectedMovie: null,
  loading: false,
  error: null,
  currentPage: 1,
  lastPage: 1,
  search: '',

  async fetchMovies({ page = 1, search = this.search, perPage = 10 } = {}) {
    this.loading = true
    this.error = null
    this.search = search

    try {
      const request = await getMovies(page, this.search, perPage)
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
  async fetchCreateMovei(payload){
    this.loading = true
    this.error = null
    try{
      const request = await createMovie(payload) 
      if(request.data){
        this.movies.unshift(request.data)
      }
      return request
    }catch(err){
      this.error = err.message || 'Gagal Create Movie'
    }finally{
      this.loading =false
    }
    },
    async fetchDeleteMovie(slug){
      this.loading = true 
      this.error = null 
      try{
        await deleteMovies(slug)
        this.movies = this.movies.filter((movie) => movie.slug !== slug)
      }catch(err){
        this.error = err.message || 'Gagal Menghapus Movie'
      }finally{
        this.loading = false
      }
    },
    async fetchUpdateMovie(slug, payload){
      this.loading = true
      this.error = null
      try{
        const res = await updateMovie(slug, payload)
        const updated = res.movie ?? res.data ?? res
        const index = this.movies.findIndex((m) => m.slug === slug)
        if (index !== -1) {
          this.movies[index] = updated
        }
        return res
      }catch(err){
        this.error = err.message || 'Gagal Mengupdate Movie'
        throw err
      }finally{
        this.loading = false
      }
    }
})
