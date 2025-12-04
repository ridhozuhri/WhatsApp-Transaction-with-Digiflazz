# CodeIgniter 4 Application Starter

## What is CodeIgniter?

CodeIgniter is a PHP full-stack web framework that is light, fast, flexible and secure.
More information can be found at the [official site](https://codeigniter.com).

This repository holds a composer-installable app starter.
It has been built from the
[development repository](https://github.com/codeigniter4/CodeIgniter4).

More information about the plans for version 4 can be found in [CodeIgniter 4](https://forum.codeigniter.com/forumdisplay.php?fid=28) on the forums.

You can read the [user guide](https://codeigniter.com/user_guide/)
corresponding to the latest version of the framework.

## Installation & updates

`composer create-project codeigniter4/appstarter` then `composer update` whenever
there is a new release of the framework.

When updating, check the release notes to see if there are any changes you might need to apply
to your `app` folder. The affected files can be copied or merged from
`vendor/codeigniter4/framework/app`.

## Setup

Copy `env` to `.env` dan sesuaikan untuk aplikasi ini, khususnya:

- `app.baseURL`
- konfigurasi database
- konfigurasi Digiflazz dan WhatsApp (jika digunakan)

Contoh minimal `.env` untuk Laragon/localhost:

```ini
CI_ENVIRONMENT = development

database.default.hostname = localhost
database.default.database = project_wa_center
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port     = 3306

; Digiflazz (opsional, untuk sinkron produk nyata)
; digiflazz.username = your_username
; digiflazz.apiKey   = your_api_key

; WhatsApp (Cloud API mode - opsional)
; wa.mode = stub        ; stub | cloud
; wa.cloud.access_token = your_cloud_api_token
; wa.cloud.phone_id     = your_cloud_phone_number_id
; wa.cloud.api_version  = v20.0
```

Lalu jalankan:

```bash
php spark db:create project_wa_center   # jika DB belum ada
php spark migrate                      # membentuk semua tabel
```

> Admin user belum dibuat otomatis – silakan insert manual ke tabel `users`
> (email unik, `password_hash` hasil `password_hash('passwordAnda', PASSWORD_DEFAULT)`, `role` misalnya `super_admin`, `status = active`). Situs ini menggunakan login admin berbasis tabel `users`.

---

## Project: WhatsApp Digital Transaction Center

Project ini membangun sistem lengkap **WhatsApp Digital Transaction Center dengan Open API**, sesuai spesifikasi dokumen:

- Admin dashboard modern (multi modul)
- Open REST API v1 dengan JWT dan API key
- Integrasi Digiflazz (product catalog & transaksi)
- Layer WhatsApp (multi akun, Cloud API stub sudah siap)
- Webhook endpoints & request logging

### Modul utama

- **Admin Console (Web)**
  - `/admin` – dashboard overview (metrik API users, transaksi hari ini, pending deposit, WA messages).
  - `/admin/login` – login admin (tabel `users`).
  - Modul:
    - API Users & Keys: `/admin/api-users`, `/admin/api-users/{id}`
    - Deposits: `/admin/deposits`
    - Transactions: `/admin/transactions`, `/admin/transactions/{id}`
    - Product Catalog (Digiflazz): `/admin/products`, `/admin/products/{id}/edit`
    - WhatsApp Channels: `/admin/whatsapp`, `/admin/whatsapp/create`, `/admin/whatsapp/{id}`
    - Webhook Monitor: `/admin/webhooks`, `/admin/webhooks/{id}`

- **Open API v1 (REST)**
  - Base URL: `/api/v1`
  - Kategori endpoint:
    - **Auth & API key**
      - `POST /auth/register` – daftar API user (membuat `api_users` + key default).
      - `POST /auth/login` – login dengan `api_key` + `api_secret`, menghasilkan JWT (access + refresh).
      - `POST /auth/refresh` – refresh token.
      - `GET /auth/profile` – skeleton profil (siap diisi).
    - **Products & pricing**
      - `GET /products` – list produk.
      - `GET /products/categories` – list kategori.
      - `GET /products/search` – search by `q` dan `category`.
      - `GET /products/prices` – harga final per API user (base price + markup + override per user).
      - `GET /products/{sku}` – detail produk.
    - **Transactions**
      - `POST /transactions/purchase`
      - `GET /transactions`
      - `GET /transactions/{id}`
      - `POST /transactions/{id}/cancel`
      - `POST /transactions/{id}/retry`
      - `GET /transactions/status/{ref_id}`
    - **Balance & Deposit**
      - `GET /balance`, `GET /balance/history`
      - `POST /deposit/request`
      - `GET /deposit/{code}`
      - `GET /deposit/history`
    - **WhatsApp (messaging)**
      - `POST /whatsapp/send` – kirim pesan teks via akun WA tertentu (stub / Cloud API).
      - `GET /whatsapp/templates`
      - `POST /whatsapp/broadcast/preview`
    - **Status**
      - `GET /status/health` – health check sederhana.

- **Dokumentasi API Interaktif**
  - `/api/docs` – portal dokumentasi interaktif:
    - Daftar endpoint v1 per kategori.
    - Panel “Try it” untuk mengirim request langsung (`fetch`) dari browser (development/sandbox saja).

---

## Integrasi Digiflazz

Konfigurasi `.env`:

```ini
digiflazz.username = your_username
digiflazz.apiKey   = your_api_key
```

- Library: `app/Libraries/DigiflazzClient.php`
  - `priceList()` memanggil `https://api.digiflazz.com/v1/price-list` dengan signature sesuai dokumentasi.
  - Jika kredensial kosong/error, otomatis kembali ke mode `stub` agar sistem tetap jalan di dev.
- Data mapping:
  - `product_categories`: kategori produk.
  - `products`: SKU Digiflazz + base_price, markup, min/max, raw_payload.
  - `product_prices`: override per API user (custom_price).
- CLI sync:

```bash
php spark digiflazz:sync
```

Perintah ini akan:

- Mengambil price list dari Digiflazz.
- Membuat/menyegarkan kategori & produk di tabel `product_categories` dan `products`.
- Menyimpan payload mentah Digiflazz di kolom `raw_payload` untuk inspeksi di admin.

Admin product catalog:

- `/admin/products` – list produk dengan filter kategori.
- `/admin/products/{id}/edit` – atur:
  - `markup_type` (flat/percent)
  - `markup_value`
  - `min_price`, `max_price`
  - status aktif/nonaktif.

---

## Integrasi WhatsApp

Sistem ini tidak berbicara langsung ke protokol WhatsApp, tetapi menyediakan **layer gateway** yang bisa memakai:

- Mode `stub` (default) – hanya menyimpan pesan ke DB `wa_messages` untuk development.
- Mode `cloud` – mengirim pesan lewat **WhatsApp Cloud API** (Meta).

Konfigurasi `.env`:

```ini
; dev
wa.mode = stub

; production dengan WhatsApp Cloud API
; wa.mode = cloud
; wa.cloud.access_token = your_cloud_api_token
; wa.cloud.phone_id     = your_cloud_phone_number_id
; wa.cloud.api_version  = v20.0
```

Admin WhatsApp channels (`wa_accounts`):

- `/admin/whatsapp` – daftar channel.
- `/admin/whatsapp/create` – buat channel baru:
  - label, nomor HP, provider (`stub`, `baileys`, `official_api`).
  - opsional `cloud_phone_id` (phone_number_id khusus untuk channel tersebut).
- `/admin/whatsapp/{id}` – detail channel + 20 pesan terakhir dari `wa_messages`, dengan aksi:
  - “Simulate pair” – stub untuk menandai channel sebagai `connected` (siap diganti integrasi pairing nyata).
  - “Disconnect” – set status `disconnected`.

Gateway WhatsApp di PHP (Cloud API):

- File: `app/Libraries/WhatsappClient.php`
  - `sendText($accountId, $phone, $content)`:
    - Ambil channel dari `wa_accounts`.
    - Jika `wa.mode = cloud` dan `provider = official_api`:
      - Panggil Graph API: `POST https://graph.facebook.com/{api_version}/{phone_id}/messages` dengan access token Cloud API.
      - Simpan hasilnya ke `wa_messages` (status, provider_message_id, meta raw response).
    - Jika tidak, tetap simpan ke `wa_messages` dengan status `queued` dan meta stub.

Dengan setup ini, sekali Anda mengisi token Cloud API di `.env`, project siap mengirim pesan WhatsApp via Cloud API tanpa deploy service lain terpisah (semua tetap di satu project CI4).

---

## Important Change with index.php

`index.php` is no longer in the root of the project! It has been moved inside the *public* folder,
for better security and separation of components.

This means that you should configure your web server to "point" to your project's *public* folder, and
not to the project root. A better practice would be to configure a virtual host to point there. A poor practice would be to point your web server to the project root and expect to enter *public/...*, as the rest of your logic and the
framework are exposed.

**Please** read the user guide for a better explanation of how CI4 works!

## Repository Management

We use GitHub issues, in our main repository, to track **BUGS** and to track approved **DEVELOPMENT** work packages.
We use our [forum](http://forum.codeigniter.com) to provide SUPPORT and to discuss
FEATURE REQUESTS.

This repository is a "distribution" one, built by our release preparation script.
Problems with it can be raised on our forum, or as issues in the main repository.

## Server Requirements

PHP version 8.1 or higher is required, with the following extensions installed:

- [intl](http://php.net/manual/en/intl.requirements.php)
- [mbstring](http://php.net/manual/en/mbstring.installation.php)

> [!WARNING]
> - The end of life date for PHP 7.4 was November 28, 2022.
> - The end of life date for PHP 8.0 was November 26, 2023.
> - If you are still using PHP 7.4 or 8.0, you should upgrade immediately.
> - The end of life date for PHP 8.1 will be December 31, 2025.

Additionally, make sure that the following extensions are enabled in your PHP:

- json (enabled by default - don't turn it off)
- [mysqlnd](http://php.net/manual/en/mysqlnd.install.php) if you plan to use MySQL
- [libcurl](http://php.net/manual/en/curl.requirements.php) if you plan to use the HTTP\CURLRequest library
