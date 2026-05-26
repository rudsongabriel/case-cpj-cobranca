<template>
  <section class="page">
    <header class="page-header">
      <div>
        <h1>Editar cliente</h1>
        <p>Atualize os dados salvos no banco.</p>
      </div>
      <RouterLink class="secondary-button" to="/clientes">Voltar</RouterLink>
    </header>

    <AlertMessage :message="feedback.message" :type="feedback.type" />

    <form class="panel form-grid" @submit.prevent="submit">
      <label>
        Nome
        <input v-model="form.name" required>
      </label>
      <label>
        CPF
        <input v-model="form.cpf" required>
      </label>
      <label>
        E-mail
        <input v-model="form.email" type="email">
      </label>
      <label>
        Telefone
        <input v-model="form.phone">
      </label>
      <label class="full">
        Endereço
        <input v-model="form.address">
      </label>
      <label>
        Cidade
        <input v-model="form.city">
      </label>
      <label>
        UF
        <input v-model="form.state" maxlength="2">
      </label>
      <label>
        Data de nascimento
        <input v-model="form.birth_date" type="date">
      </label>
      <label>
        Valor da dívida
        <input v-model="form.debt_amount" type="number" step="0.01" min="0">
      </label>
      <label>
        Vencimento
        <input v-model="form.due_date" type="date">
      </label>
      <label>
        Status
        <select v-model="form.status">
          <option value="pendente">Pendente</option>
          <option value="negociando">Negociando</option>
          <option value="pago">Pago</option>
          <option value="cancelado">Cancelado</option>
        </select>
      </label>
      <div class="form-actions full">
        <button class="primary-button" :disabled="loading">{{ loading ? 'Salvando...' : 'Salvar alterações' }}</button>
      </div>
    </form>
  </section>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import AlertMessage from '../components/AlertMessage.vue'
import { getCustomer, updateCustomer } from '../services/api'

const route = useRoute()
const router = useRouter()
const loading = ref(false)
const feedback = reactive({ message: '', type: 'success' })
const form = reactive({
  name: '',
  cpf: '',
  email: '',
  phone: '',
  address: '',
  city: '',
  state: '',
  birth_date: '',
  debt_amount: 0,
  due_date: '',
  status: 'pendente'
})

async function loadCustomer() {
  loading.value = true
  try {
    const response = await getCustomer(route.params.id)
    Object.assign(form, response.data.data)
  } catch (error) {
    feedback.type = 'error'
    feedback.message = 'Cliente não encontrado.'
  } finally {
    loading.value = false
  }
}

async function submit() {
  loading.value = true
  feedback.message = ''

  try {
    await updateCustomer(route.params.id, form)
    feedback.type = 'success'
    feedback.message = 'Cliente atualizado com sucesso.'
    setTimeout(() => router.push('/clientes'), 700)
  } catch (error) {
    feedback.type = 'error'
    const errors = error.response?.data?.errors
    feedback.message = errors ? Object.values(errors).join(' ') : 'Não foi possível salvar.'
  } finally {
    loading.value = false
  }
}

onMounted(loadCustomer)
</script>
