import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import { http, TOKEN_KEY } from '../api/http'
import type { User } from '../api/types'

export const useAuthStore = defineStore('auth', () => {
  const token = ref<string | null>(localStorage.getItem(TOKEN_KEY))
  const user = ref<User | null>(null)
  const isAuthenticated = computed(() => token.value !== null)

  function setSession(newToken: string, newUser: User) {
    token.value = newToken
    user.value = newUser
    localStorage.setItem(TOKEN_KEY, newToken)
  }

  async function login(email: string, password: string) {
    const { data } = await http.post<{ access_token: string; user: User }>('/auth/login', { email, password })
    setSession(data.access_token, data.user)
  }

  async function fetchMe() {
    if (!token.value || user.value) return
    const { data } = await http.get<{ data: User }>('/auth/me')
    user.value = data.data
  }

  async function logout() {
    try {
      await http.post('/auth/logout')
    } finally {
      clear()
    }
  }

  function clear() {
    token.value = null
    user.value = null
    localStorage.removeItem(TOKEN_KEY)
  }

  return { token, user, isAuthenticated, login, fetchMe, logout, clear, setSession }
})
