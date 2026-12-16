import { createSchedule, detailSchdule, getSchedule } from "@/services/ScheduleService";
import { reactive } from "vue";

export const ScheduleStore = reactive({
    schedules : [],
    selectedSchedule : null,
    loading :false,
    error : null,
    currentPage : 1,
    lastPage : 1,
    search : '',

    async fetchSchedules({page = 1, search = this.search, perPage = 10} = {}){
        this.loading = true
        this.error = null
        this.search = search

        try{
            const res = await getSchedule(page,this.search,perPage)
            this.schedules = res.data
            this.currentPage = res.meta?.current_page ?? 1
            this.lastPage = res.meta?.last_page ?? 1
        }
        catch(err){
            this.error = err.message || 'FAiled to get schedules'
        }finally{
            this.loading = false
        }
    },
    async fetchDetailSchedule(id){
        this.loading = true
        this.error = null
        try{
            const res = await detailSchdule(id) 
            this.selectedSchedule = res.schedule ?? res.data ?? res
        }catch(err){
            this.error = err.message || 'FAiled to get Schedules'
        }finally{
            this.loading = false
        }
    },
    async fetchCreateSchedule(payload){
        this.loading = true
        this.error = null
        try{
            const res = await createSchedule(payload)
            if(res.data){
                this.schedules.unshift(res.data)
            }
            return res
        }catch(err){
            this.error = err.message || 'Failed to Create Schedule'
        }finally{
            this.loading = false
        }
    }
})