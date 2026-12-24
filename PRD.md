# Catatan Lanjut

## Masalah
Setelah berhenti di tengah laporan, saya masih melihat langkah pertama, “Buka dokumen”. Yang saya perlukan saat kembali adalah posisi terakhir, misalnya “Lanjutkan tabel di halaman 4”.

## Penggunanya siapa
Pemilik tugas yang sering mengerjakan satu tugas dalam beberapa sesi.

## Out of scope
Riwayat revisi, pengingat, berbagi catatan, dan perubahan pada langkah pertama.

## Acceptance criteria
1. Pemilik menyimpan catatan 1–160 karakter pada tugas in_progress. PUT pertama membalas 201. Setelah reload dan memilih ulang tugas, catatan muncul dan first_step tetap sama.
2. PUT berikutnya membalas 200 dan mengganti isi. Database tetap memuat satu catatan untuk tugas itu.
3. Hanya tugas in_progress yang menerima tulisan baru. PUT pada inbox atau done membalas 422. Sesudah jeda atau selesai, catatan lama tetap bisa dibaca dan dihapus.
4. Setelah spasi luar dibuang, input kosong atau 161 karakter menghasilkan 422. Isi sebelumnya tetap utuh.
5. Tanpa sesi, API membalas 401. Tugas pengguna lain dan ID yang tidak ada menghasilkan 404 tanpa mengubah data.
6. DELETE milik sendiri membalas 204, termasuk jika diulang. Setelah dihapus, nilainya null. Menghapus tugas juga menghapus catatan terkait.
