<script setup lang="ts">
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()
const router = useRouter()

async function logout() {
  await auth.logout()
  router.push({ name: 'login' })
}
</script>

<template>
  <header class="topbar">
    <div class="brand"><span class="logo">◆</span> OpsHub</div>
    <div class="who" v-if="auth.user">
      <span class="company">{{ auth.user.company.name }}</span>
      <span class="muted">{{ auth.user.name }}</span>
      <button class="btn ghost small" @click="logout">Sair</button>
    </div>
  </header>
</template>
