<template>
  <section class="page">
    <header class="page-header">
      <div>
        <h1>Importar CSV</h1>
        <p>Envie um arquivo separado por ponto e vírgula.</p>
      </div>
    </header>

    <AlertMessage :message="feedback.message" :type="feedback.type" />

    <form class="panel import-panel" @submit.prevent="submit">
      <label class="file-drop">
        <input type="file" accept=".csv,text/csv" @change="onFileChange">
        <span>{{ file ? file.name : 'Selecionar arquivo CSV' }}</span>
      </label>

      <button class="primary-button" type="submit" :disabled="loading || !file">
        {{ loading ? 'Importando...' : 'Importar arquivo' }}
      </button>
    </form>

    <div v-if="failed.length" class="panel">
      <h2>Linhas com erro</h2>
      <ul class="error-list">
        <li v-for="item in failed" :key="item.line">
          Linha {{ item.line }}: {{ Object.values(item.errors).join(' ') }}
        </li>
      </ul>
    </div>
  </section>
</template>

<script setup>
import { reactive, ref } from 'vue'
import AlertMessage from '../components/AlertMessage.vue'
import { importCsv } from '../services/api'

const file = ref(null)
const loading = ref(false)
const failed = ref([])
const feedback = reactive({ message: '', type: 'success' })

function onFileChange(event) {
  file.value = event.target.files[0] || null
}

async function submit() {
  if (!file.value) return
  loading.value = true
  feedback.message = ''
  failed.value = []

  try {
    const response = await importCsv(file.value)
    feedback.type = response.data.success ? 'success' : 'warning'
    feedback.message = response.data.message
    failed.value = response.data.failed || []
  } catch (error) {
    feedback.type = 'error'
    feedback.message = error.response?.data?.message || 'Não foi possível importar o arquivo.'
    failed.value = error.response?.data?.failed || []
  } finally {
    loading.value = false
  }
}
</script>
