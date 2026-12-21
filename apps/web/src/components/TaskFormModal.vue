<script setup lang="ts">
import { reactive, ref, watch } from 'vue'
import { errorMessage } from '../api/http'
import { PRIORITY_OPTIONS, STATUS_OPTIONS, type Task, type TaskInput } from '../api/types'

const props = defineProps<{ open: boolean; task: Task | null; onSave: (input: TaskInput) => Promise<void> }>()
const emit = defineEmits<{ close: [] }>()

const empty = (): TaskInput => ({ title: '', description: '', status: 'pending', priority: 'medium', due_date: null })
const form = reactive<TaskInput>(empty())
const error = ref('')
const saving = ref(false)

watch(
  () => [props.open, props.task] as const,
  ([open, task]) => {
    if (!open) return
    error.value = ''
    Object.assign(form, task ? { ...task, description: task.description ?? '' } : empty())
  },
  { immediate: true },
)

async function submit() {
  saving.value = true
  error.value = ''
  try {
    await props.onSave({ ...form, due_date: form.due_date || null })
  } catch (e) {
    error.value = errorMessage(e)
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <div v-if="open" class="backdrop" @click.self="emit('close')">
    <form class="modal" @submit.prevent="submit">
      <h2>{{ task ? 'Editar tarefa' : 'Nova tarefa' }}</h2>
      <label>Título <input v-model="form.title" required maxlength="255" autofocus /></label>
      <label>Descrição <textarea v-model="form.description" rows="3" /></label>
      <div class="row">
        <label>Status
          <select v-model="form.status">
            <option v-for="o in STATUS_OPTIONS" :key="o.value" :value="o.value">{{ o.label }}</option>
          </select>
        </label>
        <label>Prioridade
          <select v-model="form.priority">
            <option v-for="o in PRIORITY_OPTIONS" :key="o.value" :value="o.value">{{ o.label }}</option>
          </select>
        </label>
        <label>Prazo <input v-model="form.due_date" type="date" /></label>
      </div>
      <p v-if="error" class="error">{{ error }}</p>
      <div class="actions">
        <button type="button" class="btn ghost" @click="emit('close')">Cancelar</button>
        <button type="submit" class="btn" :disabled="saving">Salvar</button>
      </div>
    </form>
  </div>
</template>
