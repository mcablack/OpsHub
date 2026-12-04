import { mount } from '@vue/test-utils'
import { describe, expect, it, vi } from 'vitest'
import TaskFormModal from '../components/TaskFormModal.vue'

describe('TaskFormModal', () => {
  it('envia os dados preenchidos para onSave', async () => {
    const onSave = vi.fn().mockResolvedValue(undefined)
    const wrapper = mount(TaskFormModal, { props: { open: true, task: null, onSave } })

    await wrapper.find('input').setValue('Planejar sprint')
    await wrapper.find('form').trigger('submit')

    expect(onSave).toHaveBeenCalledWith(expect.objectContaining({ title: 'Planejar sprint', status: 'pending', priority: 'medium', due_date: null }))
  })

  it('mostra o erro da API quando salvar falha', async () => {
    const onSave = vi.fn().mockRejectedValue(new Error('x'))
    const wrapper = mount(TaskFormModal, { props: { open: true, task: null, onSave } })

    await wrapper.find('input').setValue('Algo')
    await wrapper.find('form').trigger('submit')
    await new Promise((r) => setTimeout(r))

    expect(wrapper.find('.error').text()).toContain('Algo deu errado')
  })
})
