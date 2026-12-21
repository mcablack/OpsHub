import { http } from './http'
import type { Paginated, Task, TaskFilters, TaskInput } from './types'

function clean(filters: TaskFilters) {
  return Object.fromEntries(Object.entries(filters).filter(([, v]) => v !== '' && v !== undefined))
}

export const tasksApi = {
  list: (filters: TaskFilters) => http.get<Paginated<Task>>('/tasks', { params: clean(filters) }).then((r) => r.data),
  create: (input: TaskInput) => http.post<{ data: Task }>('/tasks', input).then((r) => r.data.data),
  update: (id: number, input: TaskInput) => http.put<{ data: Task }>(`/tasks/${id}`, input).then((r) => r.data.data),
  remove: (id: number) => http.delete(`/tasks/${id}`),
  async exportCsv(filters: TaskFilters) {
    const { page: _page, ...rest } = filters
    const response = await http.get('/tasks/export', { params: clean(rest), responseType: 'blob' })
    const url = URL.createObjectURL(response.data as Blob)
    const link = document.createElement('a')
    link.href = url
    link.download = `tarefas_${new Date().toISOString().slice(0, 10)}.csv`
    link.click()
    URL.revokeObjectURL(url)
  },
}
