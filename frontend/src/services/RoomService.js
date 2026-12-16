import requestAPi from "@/api/api";

export async function getRooms(page = 1, search = '', perPage = 10){
    const params = new URLSearchParams({ page, per_page: perPage })
    if(search) params.append('search', search)
    return await requestAPi(`rooms?${params.toString()}`)
}
export async function detailRoom(slug) {
        return await requestAPi(`rooms/${slug}`)
}
export async function updateRoom(slug, payload) {
    return await requestAPi(`rooms/${slug}`, {
        method: 'PATCH',
        body: JSON.stringify(payload),
    })
}
export async function createRoom(Payload) {
    return await requestAPi('rooms',{
        method : 'POST',
        body : JSON.stringify(Payload)
    })
}
export async function deleteROom(slug) {
    return await requestAPi(`rooms/${slug}`, {
        method: 'DELETE',
    })
}