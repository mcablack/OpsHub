<script setup lang="ts">
import { onMounted, reactive, ref, watch } from 'vue'
import { errorMessage } from '../api/http'
import { tasksApi } from '../api/tasks'
import { PRIORITY_OPTIONS, STATUS_OPTIONS, type Paginated, type Task, type TaskFilters, type TaskInput } from '../api/types'
import BadgePill from '../components/BadgePill.vue'
import TaskFormModal from '../components/TaskFormModal.vue'
import { formatDate, isOverdue } from '../utils/format'

const filters = reactive<TaskFilters>({ status: '', priority: '', search: '', page: 1 })
const result = ref<Paginated<Task> | null>(null)
const loading = ref(false)
const error = ref('')
const modalOpen = ref(false)
const editing = ref<Task | null>(null)
const toDelete = ref<Task | null>(null)

async function load() {
  loading.value = true
  error.value = ''
  try {
    result.value = await tasksApi.list(filters)
  } catch (e) {
    error.value = errorMessage(e)
  } finally {
    loading.value = false
  }
}

let timer: ReturnType<typeof setTimeout> | undefined
watch(
  () => [filters.status, filters.priority, filters.search],
  () => {
    clearTimeout(timer)
    timer = setTimeout(() => {
      filters.page = 1
      load()
    }, 250)
  },
)

function openNew() {
  editing.value = null
  modalOpen.value = true
}

function openEdit(task: Task) {
  editing.value = task
  modalOpen.value = true
}

async function save(input: TaskInput) {
  if (editing.value) await tasksApi.update(editing.value.id, input)
  else await tasksApi.create(input)
  modalOpen.value = false
  await load()
}

async function confirmDelete() {
  if (!toDelete.value) return
  await tasksApi.remove(toDelete.value.id)
  toDelete.value = null
  await load()
}

function go(page: number) {
  filters.page = page
  load()
}

onMounted(load)
</script>

<template>
  <section>
    <div class="toolbar">
      <div>
        <h1>Tarefas</h1>
        <p class="muted" v-if="result">{{ result.meta.total }} tarefa(s) nesta empresa</p>
      </div>
      <div class="toolbar-actions">
        <button class="btn ghost" @click="tasksApi.exportCsv(filters)">Exportar CSV</button>
        <button class="btn" @click="openNew">+ Nova tarefa</button>
      </div>
    </div>

    <div class="filters">
      <input v-model="filters.search" placeholder="Buscar por título" aria-label="Buscar por título" />
      <select v-model="filters.status" aria-label="Filtrar por status">
        <option value="">Todos os status</option>
        <option v-for="o in STATUS_OPTIONS" :key="o.value" :value="o.value">{{ o.label }}</option>
      </select>
      <select v-model="filters.priority" aria-label="Filtrar por prioridade">
        <option value="">Todas as prioridades</option>
        <option v-for="o in PRIORITY_OPTIONS" :key="o.value" :value="o.value">{{ o.label }}</option>
      </select>
    </div>

    <p v-if="error" class="error">{{ error }}</p>

    <div class="card">
      <table class="tasks" v-if="result && result.data.length">
        <thead>
          <tr><th>Título</th><th>Status</th><th>Prioridade</th><th>Prazo</th><th>Autor</th><th></th></tr>
        </thead>
        <tbody>
          <tr v-for="t in result.data" :key="t.id">
            <td>
              <div class="title">{{ t.title }}</div>
              <div class="muted small" v-if="t.description">{{ t.description }}</div>
            </td>
            <td><BadgePill :kind="t.status" :label="t.status_label" /></td>
            <td><BadgePill :kind="t.priority" :label="t.priority_label" /></td>
            <td :class="{ overdue: isOverdue(t) }">{{ formatDate(t.due_date) }}</td>
            <td class="muted">{{ t.author ?? '—' }}</td>
            <td>
              <div class="row-actions">
                <button class="btn ghost small" @click="openEdit(t)">Editar</button>
                <button class="btn danger small" @click="toDelete = t">Excluir</button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
      <p v-else-if="!loading" class="empty">Nenhuma tarefa encontrada com esses filtros.</p>
      <p v-else class="empty">Carregando…</p>
    </div>

    <nav class="pager" v-if="result && result.meta.last_page > 1">
      <button class="btn ghost small" :disabled="result.meta.current_page === 1" @click="go(result.meta.current_page - 1)">Anterior</button>
      <span class="muted">Página {{ result.meta.current_page }} de {{ result.meta.last_page }}</span>
      <button class="btn ghost small" :disabled="result.meta.current_page === result.meta.last_page" @click="go(result.meta.current_page + 1)">Próxima</button>
    </nav>

    <TaskFormModal :open="modalOpen" :task="editing" :on-save="save" @close="modalOpen = false" />

    <div v-if="toDelete" class="backdrop" @click.self="toDelete = null">
      <div class="modal small">
        <h2>Excluir tarefa?</h2>
        <p>“{{ toDelete.title }}” será removida. Essa ação não pode ser desfeita.</p>
        <div class="actions">
          <button class="btn ghost" @click="toDelete = null">Cancelar</button>
          <button class="btn danger" @click="confirmDelete">Excluir</button>
        </div>
      </div>
    </div>
  </section>
</template>
