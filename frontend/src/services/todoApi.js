export const API_URL = import.meta.env.VITE_API_URL ?? 'http://127.0.0.1:8000/api'

export async function fetchTodos() {
  let response

  try {
    response = await fetch(`${API_URL}/todos`, {
      headers: { Accept: 'application/json' },
    })
  } catch {
    throw new Error(`Server Laravel tidak bisa dihubungi di ${API_URL}. Pastikan php artisan serve sudah jalan.`)
  }

  if (!response.ok) {
    throw new Error(`Server Laravel membalas dengan status ${response.status}.`)
  }

  const body = await response.json()

  return body.data ?? []
}
