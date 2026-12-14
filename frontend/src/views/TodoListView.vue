<script setup>
import { computed, onMounted, ref } from 'vue'
import {
  CalendarDays,
  Circle,
  CircleCheck,
  CircleDashed,
  Inbox,
  ListChecks,
  RefreshCw,
  ServerCrash,
} from '@lucide/vue'
import { fetchTodos } from '../services/todoApi'
import { FILTERS, filterTodos, summarizeTodos } from '../utils/todoSummary'

const todos = ref([])
const loading = ref(true)
const errorMessage = ref('')
const activeFilter = ref('all')

const summary = computed(() => summarizeTodos(todos.value))
const visibleTodos = computed(() => filterTodos(todos.value, activeFilter.value))
const filterCounts = computed(() => ({
  all: summary.value.total,
  pending: summary.value.pending,
  done: summary.value.done,
}))

const dateFormatter = new Intl.DateTimeFormat('id-ID', { dateStyle: 'medium' })

function formatDate(value) {
  if (!value) return ''
  const date = new Date(value)
  return Number.isNaN(date.getTime()) ? '' : dateFormatter.format(date)
}

async function loadTodos() {
  loading.value = true
  errorMessage.value = ''

  try {
    todos.value = await fetchTodos()
  } catch (error) {
    errorMessage.value = error.message
  } finally {
    loading.value = false
  }
}

onMounted(loadTodos)
</script>

<template>
  <section>
    <div class="page-head">
      <div>
        <h1>Daftar Catatan</h1>
        <p>Data diambil langsung dari endpoint JSON Laravel.</p>
      </div>
      <button type="button" class="btn" :disabled="loading" @click="loadTodos">
        <RefreshCw :size="16" :class="{ spin: loading }" />
        Muat ulang
      </button>
    </div>

    <div v-if="loading" class="card list" aria-busy="true" aria-label="Memuat catatan">
      <div v-for="n in 4" :key="n" class="row row--skeleton">
        <span class="sk sk--dot" />
        <span class="sk sk--line" :style="{ width: `${40 + n * 10}%` }" />
      </div>
    </div>

    <div v-else-if="errorMessage" class="card state state--error" role="alert">
      <span class="state__icon"><ServerCrash :size="22" /></span>
      <div class="state__body">
        <h2>Tidak bisa memuat catatan</h2>
        <p>{{ errorMessage }}</p>
        <button type="button" class="btn btn--primary" @click="loadTodos">
          <RefreshCw :size="16" /> Coba lagi
        </button>
      </div>
    </div>

    <template v-else>
      <div class="stats">
        <div class="card stat">
          <span class="stat__icon stat__icon--neutral"><ListChecks :size="18" /></span>
          <div>
            <span class="stat__value">{{ summary.total }}</span>
            <span class="stat__label">Total catatan</span>
          </div>
        </div>
        <div class="card stat">
          <span class="stat__icon stat__icon--warning"><CircleDashed :size="18" /></span>
          <div>
            <span class="stat__value">{{ summary.pending }}</span>
            <span class="stat__label">Belum selesai</span>
          </div>
        </div>
        <div class="card stat">
          <span class="stat__icon stat__icon--primary"><CircleCheck :size="18" /></span>
          <div class="stat__grow">
            <span class="stat__value">{{ summary.percentDone }}%</span>
            <span class="stat__label">Selesai</span>
            <div class="progress" role="progressbar" :aria-valuenow="summary.percentDone" aria-valuemin="0" aria-valuemax="100">
              <span :style="{ width: `${summary.percentDone}%` }" />
            </div>
          </div>
        </div>
      </div>

      <div class="card list">
        <div class="list__toolbar">
          <div class="segmented" role="tablist" aria-label="Filter catatan">
            <button
              v-for="(label, key) in FILTERS"
              :key="key"
              type="button"
              role="tab"
              :aria-selected="activeFilter === key"
              :class="{ 'is-active': activeFilter === key }"
              @click="activeFilter = key"
            >
              {{ label }}
              <span class="segmented__count">{{ filterCounts[key] }}</span>
            </button>
          </div>
        </div>

        <div v-if="visibleTodos.length === 0" class="empty">
          <Inbox :size="28" />
          <p>Belum ada catatan di kategori ini.</p>
        </div>

        <ul v-else class="rows">
          <li v-for="todo in visibleTodos" :key="todo.id" class="row">
            <CircleCheck v-if="todo.is_done" :size="20" class="row__status row__status--done" />
            <Circle v-else :size="20" class="row__status" />
            <span class="row__title" :class="{ 'row__title--done': todo.is_done }">{{ todo.title }}</span>
            <span v-if="formatDate(todo.created_at)" class="row__date">
              <CalendarDays :size="14" /> {{ formatDate(todo.created_at) }}
            </span>
            <span class="badge" :class="todo.is_done ? 'badge--done' : 'badge--pending'">
              {{ todo.is_done ? 'Selesai' : 'Belum' }}
            </span>
          </li>
        </ul>
      </div>
    </template>
  </section>
