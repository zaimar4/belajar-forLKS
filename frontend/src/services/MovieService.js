import requestAPi from "@/api/api";

export async function getMovies(page = 1, search = '', perPage = 10){
    const params = new URLSearchParams({page,per_page : perPage})
    if(search) params.append('search', search)
        return await requestAPi(`Movies?${params.toString()}`)
}
export async function showMovie(slug) {
    return await requestAPi(`movies/${slug}`)
}
export async function  createMovie(Payload) {
    return await requestAPi('movies',{
        method : 'POST',
        body : JSON.stringify(Payload),
    })
}
export async function deleteMovies(slug) {
    return await requestAPi(`movies/${slug}`, {
        method: 'DELETE',
    })
}
export async function updateMovie(slug, Payload) {
    return await requestAPi(`movies/${slug}`,{
        method : 'PATCH',
        body : JSON.stringify(Payload)
    })
}