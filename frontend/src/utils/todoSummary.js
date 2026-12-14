export const FILTERS = {
  all: 'Semua',
  pending: 'Belum selesai',
  done: 'Selesai',
}

export function summarizeTodos(todos) {
  const total = todos.length
  const done = todos.filter((todo) => todo.is_done).length

  return {
    total,
    done,
    pending: total - done,
    percentDone: total === 0 ? 0 : Math.round((done / total) * 100),
  }
}

export function filterTodos(todos, filter) {
  if (filter === 'done') {
    return todos.filter((todo) => todo.is_done)
  }

  if (filter === 'pending') {
    return todos.filter((todo) => !todo.is_done)
  }

  return todos
}
