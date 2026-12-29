# Todo App: Latihan CI/CD

[![CI/CD Laravel](https://github.com/mirnanodes/evolusi-pl-24-534245-SV-24017/actions/workflows/ci.yml/badge.svg)](https://github.com/mirnanodes/evolusi-pl-24-534245-SV-24017/actions/workflows/ci.yml)
[![CI/CD Vue](https://github.com/mirnanodes/evolusi-pl-24-534245-SV-24017/actions/workflows/frontend.yml/badge.svg)](https://github.com/mirnanodes/evolusi-pl-24-534245-SV-24017/actions/workflows/frontend.yml)

Aplikasi todo sederhana untuk latihan pipeline CI/CD pada proyek Laravel dan Vue.

**Stack:** Laravel 13, Vue 3, SQLite, Docker, GitHub Actions

## Fitur

- Tambah, tandai selesai, dan hapus todo lewat halaman Laravel
- Daftar todo di frontend Vue lewat `GET /api/todos`

## Pipeline

| Workflow | Isi |
|---|---|
| CI/CD Laravel | Build, cek gaya kode dengan Pint, dan test |
| CI/CD Vue | Lint, unit test Vitest, dan build |
| Docker Image | Build image dan push ke GHCR dari `main` |

Langkah deploy ke staging dan production masih simulasi, belum ke server sungguhan.

## Menjalankan

Backend, di folder utama:

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

Frontend, di terminal lain:

```bash
cd frontend
npm install
cp .env.example .env
npm run dev
```

## Pengujian

```bash
php artisan test
cd frontend && npm run test:unit -- --run
```

---

Dibuat untuk latihan mata kuliah Konstruksi dan Evolusi Perangkat Lunak, Semester 5.
