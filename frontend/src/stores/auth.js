import { defineStore } from 'pinia'
import axios from 'axios'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    token: localStorage.getItem('token') || null,
    permisos: { crear: false, editar: false, eliminar: false }
  }),
  actions: {
    async fetchUser() {
      try {
        const { data } = await axios.get('http://localhost:8000/api/me')
        
        this.user = data
        this.permisos = data.permisos
        
      } catch (error) {
        this.user = null
        this.permisos = { crear: false, editar: false, eliminar: false }
      }
    },
    async login(credentials) {
      try {
        const response = await axios.post('http://localhost:8000/api/login', credentials)
        this.token = response.data.token
        this.user = response.data.user
        localStorage.setItem('token', this.token)
        return true
      } catch (error) {
        return false
      }
    },
    async register(data) {
      try {
        const response = await axios.post('http://localhost:8000/api/register', data)
        this.token = response.data.token
        this.user = response.data.user
        localStorage.setItem('token', this.token)
        return true
      } catch (error) {
        return false
      }
    },
    async logout() {
      try {
        await axios.post('http://localhost:8000/api/logout')
      } catch (error) {
        console.error(error)
      } finally {
        this.token = null
        this.user = null
        localStorage.removeItem('token')
      }
    }
  }
})