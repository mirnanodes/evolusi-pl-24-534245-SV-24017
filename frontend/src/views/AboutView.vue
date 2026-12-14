<script setup>
import { FlaskConical, GitBranch, Layers, Link2, Package, Rocket, ScanSearch } from '@lucide/vue'
import { API_URL } from '../services/todoApi'

const stack = ['Vue 3', 'Vue Router', 'Vite', 'Vitest', 'Laravel']

const pipeline = [
  { name: 'lint', desc: 'oxlint dan ESLint memeriksa gaya kode', icon: ScanSearch },
  { name: 'test', desc: 'Unit test Vitest dijalankan', icon: FlaskConical },
  { name: 'build', desc: 'Vite membangun folder dist/', icon: Package },
  { name: 'deploy', desc: 'Memakai dist/ hasil build, tanpa build ulang', icon: Rocket },
]
</script>

<template>
  <section>
    <div class="page-head">
      <div>
        <h1>Tentang aplikasi</h1>
        <p>Frontend Vue 3 untuk aplikasi catatan Laravel di repository evolusi-pl-24-534245-SV-24017.</p>
      </div>
    </div>

    <div class="grid">
      <div class="card panel">
        <h2>Konfigurasi</h2>
        <dl class="meta">
          <div class="meta__row">
            <dt><Link2 :size="16" /> Alamat API</dt>
            <dd><code class="api">{{ API_URL }}</code></dd>
          </div>
          <div class="meta__row">
            <dt><GitBranch :size="16" /> Sumber alamat</dt>
            <dd>Variabel lingkungan <code>VITE_API_URL</code></dd>
          </div>
          <div class="meta__row">
            <dt><Layers :size="16" /> Teknologi</dt>
            <dd class="chips">
              <span v-for="item in stack" :key="item" class="chip">{{ item }}</span>
            </dd>
          </div>
        </dl>
      </div>

      <div class="card panel">
        <h2>Alur CI/CD</h2>
        <ol class="steps">
          <li v-for="(step, index) in pipeline" :key="step.name" class="step">
            <span class="step__icon"><component :is="step.icon" :size="16" /></span>
            <div>
              <strong>{{ index + 1 }}. {{ step.name }}</strong>
              <p>{{ step.desc }}</p>
            </div>
          </li>
        </ol>
      </div>
    </div>
  </section>
</template>

<style scoped>
.grid {
  display: grid;
  grid-template-columns: 1.2fr 1fr;
  gap: 16px;
  align-items: start;
}

.panel {
  padding: 20px;
}

.panel h2 {
  margin: 0 0 16px;
  font-size: 0.8rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  color: var(--color-muted);
}

.meta {
  margin: 0;
  display: grid;
  gap: 16px;
}

.meta__row {
  display: grid;
  gap: 6px;
}

dt {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-weight: 600;
  font-size: 0.9rem;
}

dd {
  margin: 0;
  color: var(--color-muted);
}

.api {
  display: block;
  padding: 10px 12px;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-sm);
  background: var(--color-subtle);
  color: var(--color-text);
  word-break: break-all;
}

.chips {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
}

.chip {
  padding: 3px 10px;
  border: 1px solid var(--color-border);
  border-radius: 999px;
  font-size: 0.8rem;
  color: var(--color-text);
}

.steps {
  list-style: none;
  margin: 0;
  padding: 0;
  display: grid;
  gap: 4px;
}

.step {
  position: relative;
  display: flex;
  gap: 12px;
  padding-bottom: 12px;
}

.step:not(:last-child)::before {
  content: '';
  position: absolute;
  left: 15px;
  top: 32px;
  bottom: 0;
  width: 2px;
  background: var(--color-border);
}

.step__icon {
  display: grid;
  place-items: center;
  flex: none;
  width: 32px;
  height: 32px;
  border-radius: 999px;
  background: var(--color-primary-soft);
  color: var(--color-primary);
}

.step strong {
  font-family: var(--font-mono);
  font-size: 0.9rem;
}

.step p {
  margin: 2px 0 0;
  color: var(--color-muted);
  font-size: 0.875rem;
}

@media (width <= 720px) {
  .grid {
    grid-template-columns: 1fr;
  }
}
</style>
