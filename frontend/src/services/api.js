import axios from 'axios'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || 'http://localhost:8080/api'
})

export function listCustomers(search = '') {
  return api.get('/customers', { params: { search } })
}

export function getCustomer(id) {
  return api.get(`/customers/${id}`)
}

export function updateCustomer(id, payload) {
  return api.put(`/customers/${id}`, payload)
}

export function deleteCustomer(id) {
  return api.delete(`/customers/${id}`)
}

export function importCsv(file) {
  const form = new FormData()
  form.append('file', file)
  return api.post('/customers/import', form, {
    headers: { 'Content-Type': 'multipart/form-data' }
  })
}
