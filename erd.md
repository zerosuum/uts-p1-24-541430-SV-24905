# Data Catatan Lanjut

```mermaid
erDiagram
    users ||--o{ tasks : memiliki
    tasks ||--o| task_notes : menyimpan
    users {
        bigint id PK
    }
    tasks {
        bigint id PK
        bigint user_id FK
        varchar title
        text first_step "nullable"
        varchar status
        timestamp created_at
        timestamp updated_at
    }
    task_notes {
        bigint task_id PK,FK
        varchar body "1 sampai 160 karakter"
    }
```

Hanya kolom users yang dipakai dalam relasi ditampilkan. Struktur users dan tasks tetap.

- Satu task boleh belum punya catatan. Ketiadaan catatan berarti tidak ada row.
- task_id sekaligus primary key dan foreign key ke tasks.id dengan ON DELETE CASCADE. Kepemilikan mengikuti tasks.user_id, sehingga tidak ada user_id kedua yang bisa bertentangan.
- body wajib diisi. CHECK membatasi panjang teks dan menolak teks yang hanya berisi spasi biasa. Laravel melakukan trim sebelum validasi.
- Saat menulis, API memeriksa kepemilikan dan status terkini pada row task yang dikunci. Catatan tetap ada saat status berubah. PostgreSQL dipakai di Compose dan SQLite di tes.
