import { defineStore } from "pinia";
import { Login as loginApi, Register as registerApi } from "@/services/AuthService";

export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: JSON.parse(localStorage.getItem('user') || 'null'),
        token: localStorage.getItem('token') || null,
        loading: false,
        error: null,
    }),
    actions: {
        async login(credentials) {
            this.loading = true;
            this.error = null;
            try {
                const request = await loginApi(credentials);
                this.token = request.data.token;
                this.user = request.data.user ?? null;
                localStorage.setItem('token', this.token);
                localStorage.setItem('user', JSON.stringify(this.user));
                return request;
            } catch (err) {
                this.error = err.message;
                throw err;
            } finally {
                this.loading = false;
            }
        },
        async register(payload) {
            this.loading = true;
            this.error = null;
            try {
                const request = await registerApi(payload);
                if (request.data?.token) {
                    this.token = request.data.token;
                    this.user = request.data.user ?? null;
                    localStorage.setItem('token', this.token);
                    localStorage.setItem('user', JSON.stringify(this.user));
                }
                return request;
            } catch (err) {
                this.error = err.message;
                throw err;
            } finally {
                this.loading = false;
            }
        },
        logout() {
            this.token = null;
            this.user = null;
            localStorage.removeItem('token');
            localStorage.removeItem('user');
        },
    },
});
