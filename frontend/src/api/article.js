const BASE = '/api/articles'

export async function getArticles() {
  const res = await fetch(BASE)
  return res.json()
}

export async function getArticle(id) {
  const res = await fetch(`${BASE}/${id}`)
  return res.json()
}

export async function createArticle(data) {
  const res = await fetch(BASE, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data),
  })
  return res.json()
}

export async function updateArticle(id, data) {
  const res = await fetch(`${BASE}/${id}`, {
    method: 'PUT',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data),
  })
  return res.json()
}

export async function deleteArticle(id) {
  await fetch(`${BASE}/${id}`, { method: 'DELETE' })
}
