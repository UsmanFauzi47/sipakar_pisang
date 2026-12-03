# SipakarPisang

Sistem pakar untuk mendiagnosis penyakit daun pisang. Pengguna mengunggah foto daun, model CNN (EfficientNetB0) menilai kondisinya, lalu metode **Certainty Factor (CF)** dengan nilai MB/MD dari ahli menghasilkan diagnosis beserta tingkat keyakinannya.

Aplikasi ini dibuat untuk skripsi *Penerapan Certainty Factor untuk Diagnosis Penyakit Daun Pisang: Studi Kasus Perkebunan Kembangan Jakarta Barat* (Muhamad Usman Fauzi, Teknik Informatika, Universitas Pamulang), dan dijelaskan langkah demi langkah di playlist YouTube berikut.

**Tutorial video:** [LINK PLAYLIST]

> Repositori ini adalah bagian Laravel. Layanan Flask (model CNN) ada di repositori terpisah: [LINK GITHUB FLASK].

## Cara kerja

```
Browser --> Laravel 12 (port 8000) --> Flask + TensorFlow (port 5000)
                  |                      POST /analyze
                  v
        MySQL (sipakar_pisang)
```

1. Pengguna mengunggah foto daun. Laravel memvalidasi lalu mengirimnya ke Flask.
2. Flask memproses foto dan membalas probabilitas tiap kelas. Foto yang bukan daun pisang ditolak.
3. Penyakit dengan probabilitas 0,15 ke atas ikut menyumbang gejalanya.
4. Laravel menghitung CF tiap penyakit: CF pakar = MB - MD (dari tabel `knowledge_base`), dikali probabilitas dari CNN. Hanya hasil di atas 0,1 yang dipakai.
5. Hasil digabung bertahap dari yang terbesar: `CF = CF lama + CF baru x (1 - CF lama)`.
6. Penyakit dengan CF tertinggi disimpan ke riwayat dan ditampilkan lengkap dengan langkah perhitungannya.

Enam kondisi yang dikenali: Black Sigatoka (P1), Yellow Sigatoka (P2), Fusarium Wilt (P3), Bacterial Wilt (P4), Healthy Leaf (P5), dan Insect Pest (P7). Ada sepuluh gejala (G1 sampai G10).

## Fitur

- **Pengguna:** Diagnosa (unggah foto, lihat hasil dan perhitungan CF), Riwayat.
- **Admin:** Knowledge Base (ubah nilai MB dan MD), Data Penyakit, Data Gejala, Data Pengguna. Halaman admin mengembalikan 403 untuk pengguna biasa.

## Kebutuhan

- PHP 8.2 atau lebih baru (tutorial memakai PHP 8.3) dan Composer
- MySQL 8
- Layanan Flask yang berjalan di port 5000 (lihat bagian di bawah)
- Di tutorial semuanya dijalankan lewat Laragon di Windows

## Instalasi

```bash
git clone https://github.com/UsmanFauzi47/sipakar_pisang.git
cd sipakar_pisang
composer install
cp .env.example .env        # di Windows: copy .env.example .env
php artisan key:generate
```

Buat database kosong bernama `sipakar_pisang` di MySQL, lalu cek bagian `DB_` di `.env` (bawaannya `root` tanpa kata sandi, seperti Laragon). Setelah itu:

```bash
php artisan migrate
php artisan db:seed
php artisan db:seed --class=UserSeeder
php artisan serve
```

Buka http://127.0.0.1:8000.

Catatan seeder:

- `db:seed` mengisi 6 penyakit, 10 gejala, 60 pasang nilai MB/MD, dan data gambar contoh. Jalankan **sekali** saja.
- `UserSeeder` tidak ikut `db:seed`, jadi dijalankan terpisah (sekali saja). Ia membuat dua akun: `admin@sipakar.id` (admin) dan `petani@sipakar.id` (pengguna biasa). Kata sandi awal ada di `database/seeders/UserSeeder.php` dan bisa diganti lewat `ADMIN_*` dan `USER_*` di `.env`. **Ganti sebelum aplikasi dipasang di server publik.**
- Mengulang dari awal: `php artisan migrate:fresh`, lalu jalankan dua perintah seed di atas.

## Layanan Flask

Laravel memanggil `PYTHON_API_URL` + `/analyze`. Nilai bawaan di `.env.example` adalah `http://127.0.0.1:5000`. Kode Flask ada di [LINK GITHUB FLASK]. File model tidak ikut di repositori karena ukurannya besar; unduh dari [LINK MODEL].

Kontrak API (dibangun di Episode 3):

- `GET /health` memeriksa layanan dan model.
- `POST /analyze` menerima form multipart dengan field `image`. Balasan sukses berisi `success`, `top_disease`, `top_confidence`, `ml_probabilities`, `symptoms`, `confidence`, dan `detected`. Foto bukan pisang dibalas `success: false`, `rejected: true`.

Foto yang diunggah ke Laravel (JPG atau PNG, maksimal 5 MB) disimpan di `public/uploads/diagnoses` dan tidak ikut Git.

## Struktur database

Tabel aplikasi: `users`, `diseases`, `symptoms`, `knowledge_base` (pasangan penyakit dan gejala dengan `mb` dan `md`), `diagnoses`, `diagnosis_symptoms`, dan `samples` (gambar referensi). Perancangan ERD sampai migrasi dibahas di video bonus.

## Tes

```bash
php artisan test
```

`tests/Unit/KombinasiCFTest.php` menguji penggabungan nilai CF.

## Seri video

| Video | Isi | Link |
| --- | --- | --- |
| Pembuka | Demo aplikasi, arsitektur, peta seri | [LINK PEMBUKA] |
| Episode 1 | Certainty Factor di Laravel: database, seeder, perhitungan CF | [LINK EP1] |
| Episode 2 | Melatih model CNN di Google Colab | [LINK EP2] |
| Episode 3 | Flask API untuk model | [LINK EP3] |
| Episode 4 | Laravel memanggil Flask dan menghitung CF | [LINK EP4] |
| Episode 5 | Skema database, login, diagnosa, hasil, riwayat | [LINK EP5] |
| Episode 6 | Panel admin | [LINK EP6] |
| Bonus | Asal nilai MB/MD dan rancangan database | [LINK BONUS] |

## Dataset dan kredit

Foto contoh di `public/samples` dan data pelatihan model berasal dari:

Mafi, M. M. H. M., Sifat, R. M., Moazzam, M. G., & Uddin, M. S. (2023). *Banana Disease Recognition Dataset* (Version 1) [Data set]. Mendeley Data. https://doi.org/10.17632/79w2n6b4kf.1

Dataset ini berlisensi [CC BY 4.0](https://creativecommons.org/licenses/by/4.0/). Salinannya di Kaggle diunggah oleh Kapadnis (2023), yang dikutip di skripsi.

## Catatan

Aplikasi ini dibuat untuk pembelajaran dan penelitian. Hasilnya bukan pengganti penilaian ahli tanaman. Angka akurasi model berasal dari data validasi dan tidak menjamin hasil yang sama pada foto lapangan.

## Lisensi

Kode di repositori ini berlisensi MIT, lihat [LICENSE](LICENSE). Dataset gambar mengikuti lisensinya sendiri (CC BY 4.0, di atas).
