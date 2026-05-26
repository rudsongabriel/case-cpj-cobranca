<template>
  <div class="app-shell">
    <aside class="sidebar">
      <div>
        <strong class="brand">CPJ Cobrança</strong>
        <span class="brand-subtitle">Case técnico</span>
      </div>
      <nav>
        <RouterLink to="/clientes">Clientes</RouterLink>
        <RouterLink to="/importar">Importar CSV</RouterLink>
      </nav>
    </aside>

    <main class="content">
      <RouterView />
    </main>
  </div>
</template>
