import requestAPi from "@/Api/api";

export async function getMovies(){
    return await requestAPi('/Movies')
}