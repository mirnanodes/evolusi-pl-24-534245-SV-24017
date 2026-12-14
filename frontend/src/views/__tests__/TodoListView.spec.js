import { describe, it, expect, vi, beforeEach } from 'vitest'
import { flushPromises, mount } from '@vue/test-utils'
import TodoListView from '../TodoListView.vue'
import { fetchTodos } from '../../services/todoApi'

vi.mock('../../services/todoApi', () => ({
  fetchTodos: vi.fn(),
}))

describe('TodoListView', () => {
  beforeEach(() => {
    vi.mocked(fetchTodos).mockReset()
  })

  it('menampilkan catatan yang diterima dari API', async () => {
    vi.mocked(fetchTodos).mockResolvedValue([
      { id: 1, title: 'Belajar CI/CD', is_done: false },
    ])

    const wrapper = mount(TodoListView)
    await flushPromises()

    expect(wrapper.text()).toContain('Belajar CI/CD')
  })

  it('menampilkan pesan jelas saat Laravel tidak bisa dihubungi', async () => {
    vi.mocked(fetchTodos).mockRejectedValue(new Error('Server Laravel tidak bisa dihubungi'))

    const wrapper = mount(TodoListView)
    await flushPromises()

    expect(wrapper.find('[role="alert"]').text()).toContain('tidak bisa dihubungi')
  })
})
