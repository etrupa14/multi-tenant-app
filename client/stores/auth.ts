import { defineStore } from 'pinia'
import { UserRole, type UserRoleType } from '~/constants/enums'

interface User {
  id: number
  name: string
  email: string
  role: UserRoleType
  organization: {
    id: number
    name: string
  }
}

interface AuthState {
  user: User | null
  token: string | null
  loading: boolean
}

export const useAuthStore = defineStore('auth', {
  state: (): AuthState => ({
    user: null,
    token: null,
    loading: false,
  }),

  getters: {
    isAuthenticated: (state) => !!state.token,
    isAdmin: (state) => state.user?.role === UserRole.ADMIN,
    isAccountant: (state) => state.user?.role === UserRole.ACCOUNTANT,
  },

  actions: {
    async login(email: string, password: string) {
      this.loading = true
      try {
        const config = useRuntimeConfig()
        const response = await $fetch<{ user: { data: User }, token: string }>(`${config.public.apiUrl}/api/login`, {
          method: 'POST',
          body: { email, password },
        })

        this.token = response.token
        this.user = response.user.data

        // Store token in localStorage for persistence
        if (import.meta.client) {
          localStorage.setItem('auth_token', response.token)
        }

        return { success: true }
      } catch (error: any) {
        return {
          success: false,
          message: error.data?.message || 'Login failed',
        }
      } finally {
        this.loading = false
      }
    },

    async logout() {
      try {
        if (this.token) {
          const config = useRuntimeConfig()
          await $fetch(`${config.public.apiUrl}/api/logout`, {
            method: 'POST',
            headers: {
              Authorization: `Bearer ${this.token}`,
            },
          })
        }
      } catch (error) {
        console.error('Logout error:', error)
      } finally {
        this.user = null
        this.token = null
        if (import.meta.client) {
          localStorage.removeItem('auth_token')
        }
      }
    },

    async fetchUser() {
      if (!this.token) return false

      try {
        const config = useRuntimeConfig()
        const response = await $fetch<{ data: User }>(`${config.public.apiUrl}/api/me`, {
          headers: {
            Authorization: `Bearer ${this.token}`,
          },
        })

        this.user = response.data
        return true
      } catch (error) {
        // Token invalid, clear auth
        this.token = null
        this.user = null
        if (import.meta.client) {
          localStorage.removeItem('auth_token')
        }
        return false
      }
    },

    async initializeAuth() {
      if (import.meta.client) {
        const token = localStorage.getItem('auth_token')
        if (token) {
          this.token = token
          await this.fetchUser()
        }
      }
    },
  },
})
