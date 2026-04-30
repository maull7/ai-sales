# 📦 DATABASE DESIGN — AI SALES PAGE SaaS

Dokumentasi ini menjelaskan struktur database untuk aplikasi SaaS generator sales page berbasis AI menggunakan Laravel.

---

# 🧠 OVERVIEW

Aplikasi ini menggunakan pendekatan:

* **Single core table (`sales_pages`)** untuk menyimpan input & output AI
* JSON digunakan untuk fleksibilitas
* Struktur scalable untuk fitur lanjutan (AI logging, template, dll)

---

# 🗂️ ENTITY RELATIONSHIP

```
users
  └── sales_pages
        ├── sales_page_sections (optional)
        └── generations
```

---

# 🗄️ TABLE: users

Menggunakan default dari Laravel.

| Column     | Type      | Description   |
| ---------- | --------- | ------------- |
| id         | BIGINT    | Primary Key   |
| name       | VARCHAR   | Nama user     |
| email      | VARCHAR   | Email user    |
| password   | VARCHAR   | Password hash |
| created_at | TIMESTAMP | Timestamp     |
| updated_at | TIMESTAMP | Timestamp     |

---

# 🗄️ TABLE: sales_pages (CORE)

Tabel utama untuk menyimpan data sales page.

| Column            | Type                              | Description             |
| ----------------- | --------------------------------- | ----------------------- |
| id                | BIGINT (PK)                       | ID sales page           |
| user_id           | BIGINT (FK)                       | Relasi ke users         |
| product_name      | VARCHAR(255)                      | Nama produk             |
| target_audience   | VARCHAR(255)                      | Target market           |
| price             | DECIMAL(12,2)                     | Harga                   |
| input_json        | JSON                              | Data input dari user    |
| content_json      | JSON                              | Output dari AI          |
| style_template    | ENUM(minimalist, bold, corporate) | Template UI             |
| status            | ENUM(draft, generated, edited)    | Status page             |
| last_generated_at | TIMESTAMP                         | Waktu generate terakhir |
| created_at        | TIMESTAMP                         | Timestamp               |
| updated_at        | TIMESTAMP                         | Timestamp               |

---

## 📥 Contoh `input_json`

```json
{
  "product_name": "Kopi Premium Arabica",
  "target_audience": "Pecinta kopi",
  "description": "Kopi dengan rasa khas pegunungan",
  "features": [
    "100% Arabica",
    "Roasted fresh",
    "Aroma kuat"
  ],
  "cta": "Beli Sekarang"
}
```

---

## 🤖 Contoh `content_json`

```json
{
  "headline": "Rasakan Kopi Premium Sejati",
  "subheadline": "Dari biji pilihan langsung ke cangkir Anda",
  "benefits": [
    "Meningkatkan fokus",
    "Aroma premium",
    "Fresh setiap hari"
  ],
  "features": [
    "100% Arabica",
    "Roasted fresh",
    "Single origin"
  ],
  "price": "Rp 120.000",
  "cta": "Pesan Sekarang",
  "testimonial": "Kopi terbaik yang pernah saya coba!"
}
```

---

# 🗄️ TABLE: sales_page_sections (OPTIONAL)

Digunakan untuk fitur **edit atau regenerate per section**.

| Column        | Type      | Description                       |
| ------------- | --------- | --------------------------------- |
| id            | BIGINT    | Primary Key                       |
| sales_page_id | BIGINT    | Relasi ke sales_pages             |
| section_name  | VARCHAR   | Nama section (headline, CTA, dll) |
| content       | TEXT      | Isi section                       |
| created_at    | TIMESTAMP | Timestamp                         |
| updated_at    | TIMESTAMP | Timestamp                         |

---

# 🗄️ TABLE: templates (OPTIONAL)

Untuk menyimpan template UI.

| Column      | Type      | Description                   |
| ----------- | --------- | ----------------------------- |
| id          | BIGINT    | Primary Key                   |
| name        | VARCHAR   | Nama template                 |
| type        | ENUM      | minimalist / bold / corporate |
| config_json | JSON      | Konfigurasi style             |
| created_at  | TIMESTAMP | Timestamp                     |
| updated_at  | TIMESTAMP | Timestamp                     |

---

# 🗄️ TABLE: generations (AI LOG)

Untuk tracking penggunaan AI.

| Column        | Type      | Description          |
| ------------- | --------- | -------------------- |
| id            | BIGINT    | Primary Key          |
| user_id       | BIGINT    | Relasi ke user       |
| sales_page_id | BIGINT    | Relasi ke sales page |
| prompt        | TEXT      | Prompt ke AI         |
| response      | LONGTEXT  | Response dari AI     |
| tokens_used   | INT       | Jumlah token         |
| created_at    | TIMESTAMP | Timestamp            |

---

# ⚙️ DESIGN DECISIONS

### ✅ Menggunakan JSON

* Fleksibel terhadap perubahan struktur AI
* Tidak perlu migrasi ulang setiap ada perubahan field

### ✅ Single Core Table

* Lebih sederhana untuk MVP
* Minim join query

### ✅ Optional Tables

* Digunakan saat scaling:

  * `sales_page_sections` → granular editing
  * `templates` → multiple UI themes
  * `generations` → tracking AI usage

---

# 🚀 FUTURE IMPROVEMENTS

* Multi-team support
* Subscription / billing table
* Versioning sales page
* A/B testing content
* Analytics tracking (conversion rate)

---

# 📌 CATATAN

* Gunakan **Eloquent Relationship** untuk relasi antar tabel
* Gunakan **casting JSON di Laravel Model**
* Pastikan validasi data sebelum dikirim ke AI
* Gunakan indexing pada:

  * user_id
  * sales_page_id

---

# ✅ STATUS

Database ini siap untuk:

* MVP SaaS
* AI integration
* Production scaling (dengan optimasi tambahan)

---
