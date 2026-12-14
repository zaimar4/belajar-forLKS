import {defineStore} from 'pinia'
import { getMovies } from '@/services/MovieService'


export const useMovieStore = defineStore('movie', {
    state : ()=> ({
        movies : [],
        loading : false,
        error : null,
        currentPage : 1,
        lastPage : 1
    }),

    actions : {
        async fetchMovies ({page = 1, search ='', perPage = 10} = {}){
            this.loading = true
            this.error = null

            try{
                const request = await getMovies({page,search,perPage})
                this.movies = request.data
                this.currentPage = request.meta ?. current_page ?? 1
                this.lastPage = request.meta ?. last_page ?? 1
            }catch(err){
                this.error = err.message
            }finally{
                this.loading = false
            }
        } 
    }
})