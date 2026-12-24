# Catatan Lanjut

Satu langkah memakai satu commit. Nomor AC mengacu pada PRD.md.

1. `docs: define resume note rules and delivery plan` — PRD.md dan plan.md. Lulus bila semua AC menyebut kondisi dan hasil yang bisa diperiksa, termasuk tugas yang belum dimulai.
2. `db: limit each task to one resume note` — erd.md dan migration. Pada database pengujian baru, migration harus berhasil, catatan kedua untuk task yang sama harus ditolak dan penghapusan task harus menghapus catatannya.
3. `docs: specify the resume note API` — openapi.yaml. Validasi OpenAPI harus lulus. Periksa bahwa operasi tulis, hapus, baca ulang dan respons gagal sesuai dengan AC.
4. `test: specify when a task can be resumed` — ResumeNoteTest. Jalankan php artisan test --filter=ResumeNoteTest. Tes AC1 harus gagal karena endpoint belum ada (404 saat mengharapkan 201). Error setup tidak dihitung.
5. `feat: save resume notes for tasks in progress` — route, model dan controller. Tes yang sama dan suite Laravel harus hijau tanpa perubahan berkas tes.
6. `feat: show the next step in the task inspector` — panel Vue. Build harus lulus. Melalui Compose, simpan catatan, reload dan pilih ulang tugas, lalu jeda. Catatan tetap terlihat dan form tulis terkunci.