</template>

<style scoped>
.stats {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 12px;
  margin-bottom: 16px;
}

.stat {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  padding: 16px;
}

.stat__icon {
  display: grid;
  place-items: center;
  flex: none;
  width: 36px;
  height: 36px;
  border-radius: 9px;
}

.stat__icon--neutral {
  background: var(--color-subtle);
  color: var(--color-text);
}

.stat__icon--warning {
  background: var(--color-warning-soft);
  color: var(--color-warning);
}

.stat__icon--primary {
  background: var(--color-primary-soft);
  color: var(--color-primary);
}

.stat__grow {
  flex: 1;
}

.stat__value {
  display: block;
  font-size: 1.5rem;
  font-weight: 700;
  line-height: 1.2;
  font-variant-numeric: tabular-nums;
}

.stat__label {
  color: var(--color-muted);
  font-size: 0.85rem;
}

.progress {
  height: 6px;
  margin-top: 8px;
  border-radius: 999px;
  background: var(--color-subtle);
  overflow: hidden;
}

.progress span {
  display: block;
  height: 100%;
  background: var(--color-primary);
  border-radius: inherit;
  transition: width 0.4s ease;
}

.list {
  overflow: hidden;
}

.list__toolbar {
  padding: 12px 16px;
  border-bottom: 1px solid var(--color-border);
}

.segmented {
  display: inline-flex;
  gap: 2px;
  padding: 3px;
  border-radius: var(--radius-sm);
  background: var(--color-subtle);
}

.segmented button {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 5px 12px;
  border: 0;
  border-radius: 6px;
  background: transparent;
  color: var(--color-muted);
  font-size: 0.875rem;
  font-weight: 500;
}

.segmented button.is-active {
  background: var(--color-surface);
  color: var(--color-text);
  box-shadow: var(--shadow);
}

.segmented__count {
  min-width: 20px;
  padding: 0 6px;
  border-radius: 999px;
  background: var(--color-border);
  font-size: 0.75rem;
  font-variant-numeric: tabular-nums;
}

.rows {
  list-style: none;
  margin: 0;
  padding: 0;
}

.row {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 14px 16px;
  border-bottom: 1px solid var(--color-border);
}

.row:last-child {
  border-bottom: 0;
}

.row:hover {
  background: #fafbfc;
}

.row__status {
  flex: none;
  color: var(--color-faint);
}

.row__status--done {
  color: var(--color-primary);
}

.row__title {
  flex: 1;
  font-weight: 500;
}

.row__title--done {
  color: var(--color-muted);
  text-decoration: line-through;
}

.row__date {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  color: var(--color-faint);
  font-size: 0.8rem;
  white-space: nowrap;
}

.badge {
  padding: 2px 10px;
  border-radius: 999px;
  font-size: 0.75rem;
  font-weight: 600;
}

.badge--done {
  background: var(--color-primary-soft);
  color: var(--color-primary);
}

.badge--pending {
  background: var(--color-warning-soft);
  color: var(--color-warning);
}

.empty {
  display: grid;
  justify-items: center;
  gap: 8px;
  padding: 40px 16px;
  color: var(--color-faint);
}

.empty p {
  margin: 0;
  color: var(--color-muted);
}

.state {
  display: flex;
  gap: 16px;
  padding: 20px;
}

.state--error {
  border-color: #f5c2bd;
}

.state__icon {
  display: grid;
  place-items: center;
  flex: none;
  width: 44px;
  height: 44px;
  border-radius: 10px;
  background: var(--color-danger-soft);
  color: var(--color-danger);
}

.state__body h2 {
  margin: 0 0 4px;
  font-size: 1rem;
}

.state__body p {
  margin: 0 0 14px;
  color: var(--color-muted);
}

.row--skeleton {
  border-bottom: 1px solid var(--color-border);
}

.sk {
  display: block;
  border-radius: 999px;
  background: linear-gradient(90deg, var(--color-subtle) 25%, #e9ecf0 50%, var(--color-subtle) 75%);
  background-size: 200% 100%;
  animation: shimmer 1.2s infinite;
}

.sk--dot {
  width: 20px;
  height: 20px;
}

.sk--line {
  height: 12px;
}

.spin {
  animation: spin 0.8s linear infinite;
}

@keyframes shimmer {
  to {
    background-position: -200% 0;
  }
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

@media (width <= 640px) {
  .stats {
    grid-template-columns: 1fr;
  }

  .row__date {
    display: none;
  }
}
</style>
