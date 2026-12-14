import requestAPi from "@/api/api";

export async function Login(Credentials) {
    return await requestAPi('Login',{
        method : 'POST',
         body : JSON.stringify(Credentials)
    })
}
export async function  Register(Payload) {
    return await requestAPi('Register',{
        method : 'POST',
        body : JSON.stringify(Payload)
    })
}