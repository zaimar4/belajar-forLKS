import requestAPi from "@/api/api";

export async function getSchedule(page = 1, search = '', perPage =10) {
    const params = new URLSearchParams({page, per_page : perPage})
    if(search) 
        params.append('search',search)
    return await requestAPi(`schedules?${params.toString}`)
}