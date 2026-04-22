# DOKUMENTASI API NEWS PORTAL

Dokumentasi ini menjelaskan tentang spesifikasi API pada layanan News Portal

---

## Base URL

http://localhost:8000/api/

---

## Headers

Authorization: Bearer Token
Content-Type: application/json

---

## ENDPOINT CATEGORY

### GET /category

Endpoint ini untuk mendapatkan daftar kategori berita

#### Response

- Status: 200 (OK)

```json
{
    "status": true,
    "message": "Berhasil",
    "data": [
        {
            "id": 1,
            "nama": "Olahraga",
            "slug": "olahraga"
        },
        {
            "id": 2,
            "nama": "Pendidikan",
            "slug": "pendidikan"
        },
        {
            "id": 3,
            "nama": "Teknologi",
            "slug": "teknologi"
        },
        {
            "id": 4,
            "nama": "Kesehatan",
            "slug": "kesehatan"
        },
        {
            "id": 5,
            "nama": "Ekonomi",
            "slug": "ekonomi"
        }
    ]
}
```

- Status: 404 (Data Not Found)

```json
{
    "status": false,
    "message": "Data tidak ditemukan"
}
```

- Status: 500 (Internal Server Error)

```json
{
    "status": false,
    "message": "Terjadi kesalahan server"
}
```

---

### GET /category/{id}

Endpoint ini untuk mendapatkan detail kategori

#### Parameter (PATH)

- id: integer (id kategori)

#### Response

- Status: 200 (OK)

```json
{
    
    "status": true,
    "message": "Berhasil",
    "data": [
        {
            "id": 1,
            "nama": "Olahraga",
            "slug": "olahraga",
            "created_at": "2026-04-01 10:00:00",
            "updated_at": "2026-04-01 10:00:00"
        },
        {
            "id": 2,
            "nama": "Pendidikan",
            "slug": "pendidikan",
            "created_at": "2026-04-01 10:05:00",
            "updated_at": "2026-04-01 10:05:00"
        }
    ]

}
```

- Status: 404 (Data Not Found)

```json
{
    "status": false,
    "message": "Data tidak ditemukan"
}
```

- Status: 500 (Internal Server Error)

```json
{
    "status": false,
    "message": "Terjadi kesalahan server"
}
```

---

### POST /category

Endpoint ini untuk menambah kategori baru

#### Request Body

```json
{
    "title": "Berita Baru",
    "content": "Isi berita baru",
    "category_id": 2,
    "author": "Admin",
    "thumbnail": "berita.jpg"
}
```

#### Response

- Status: 201 (Created)

```json
{
    "status": true,
    "message": "Berita berhasil ditambahkan",
    "data": {
        "id": 3,
        "title": "Berita Baru",
        "content": "Isi berita baru",
        "category_id": 2,
        "author": "Admin",
        "thumbnail": "berita.jpg",
        "created_at": "2026-04-13 15:20:00"
    }
}
```

- Status: 422 (Validation Error)

```json
{
    "status": false,
    "message": "Validasi gagal",
    "errors": {
        "nama": ["Nama wajib diisi"]
    }
}
```

- Status: 500 (Internal Server Error)

```json
{
    "status": false,
    "message": "Terjadi kesalahan server"
}
```

---

### PUT /category/{id}

Endpoint ini untuk memperbarui kategori

#### Parameter (PATH)

- id: integer (id kategori)

#### Request Body

```json
{
    
    "title": "Judul Update",
    "content": "Isi update",
    "category_id": 3,
    "author": "Editor"

}
```

#### Response

- Status: 200 (OK)

```json
{
    
    "status": true,
    "message": "Berita berhasil diupdate",
    "data": {
        "id": 3,
        "title": "Judul Update",
        "content": "Isi update",
        "category_id": 3,
        "author": "Editor",
        "updated_at": "2026-04-13 15:30:00"
    }

}
```

- Status: 404 (Data Not Found)

```json
{
    "status": false,
    "message": "Data tidak ditemukan"
}
```

- Status: 422 (Validation Error)

```json
{
    "status": false,
    "message": "Validasi gagal"
}
```

- Status: 500 (Internal Server Error)

```json
{
    "status": false,
    "message": "Terjadi kesalahan server"
}
```

