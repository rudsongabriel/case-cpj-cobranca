<template>
  <section class="page">
    <header class="page-header">
      <div>
        <h1>Clientes</h1>
        <p>Consulte, filtre, edite ou exclua registros importados.</p>
      </div>
      <RouterLink class="primary-button" to="/importar">Importar CSV</RouterLink>
    </header>

    <AlertMessage :message="feedback.message" :type="feedback.type" />

    <div class="toolbar">
      <input v-model="search" type="search" placeholder="Pesquisar por nome, CPF, e-mail, cidade ou status">
      <button @click="loadCustomers">Pesquisar</button>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Nome</th>
            <th>CPF</th>
            <th>Contato</th>
            <th>Cidade/UF</th>
            <th>Dívida</th>
            <th>Vencimento</th>
            <th>Status</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="loading">
            <td colspan="8">Carregando...</td>
          </tr>
          <tr v-else-if="customers.length === 0">
            <td colspan="8">Nenhum cliente encontrado.</td>
          </tr>
          <tr v-for="customer in customers" :key="customer.id">
            <td>
              <strong>{{ customer.name }}</strong>
              <small>Nasc. {{ formatDate(customer.birth_date) }}</small>
            </td>
            <td>{{ formatCpf(customer.cpf) }}</td>
            <td>
              {{ customer.email || '-' }}
              <small>{{ customer.phone || '' }}</small>
            </td>
            <td>{{ customer.city || '-' }}<span v-if="customer.state">/{{ customer.state }}</span></td>
            <td>{{ formatMoney(customer.debt_amount) }}</td>
            <td>{{ formatDate(customer.due_date) }}</td>
            <td><span class="status">{{ customer.status }}</span></td>
            <td class="actions">
              <RouterLink :to="`/clientes/${customer.id}/editar`">Editar</RouterLink>
              <button class="danger-link" @click="remove(customer)">Excluir</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue'
import AlertMessage from '../components/AlertMessage.vue'
import { deleteCustomer, listCustomers } from '../services/api'
import { formatCpf, formatDate, formatMoney } from '../services/formatters'

const customers = ref([])
const loading = ref(false)
const search = ref('')
const feedback = reactive({ message: '', type: 'success' })

async function loadCustomers() {
  loading.value = true
  try {
    const response = await listCustomers(search.value)
    customers.value = response.data.data
  } catch (error) {
    feedback.type = 'error'
    feedback.message = 'Não foi possível carregar os clientes.'
  } finally {
    loading.value = false
  }
}

async function remove(customer) {
  if (!confirm(`Excluir ${customer.name}?`)) return

  try {
    await deleteCustomer(customer.id)
    feedback.type = 'success'
    feedback.message = 'Registro excluído com sucesso.'
    await loadCustomers()
  } catch (error) {
    feedback.type = 'error'
    feedback.message = 'Não foi possível excluir o registro.'
  }
}

onMounted(loadCustomers)
</script>
