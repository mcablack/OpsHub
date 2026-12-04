import type { Task } from '../api/types'

/** '2026-12-10' -> '10/12/2026' sem passar por Date (evita erro de fuso). */
export function formatDate(iso: string | null): string {
  if (!iso) return '—'
  const [y, m, d] = iso.slice(0, 10).split('-')
  return `${d}/${m}/${y}`
}

export function isOverdue(task: Pick<Task, 'due_date' | 'status'>, today = new Date()): boolean {
  if (!task.due_date || task.status === 'done') return false
  const todayIso = new Date(today.getTime() - today.getTimezoneOffset() * 60000).toISOString().slice(0, 10)
  return task.due_date < todayIso
}
