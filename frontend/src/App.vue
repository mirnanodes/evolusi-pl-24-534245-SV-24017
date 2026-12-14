<script setup>
import { RouterLink, RouterView } from 'vue-router'
import { Info, ListTodo, NotebookPen } from '@lucide/vue'
</script>

<template>
  <header class="topbar">
    <div class="topbar__inner">
      <RouterLink to="/" class="brand">
        <span class="brand__mark"><NotebookPen :size="18" /></span>
        <span class="brand__text">
          <strong>Catatan KEPL</strong>
          <small>Evolusi Perangkat Lunak</small>
        </span>
      </RouterLink>

      <nav class="nav" aria-label="Navigasi utama">
        <RouterLink to="/"><ListTodo :size="16" /> Daftar Catatan</RouterLink>
        <RouterLink to="/tentang"><Info :size="16" /> Tentang</RouterLink>
      </nav>
    </div>
  </header>

  <main class="container">
    <RouterView />
  </main>

  <footer class="container footer">
    Vue 3 &middot; Laravel &middot; GitHub Actions
  </footer>
</template>

<style scoped>
.topbar {
  position: sticky;
  top: 0;
  z-index: 10;
  background: rgb(255 255 255 / 85%);
  backdrop-filter: blur(8px);
  border-bottom: 1px solid var(--color-border);
}

.topbar__inner {
  max-width: 920px;
  margin: 0 auto;
  padding: 12px 20px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  flex-wrap: wrap;
}

.brand {
  display: flex;
  align-items: center;
  gap: 10px;
  text-decoration: none;
  color: inherit;
}

.brand__mark {
  display: grid;
  place-items: center;
  width: 34px;
  height: 34px;
  border-radius: 9px;
  background: var(--color-primary);
  color: #fff;
}

.brand__text {
  display: flex;
  flex-direction: column;
  line-height: 1.2;
}

.brand__text small {
  color: var(--color-muted);
  font-size: 0.75rem;
}

.nav {
  display: flex;
  gap: 4px;
}

.nav a {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 7px 12px;
  border-radius: var(--radius-sm);
  text-decoration: none;
  color: var(--color-muted);
  font-weight: 500;
  font-size: 0.9rem;
}

.nav a:hover {
  color: var(--color-text);
  background: var(--color-subtle);
}

.nav a.router-link-exact-active {
  color: var(--color-primary);
  background: var(--color-primary-soft);
}

.container {
  max-width: 920px;
  margin: 0 auto;
  padding: 32px 20px;
}

.footer {
  padding-top: 0;
  color: var(--color-faint);
  font-size: 0.8rem;
}
</style>
