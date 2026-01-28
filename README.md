# Courier API

Dokumentasi ini menjelaskan endpoint, fitur, dan struktur kode untuk modul **Courier**. Modul ini dirancang dengan pendekatan RESTful, clean architecture, serta mengikuti best practice Laravel.

---

## Fitur Utama

- CRUD data kurir
- Pagination bawaan Laravel
- Pencarian nama kurir (multi keyword)
- Sorting data (default nama, opsional tanggal daftar)
- Filter berdasarkan level kurir
- Feature test

---

## Endpoint

### GET /api/couriers

Mengambil daftar kurir dengan pagination dan filter.

### Query Parameters

| Parameter | Contoh           | Deskripsi                      |
| --------- | ---------------- | ------------------------------ |
| search    | budi+agung       | Pencarian nama (multi keyword) |
| level     | 2,3              | Filter level kurir             |
| sort      | name / joined_at | Urutan data                    |
| per_page  | 10               | Jumlah data per halaman        |

### Default Behavior

- Data diurutkan berdasarkan **nama (ASC)**
- Pagination default **10 data per halaman**

### Contoh Request

GET /api/couriers?search=agung&level=2,3&sort=joined_at&per_page=20

---

## Testing

### tests/Feature/CourierIndexTest.php

Feature test mencakup:

- Pagination
- Pencarian nama
- Filter level
- Sorting berdasarkan tanggal daftar

Pengujian dijalankan dengan:
php artisan test

---

## Struktur Terkait

```
app/
 ├── Http/Controllers/CourierController.php
 ├── Http/Requests/StoreCourierRequest.php
 ├── Http/Requests/UpdateCourierRequest.php
 └── Models/Courier.php

database/
 ├── migrations/create_couriers_table.php
 └── factories/CourierFactory.php

tests/
 └── Feature/CourierIndexTest.php
```

---

## Catatan

- Menggunakan **FormRequest** untuk validasi
- Query scope memudahkan reuse & maintenance
- Soft delete menjaga histori data
- Struktur siap dikembangkan (policy, permission, enum)

---

Dokumentasi ini ditujukan untuk kebutuhan internal tim dan technical assessment.
