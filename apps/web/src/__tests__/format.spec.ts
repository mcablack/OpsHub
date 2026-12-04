import { describe, expect, it } from 'vitest'
import { formatDate, isOverdue } from '../utils/format'

describe('formatDate', () => {
  it('converte ISO para dd/mm/aaaa sem erro de fuso', () => {
    expect(formatDate('2026-12-01')).toBe('01/12/2026')
  })
  it('mostra traço quando não há data', () => {
    expect(formatDate(null)).toBe('—')
  })
})

describe('isOverdue', () => {
  const today = new Date('2026-12-04T12:00:00')
  it('marca atrasada quando o prazo passou e não está concluída', () => {
    expect(isOverdue({ due_date: '2026-12-03', status: 'pending' }, today)).toBe(true)
  })
  it('nunca marca concluída como atrasada', () => {
    expect(isOverdue({ due_date: '2026-12-01', status: 'done' }, today)).toBe(false)
  })
  it('não marca prazo de hoje', () => {
    expect(isOverdue({ due_date: '2026-12-04', status: 'pending' }, today)).toBe(false)
  })
})
