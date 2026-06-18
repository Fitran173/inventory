# Inventory System API v1

Base URL: `http://localhost:8000/api/v1`

## Auth

### POST /register
* **Deskripsi**: Mendaftarkan pengguna baru ke dalam sistem.
* **Body (JSON)**:
    ```json
    {
      "name": "Nama Pengguna",
      "email": "user@example.com",
      "password": "password123",
      "password_confirmation": "password123"
    }
    ```
* **Response (201 Created)**:
    ```json
    {
      "success": true,
      "message": "User registered",
      "data": {
        "user": {
          "id": 1,
          "name": "Nama Pengguna",
          "email": "user@example.com"
        },
        "token": "1|laravel_sanctum_token_string..."
      }
    }
    ```

### POST /login
* **Deskripsi**: Melakukan autentikasi pengguna untuk mendapatkan token akses.
* **Body (JSON)**:
    ```json
    {
      "email": "user@example.com",
      "password": "password123"
    }
    ```
* **Response (200 OK)**:
    ```json
    {
      "success": true,
      "message": "Login successful",
      "data": {
        "token": "1|laravel_sanctum_token_string..."
      }
    }
    ```

---

## Categories

### GET /categories
* **Deskripsi**: Mengambil seluruh data kategori produk.
* **Headers**: `Authorization: Bearer <token>`
* **Response (200 OK)**:
    ```json
    {
      "success": true,
      "message": "Data berhasil ditampilkan",
      "data": [
        {
          "id": 1,
          "name": "Elektronik"
        }
      ]
    }
    ```

### POST /categories
* **Deskripsi**: Menambahkan kategori baru ke dalam sistem.
* **Headers**: `Authorization: Bearer <token>`
* **Body (JSON)**:
    ```json
    {
      "name": "Elektronik"
    }
    ```
* **Response (201 Created)**:
    ```json
    {
      "success": true,
      "message": "Kategori dibuat",
      "data": {
        "id": 1,
        "name": "Elektronik"
      }
    }
    ```

### GET /categories/{id}
* **Deskripsi**: Mengambil detail satu data kategori berdasarkan ID.
* **Headers**: `Authorization: Bearer <token>`
* **Response (200 OK)**:
    ```json
    {
      "success": true,
      "message": "Data berhasil ditampilkan",
      "data": {
        "id": 1,
        "name": "Elektronik"
      }
    }
    ```

### PUT /categories/{id}
* **Deskripsi**: Mengubah data nama kategori berdasarkan ID.
* **Headers**: `Authorization: Bearer <token>`
* **Body (JSON)**:
    ```json
    {
      "name": "Peralatan Elektronik"
    }
    ```
* **Response (200 OK)**:
    ```json
    {
      "success": true,
      "message": "Kategori diperbarui",
      "data": {
        "id": 1,
        "name": "Peralatan Elektronik"
      }
    }
    ```

### DELETE /categories/{id}
* **Deskripsi**: Menghapus data kategori dari sistem (Hanya untuk pengguna dengan role Admin).
* **Headers**: `Authorization: Bearer <token>`
* **Response (204 No Content)**: *(Tidak mengembalikan body data)*

---

## Items

### GET /items
* **Deskripsi**: Mengambil seluruh data barang/item.
* **Headers**: `Authorization: Bearer <token>`
* **Response (200 OK)**:
    ```json
    {
      "success": true,
      "message": "Data berhasil ditampilkan",
      "data": [
        {
          "id": 1,
          "name": "Laptop ASUS",
          "quantity": 10,
          "price": 15000000,
          "category_id": 1
        }
      ]
    }
    ```

### POST /items
* **Deskripsi**: Menambahkan barang/item baru ke dalam sistem.
* **Headers**: `Authorization: Bearer <token>`
* **Body (JSON)**:
    ```json
    {
      "name": "Laptop ASUS",
      "quantity": 10,
      "price": 15000000,
      "category_id": 1
    }
    ```
* **Response (201 Created)**:
    ```json
    {
      "success": true,
      "message": "Item dibuat",
      "data": {
        "id": 1,
        "name": "Laptop ASUS",
        "quantity": 10,
        "price": 15000000,
        "category_id": 1
      }
    }
    ```

### GET /items/{id}
* **Deskripsi**: Mengambil detail satu data barang berdasarkan ID.
* **Headers**: `Authorization: Bearer <token>`
* **Response (200 OK)**:
    ```json
    {
      "success": true,
      "message": "Data berhasil ditampilkan",
      "data": {
        "id": 1,
        "name": "Laptop ASUS",
        "quantity": 10,
        "price": 15000000,
        "category_id": 1
      }
    }
    ```

### PUT /items/{id}
* **Deskripsi**: Mengubah atau memperbarui informasi barang berdasarkan ID.
* **Headers**: `Authorization: Bearer <token>`
* **Body (JSON)**:
    ```json
    {
      "name": "Laptop ASUS Rog",
      "quantity": 8,
      "price": 15500000,
      "category_id": 1
    }
    ```
* **Response (200 OK)**:
    ```json
    {
      "success": true,
      "message": "Item diperbarui",
      "data": {
        "id": 1,
        "name": "Laptop ASUS Rog",
        "quantity": 8,
        "price": 15500000,
        "category_id": 1
      }
    }
    ```

### DELETE /items/{id}
* **Deskripsi**: Menghapus data barang dari sistem (Hanya untuk pengguna dengan role Admin).
* **Headers**: `Authorization: Bearer <token>`
* **Response (204 No Content)**: *(Tidak mengembalikan body data)*
