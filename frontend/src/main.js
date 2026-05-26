import { createApp } from 'vue'
import { createRouter, createWebHistory } from 'vue-router'
import App from './App.vue'
import ImportPage from './pages/ImportPage.vue'
import CustomerListPage from './pages/CustomerListPage.vue'
import CustomerEditPage from './pages/CustomerEditPage.vue'
import './style.css'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/', redirect: '/clientes' },
    { path: '/importar', component: ImportPage },
    { path: '/clientes', component: CustomerListPage },
    { path: '/clientes/:id/editar', component: CustomerEditPage }
  ]
})

createApp(App).use(router).mount('#app')
