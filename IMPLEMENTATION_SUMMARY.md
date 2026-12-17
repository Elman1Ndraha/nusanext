# Rancangan Platform Nusanext

## Struktur halaman dan komponen

### Halaman publik

| Halaman | URL | Isi utama |
|---|---|---|
| Beranda | `/` | Hero “Selamat Datang di Nusanext”, kartu Inovasi Digital, CTA WhatsApp, layanan pilihan, katalog, tutorial gratis, portofolio, testimoni, produk digital |
| Tentang Kami | `/about` | Profil, visi/misi, keahlian, pengalaman, tim |
| Layanan | `/services` | Pembuatan website, sistem informasi, aplikasi web, e-commerce, maintenance, konsultasi IT |
| Katalog Website | `/catalog` | 12 kategori website, fitur, teknologi, estimasi, preview dan demo bila tersedia |
| Portofolio | `/portfolio` atau `/portofolio` | Proyek, kategori, teknologi, preview, dan tautan demo |
| Tutorial Gratis | `/tutorials` | Panduan teks pemrograman, instalasi, website, database, serta tips teknologi |
| Produk Digital | `/products` | Source code, template website/dashboard, Apps Script, sistem siap pakai, ebook, template database |
| Artikel / Blog | `/blog` | Artikel teknologi, pengembangan website, tips, dan studi kasus |
| Kontak | `/contact` | Alamat, email, sosial media, formulir konsultasi, dan CTA WhatsApp |

### Komponen dan alur checkout

- `components.header`: navigasi sembilan halaman; menu mobile; CTA WhatsApp.
- `components.layout`: layout publik, footer, dan tombol WhatsApp mengambang.
- `pages.showcase`: kartu katalog/layanan/produk/artikel yang digunakan ulang.
- `admin.showcase.*`: daftar, tambah, ubah, dan hapus konten CMS.
- `admin.consultations`: inbox formulir konsultasi dan pembaruan status.
- Login tetap hanya tersedia untuk admin melalui autentikasi dan middleware yang sudah ada. Tidak ada akun pelanggan, checkout payment gateway, atau dashboard siswa.

Setiap CTA pemesanan membentuk tautan `https://wa.me/{nomor}?text=...` dengan pesan ter-encode:

```text
Halo Nusanext, saya tertarik dengan {jenis item}.
Nama: {nama layanan/produk/katalog}
Kategori: {kategori}
Estimasi harga: {harga}
Catatan/pertanyaan: {catatan dari calon pelanggan}
```

Nomor tujuan menggunakan pengaturan `home.whatsapp_number` yang dikelola di CMS. Form konsultasi menyimpan pesan ke database terlebih dahulu, lalu membuka WhatsApp dengan identitas dan isi konsultasi; penyimpanan formulir tidak dianggap sebagai bukti pesan WhatsApp telah terkirim.

## Skema database

| Tabel | Kolom inti | Fungsi |
|---|---|---|
| `users` | `name`, `email`, `password`, `role` | Akun admin yang sudah digunakan proyek |
| `page_contents` | `page`, `key`, `type`, `value` | Konten halaman dan pengaturan kontak/nomor WhatsApp yang telah ada |
| `showcase_items` | `type`, `title`, `slug`, `category`, `description`, `body`, `price`, `features` JSON, `technologies` JSON, `read_minutes`, `demo_url`, `image_url`, `is_published`, `sort_order` | Satu tabel konten terstruktur untuk layanan, katalog website, portofolio, tutorial, artikel, produk, dan testimoni |
| `consultations` | `name`, `email`, `phone`, `subject`, `message`, `status` | Inbox formulir kontak/konsultasi; status `baru`, `diproses`, atau `selesai` |

`ShowcaseItemSeeder` menyediakan konten awal untuk layanan, 12 tipe website, tujuh produk digital, tutorial teks, dan artikel. Saat dijalankan kembali, seeder menyegarkan item awal yang belum diedit (waktu pembuatan dan pembaruannya masih sama), tetapi melewati item yang telah dikelola admin. Portofolio lama tetap dipertahankan; item portofolio CMS dapat ditambahkan tanpa mengganti contoh proyek lama.

Migrasi tambahan memastikan kolom waktu baca tutorial tersedia pada database yang sudah menjalankan migrasi showcase sebelumnya.

## Rencana pengembangan dan kompatibilitas

1. **Pertahankan fondasi** — gunakan Laravel, Blade, `PageContentManager`, layout, rute portofolio, autentikasi admin, dan middleware yang sudah tersedia.
2. **Bangun pengalaman publik** — gunakan komponen katalog yang sama, mempertahankan identitas putih-merah-hijau, navigasi responsif, CTA WhatsApp, dan tanpa login pelanggan.
3. **Hubungkan CMS** — gunakan `showcase_items` untuk CRUD admin dan konten publik; gunakan `consultations` untuk pesan masuk; biarkan fallback konten tampil sebelum database di-seed.
4. **Validasi operasional** — uji halaman publik, format checkout, simpan konsultasi, hak akses admin, CRUD, migrasi, dan build aset sebelum rilis.
5. **Ekstensi nanti** — konten kursus video dapat ditambahkan sebagai tipe konten/media terpisah. Akun siswa, enrolment, order, dan payment gateway ditambahkan sebagai domain terpisah apabila sudah diperlukan; jangan mengikatnya pada alur checkout WhatsApp sekarang.

Rute lama seperti `/about`, `/portfolio`, `/portofolio/{slug}`, `/testimonial`, `/contact`, dan `/program/*` tetap tersedia agar tautan atau fitur lama tidak terputus.
