import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

export const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/login', name: 'login', component: () => import('../views/LoginView.vue'), meta: { guest: true } },
    { path: '/', name: 'tasks', component: () => import('../views/TasksView.vue') },
    { path: '/:pathMatch(.*)*', redirect: '/' },
  ],
})

router.beforeEach(async (to) => {
  const auth = useAuthStore()
  if (to.meta.guest) return auth.isAuthenticated ? { name: 'tasks' } : true
  if (!auth.isAuthenticated) return { name: 'login' }
  await auth.fetchMe().catch(() => auth.clear())
  return auth.isAuthenticated ? true : { name: 'login' }
})