---

### DELETE /category/{id}

Endpoint ini untuk menghapus kategori

#### Parameter (PATH)

- id: integer (id kategori)

#### Response

- Status: 200 (OK)

```json
{
    "status": true,
    "message": "Berhasil"
}
```

- Status: 404 (Data Not Found)

```json
{
    "status": false,
    "message": "Data tidak ditemukan"
}
```

- Status: 500 (Internal Server Error)

```json
{
    "status": false,
    "message": "Terjadi kesalahan server"
}
```

---

## ENDPOINT NEWS

### GET /news

Endpoint ini untuk mendapatkan daftar berita

#### Response

- Status: 200 (OK)

```json
{
    "status": true,
    "message": "Berhasil",
    "data": [
        {
            "id": 1,
            "title": "Timnas Menang Besar",
            "content": "Timnas Indonesia menang 3-0...",
            "category_id": 1
        },
        {
            "id": 2,
            "title": "Perkembangan AI",
            "content": "Teknologi AI semakin berkembang...",
            "category_id": 3
        }
    ]
}
```

- Status: 404 (Data Not Found)

```json
{
    "status": false,
    "message": "Data tidak ditemukan"
}
```

- Status: 500 (Internal Server Error)

```json
{
    "status": false,
    "message": "Terjadi kesalahan server"
}
```

---

### GET /news/{id}

Endpoint ini untuk mendapatkan detail berita

#### Parameter (PATH)

- id: integer (id berita)

#### Response

- Status: 200 (OK)

```json
{
    "status": true,
    "message": "Berhasil",
    "data": {
        "id": 1,
        "title": "Timnas Menang Besar",
        "content": "Timnas Indonesia menang 3-0...",
        "category_id": 1
    }
}
```

- Status: 404 (Data Not Found)

```json
{
    "status": false,
    "message": "Data tidak ditemukan"
}
```

- Status: 500 (Internal Server Error)

```json
{
    "status": false,
    "message": "Terjadi kesalahan server"
}
```

---

### POST /news

Endpoint ini untuk menambah berita baru

#### Request Body

```json
{
    "title": "Berita Baru",
    "content": "Isi berita baru",
    "category_id": 2
}
```

#### Response

- Status: 201 (Created)

```json
{
    "status": true,
    "message": "Berhasil",
    "data": {
        "id": 3,
        "title": "Berita Baru",
        "content": "Isi berita baru",
        "category_id": 2
    }
}
```

- Status: 422 (Validation Error)

```json
{
    "status": false,
    "message": "Validasi gagal",
    "errors": {
        "title": ["Title wajib diisi"],
        "content": ["Content wajib diisi"]
    }
}
```

- Status: 500 (Internal Server Error)

```json
{
    "status": false,
    "message": "Terjadi kesalahan server"
}
```

---

### PUT /news/{id}

Endpoint ini untuk memperbarui berita

#### Parameter (PATH)

- id: integer (id berita)

#### Request Body

```json
{
    "title": "Judul Update",
    "content": "Isi update",
    "category_id": 3
}
```

#### Response

- Status: 200 (OK)

```json
{
    "status": true,
    "message": "Berhasil diupdate",
    "data": {
        "id": 3,
        "title": "Judul Update",
        "content": "Isi update",
        "category_id": 3
    }
}
```

- Status: 404 (Data Not Found)

```json
{
    "status": false,
    "message": "Data tidak ditemukan"
}
```

- Status: 422 (Validation Error)

```json
{
    "status": false,
    "message": "Validasi gagal"
}
```

- Status: 500 (Internal Server Error)

```json
{
    "status": false,
    "message": "Terjadi kesalahan server"
}
```

---

### DELETE /news/{id}

Endpoint ini untuk menghapus berita

#### Parameter (PATH)

- id: integer (id berita)

#### Response

- Status: 200 (OK)

```json
{
    "status": true,
    "message": "Berhasil dihapus"
}
```

- Status: 404 (Data Not Found)

```json
{
    "status": false,
    "message": "Data tidak ditemukan"
}
```

- Status: 500 (Internal Server Error)

```json
{
    "status": false,
    "message": "Terjadi kesalahan server"
}
```
