
const BASE_URL = import.meta.env.VITE_API_URL

async function requestAPi(endpoint, options = {}) {
    const token = localStorage.getItem('token')

    const headers = {
        Accept: 'application/json',
        'Content-Type': 'application/json',
        ...(token ? { Authorization: `Bearer ${token}` } : {}),
        ...options.headers,
    }

    try {
        const response = await fetch(`${BASE_URL}/${endpoint.replace(/^\//, '')}`, {
            ...options,
            headers,
        })
        if (!response.ok) {
            const errorBody = await response.json().catch(() => null)
            throw new Error(errorBody?.message || `HTTP Error : ${response.status}`)
        }
        return response.status === 204 ? null : await response.json()
    } catch (error) {
        console.error('API Request gagal:', error.message)
        throw error
    }
}
export default requestAPi