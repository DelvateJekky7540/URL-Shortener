# 🔗 Delvate Short — URL Shortener Laravel

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat-square&logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=flat-square&logo=php)](https://php.net)
[![License](https://img.shields.io/badge/license-MIT-blue?style=flat-square)](LICENSE)
[![Tests](https://img.shields.io/badge/tests-passing-brightgreen?style=flat-square)](#-pengujian)

**URL shortener** modern dan self-hosted yang dibangun dengan Laravel. Pendekkan tautan panjang, kustomisasi slug, generate QR code, dan pantau klik — semuanya lewat dashboard yang bersih dan responsif.

> Dibuat sebagai proyek portfolio untuk menunjukkan praktik terbaik Laravel: arsitektur bersih, form request, policy, API resource, testing, dan tooling frontend modern.

---

## ✨ Fitur

- 🔗 **Pendekkan URL** — Hasilkan tautan pendek secara instan
- 🎨 **Custom Slug** — Pilih alias sendiri (mis. `/promo-2026`)
- 📱 **Generate QR Code** — Unduh QR code untuk setiap tautan
- 📊 **Analitik Klik** — Lacak total klik, referrer, dan perangkat
- 🔐 **Dashboard Pengguna** — Kelola tautan milikmu dengan autentikasi
- 🌐 **REST API** — Akses programatik dengan token Laravel Sanctum
- ⏳ **Kedaluwarsa & Batas Klik** — Atur tanggal kedaluwarsa dan limit klik
- 🎭 **Role-based Access** — Panel admin untuk kelola user & tautan
- 🌙 **Dark Mode** — Toggle tema bawaan
- ✅ **Fully Tested** — Test suite dengan Pest PHP

---

## 🖼️ Screenshot

| Dashboard | Buat Tautan | Analitik |
| :---: | :---: | :---: |
| ![Dashboard](docs/screenshots/dashboard.png) | ![Buat](docs/screenshots/create.png) | ![Analitik](docs/screenshots/analytics.png) |

> Ganti dengan screenshot asli di folder `docs/screenshots/`.

---

## 🛠️ Tech Stack

| Layer | Teknologi |
| :--- | :--- |
| **Framework** | Laravel 12 |
| **Bahasa** | PHP 8.3+ |
| **Database** | MySQL 8 / PostgreSQL 16 / SQLite |
| **Frontend** | Blade, Tailwind CSS v4, Alpine.js |
| **Autentikasi** | Laravel Breeze + Sanctum (API) |
| **Panel Admin** | Filament v4 |
| **Testing** | Pest PHP |
| **Code Style** | Laravel Pint |
| **Dev Env** | Laravel Sail (Docker) |

---

## 🚀 Kebutuhan Sistem

- PHP **8.3** atau lebih baru
- Composer **2.x**
- Node.js **20+** & npm
- MySQL **8+**, PostgreSQL **16+**, atau SQLite
- (Opsional) Docker untuk Laravel Sail

---

## ⚙️ Instalasi

### 1. Clone repository

```bash
git clone https://github.com/DelvateJekky7540/delvate-short.git
cd delvate-short