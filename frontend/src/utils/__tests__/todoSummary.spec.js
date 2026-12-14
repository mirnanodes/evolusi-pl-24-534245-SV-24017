import { describe, it, expect } from 'vitest'
import { summarizeTodos, filterTodos } from '../todoSummary'

const todos = [
  { id: 1, title: 'Tulis workflow', is_done: true },
  { id: 2, title: 'Buat halaman Vue', is_done: false },
  { id: 3, title: 'Susun laporan', is_done: false },
]

describe('summarizeTodos', () => {
  it('menghitung total, selesai, dan belum selesai', () => {
    expect(summarizeTodos(todos)).toEqual({
      total: 3,
      done: 1,
      pending: 2,
      percentDone: 33,
    })
  })

  it('mengembalikan nol saat daftar kosong', () => {
    expect(summarizeTodos([])).toEqual({ total: 0, done: 0, pending: 0, percentDone: 0 })
  })
})

describe('filterTodos', () => {
  it('hanya menyisakan catatan yang sudah selesai', () => {
    expect(filterTodos(todos, 'done').map((todo) => todo.id)).toEqual([1])
  })

  it('hanya menyisakan catatan yang belum selesai', () => {
    expect(filterTodos(todos, 'pending').map((todo) => todo.id)).toEqual([2, 3])
  })

  it('mengembalikan semua catatan untuk filter all', () => {
    expect(filterTodos(todos, 'all')).toHaveLength(3)
  })
})
