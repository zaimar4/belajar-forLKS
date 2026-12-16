import { reactive } from "vue";
import { createRoom, deleteROom, detailRoom, getRooms, updateRoom } from "@/services/RoomService";

export const RoomStore = reactive({
    rooms : [],
    loading : false,
    error : null,
    currentPage : 1,
    lastPage : 1,
    selectedRoom : null,

    async fetchRooms({page = 1, search = '',perPage = 10}= {}){
    this.loading = true
    this.error = null
    try{
        const request = await getRooms(page,search,perPage)
        this.rooms = request.data
        this.currentPage = request.meta?.current_page?? 1
        this.lastPage = request.meta?.last_page?? 1
    }catch(err){
        this.error = err.message
    }finally{
        this.loading = false
    }
},
async fetchDetailRoom(slug){
    this.loading = true
    this.error = null

    try{
        const res = await detailRoom(slug)
        this.selectedRoom = res.room ?? res.rooms ?? res.data ?? res
    }catch(err){
        this.error = err.message || 'Gagal memuat Detail'
    }finally{
        this.loading = false
    }
},
async fetchCreateRoom(Payload){
    this.loading = true
    this.error = null
    try{
        const request = await createRoom(Payload)
        if(request.data){
            this.rooms.unshift(request.data)
        }
        return request
    }catch(err){
        this.error = err.message || "failed to cretae room"
    }finally{
        this.loading = false
    }
},
async fetchUpdateRoom(slug, payload){
    this.loading = true
    this.error = null
    try{
        const res = await updateRoom(slug, payload)
        const updated = res.room ?? res.data ?? res
        const index = this.rooms.findIndex((r) => r.slug === slug || r.id === updated.id)
        if(index !== -1){
            this.rooms[index] = updated
        }
        return res
    }catch(err){
        this.error = err.message || 'Gagal mengupdate room'
        throw err
    }finally{
        this.loading = false
    }
},
async fetchDeleteRoom(slug){
    this.loading = true
    this.error = null
    try{
        await deleteROom(slug)
        this.rooms = this.rooms.filter((room) => room.slug !== slug)
    }catch(err){
        this.error = err.message || 'Gagal Menghapus Room'
    }finally{
        this.loading = false
    }
}
})

