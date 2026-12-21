<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { errorMessage } from '../api/http'
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()
const router = useRouter()
const email = ref('admin@techsolutions.com')
const password = ref('password')
const error = ref('')
const loading = ref(false)

const demoUsers = ['admin@techsolutions.com', 'maria@techsolutions.com', 'admin@digitalmarketing.com', 'admin@startupx.com']

async function submit() {
  loading.value = true
  error.value = ''
  try {
    await auth.login(email.value, password.value)
    router.push({ name: 'tasks' })
  } catch (e) {
    error.value = errorMessage(e, 'Não foi possível entrar.')
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <section class="login">
    <div class="login-card">
      <div class="brand big"><span class="logo">◆</span> OpsHub</div>
      <p class="muted">Plataforma de operações multiempresa. Entre com um usuário de demonstração.</p>
      <form @submit.prevent="submit">
        <label>E-mail <input v-model="email" type="email" required autocomplete="username" /></label>
        <label>Senha <input v-model="password" type="password" required autocomplete="current-password" /></label>
        <p v-if="error" class="error">{{ error }}</p>
        <button class="btn full" :disabled="loading">{{ loading ? 'Entrando…' : 'Entrar' }}</button>
      </form>
      <div class="demo">
        <span class="muted">Usuários de demo (senha <code>password</code>):</span>
        <button v-for="u in demoUsers" :key="u" type="button" class="chip" @click="email = u">{{ u }}</button>
      </div>
    </div>
  </section>
</template>
