import requestAPi from "@/api/api";

export async function getMovies(page = 1, search = '', perPage = 10){
    const params = new URLSearchParams({page,per_page : perPage})
    if(search) params.append('search', search)
        return await requestAPi(`Movies?${params.toString()}`)
}
export async function showMovie(slug) {
    return await requestAPi(`movies/${slug}`)
}