# Ringkasan API PerpusKu v1

Base path: `/api/v1`. Kirim `Accept: application/json`. Request yang mengubah buku memerlukan `Authorization: Bearer <token>` admin. Endpoint peminjaman memerlukan token anggota.

| Method | Path | Akses |
|---|---|---|
| POST | `/auth/token` | Publik, throttle 5/menit |
| DELETE | `/auth/token` | Token |
| GET | `/buku?q=&kategori_id=&per_page=` | Publik |
| GET | `/buku/{id}` | Publik |
| POST | `/buku` | Admin |
| PUT/PATCH | `/buku/{id}` | Admin |
| DELETE | `/buku/{id}` | Admin |
| GET | `/peminjaman` | Token; anggota dibatasi ke data sendiri |
| POST | `/peminjaman` | Anggota |

Token request:

```json
{"email":"admin@perpusku.test","password":"password","device_name":"Postman"}
```

Contoh respons token (`201`):

```json
{"success":true,"message":"Token berhasil dibuat.","data":{"token":"1|...","user":{"id":1,"name":"Admin PerpusKu","email":"admin@perpusku.test","role":"admin"}}}
```

Contoh peminjaman (`201`):

```json
{"success":true,"message":"Peminjaman berhasil dicatat.","data":{"id":1,"status":"dipinjam","detail":[{"buku_id":1}]}}
```

Kesalahan validasi mengembalikan `422` dalam bentuk `{"success":false,"message":"Data yang dikirim tidak valid.","data":{"errors":{"buku_id":["..."]}}}`. Tanpa kredensial `401`, role tidak sesuai `403`, dan resource tidak tersedia `404`. Kumpulan request yang dapat dijalankan ada pada [`PerpusKu.postman_collection.json`](PerpusKu.postman_collection.json).
