export type TaskStatus = 'pending' | 'in_progress' | 'done'
export type TaskPriority = 'low' | 'medium' | 'high'

export interface Company {
  id: number
  name: string
}

export interface User {
  id: number
  name: string
  email: string
  company: Company
}

export interface Task {
  id: number
  title: string
  description: string | null
  status: TaskStatus
  status_label: string
  priority: TaskPriority
  priority_label: string
  due_date: string | null
  author?: string | null
  created_at: string
  updated_at: string
}

export type TaskInput = Pick<Task, 'title' | 'description' | 'status' | 'priority' | 'due_date'>

export interface Paginated<T> {
  data: T[]
  meta: { current_page: number; last_page: number; total: number; per_page: number }
}

export interface TaskFilters {
  status?: TaskStatus | ''
  priority?: TaskPriority | ''
  search?: string
  page?: number
}

export const STATUS_OPTIONS: { value: TaskStatus; label: string }[] = [
  { value: 'pending', label: 'Pendente' },
  { value: 'in_progress', label: 'Em andamento' },
  { value: 'done', label: 'Concluída' },
]

export const PRIORITY_OPTIONS: { value: TaskPriority; label: string }[] = [
  { value: 'low', label: 'Baixa' },
  { value: 'medium', label: 'Média' },
  { value: 'high', label: 'Alta' },
]
