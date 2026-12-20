<?php

namespace App\Services;

use App\Models\ShowcaseItem;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ShowcaseCatalog
{
    public static function items(string $type): Collection
    {
        if (Schema::hasTable('showcase_items')) {
            $items = ShowcaseItem::query()->where('type', $type)->published()->get();

            if ($items->isNotEmpty()) {
                return $items;
            }
        }

        return collect(self::defaults()[$type] ?? []);
    }

    public static function defaults(): array
    {
        $defaults = [
            'service' => [
                self::item('Jasa Pembuatan Website', 'Website & Landing Page', 'Website profesional yang cepat, responsif, dan siap membantu bisnis Anda ditemukan pelanggan.', 'Mulai Rp 250.000', ['Company profile', 'Landing page', 'Custom design template'], ['Laravel', 'Tailwind CSS']),
                self::item('Jasa Pembuatan Sistem Informasi', 'Sistem Informasi', 'Sistem kerja terintegrasi untuk mengelola data, proses, dan laporan organisasi.', 'Konsultasi kebutuhan', ['Sistem manajemen internal', 'Dukungan proses hukum & operasional', 'Optimasi administrasi instansi'], ['Laravel', 'MySQL']),
                self::item('Jasa Pembuatan Aplikasi Web', 'Aplikasi Web', 'Aplikasi web kustom yang interaktif dan andal sebagai penunjang manajemen bisnis.', 'Konsultasi kebutuhan', ['Aplikasi web interaktif', 'Penunjang manajemen bisnis', 'Otomatisasi rekap & gudang'], ['Laravel', 'Vue']),
                self::item('Jasa Pembuatan E-Commerce', 'E-Commerce', 'Toko online lengkap untuk memajang produk, menerima pesanan, dan mengelola katalog.', 'Mulai Rp 750.000', ['Toko online lengkap', 'Checkout & payment ready', 'Desain profesional'], ['Laravel', 'MySQL']),
                self::item('Jasa Maintenance Website', 'Maintenance', 'Perawatan rutin, pembaruan, dan optimasi performa website bisnis Anda.', 'Mulai Rp 150.000 / bulan', ['Perawatan dan update website', 'Optimasi performa', 'Keamanan dan stabilitas'], ['Laravel', 'WordPress']),
                self::item('Jasa Konsultasi IT', 'Konsultasi IT', 'Diskusikan arsitektur, integrasi, dan teknologi digital bersama tim Nusanext.', 'Konsultasi awal gratis', ['Konsultasi arsitektur', 'Integrasi & teknologi digital', 'Pendampingan implementasi'], ['IT strategy']),
            ],
            'website' => self::websiteCatalog(),
            'product' => [
                self::item('Source Code Sistem Kasir (POS) Laravel', 'Source Code Laravel', 'Aplikasi POS untuk mencatat penjualan, mengelola produk, dan memantau ringkasan transaksi.', 'Rp 350.000', ['Ringkasan penjualan', 'Manajemen produk', 'Riwayat transaksi'], ['Laravel', 'MySQL', 'AdminLTE'], 'source-code-laravel'),
                self::item('Template Dashboard Admin Responsive', 'Template Web', 'Template dashboard responsif dengan komponen analitik dan navigasi yang siap dikembangkan.', 'Rp 150.000', ['Dashboard analitik', 'Komponen tabel', 'Tampilan responsif'], ['Tailwind CSS', 'AlpineJS'], 'template-dashboard'),
                self::item('Script Google Apps Script WhatsApp Notifier', 'Google Apps Script', 'Otomasi notifikasi dari Google Sheets untuk membantu proses tindak lanjut lebih cepat.', 'Rp 99.000', ['Pemicu spreadsheet', 'Notifikasi otomatis', 'Panduan konfigurasi'], ['Google Apps Script', 'API'], 'script-google-apps-script'),
                self::item('Template Website Bisnis Responsif', 'Template Web', 'Template website bisnis yang ringan, responsif, dan siap diisi dengan identitas brand Anda.', 'Mulai Rp 49.000', ['Halaman utama', 'Bagian layanan', 'Komponen kontak'], ['HTML', 'Tailwind CSS'], 'template-website'),
                self::item('Sistem Siap Pakai', 'Sistem', 'Sistem web pilihan untuk kebutuhan operasional yang umum dan dapat dikustomisasi.', 'Mulai Rp 299.000', ['Panduan instalasi', 'Panel admin', 'Dukungan setup'], ['Laravel', 'MySQL'], 'sistem-siap-pakai'),
                self::item('Ebook Pemrograman', 'Ebook Pemrograman', 'Panduan praktis pemrograman dan pengembangan web untuk belajar mandiri.', 'Mulai Rp 35.000', ['Materi berbahasa Indonesia', 'Contoh latihan', 'Akses digital'], ['PDF'], 'ebook-pemrograman'),
                self::item('Template Database', 'Database', 'Struktur database dan contoh relasi untuk mempercepat perancangan aplikasi.', 'Mulai Rp 25.000', ['Diagram relasi', 'Contoh data', 'Catatan implementasi'], ['MySQL', 'PostgreSQL'], 'template-database'),
            ],
            'tutorial' => [
                self::item('Panduan Lengkap Membuat Website Portfolio dengan Laravel & Tailwind CSS', 'Laravel', 'Bangun portfolio profesional dengan struktur halaman, komponen responsif, dan formulir kontak.', 'Gratis', ['Struktur halaman', 'Desain responsif', 'Panduan deploy'], ['Laravel', 'Tailwind CSS']),
                self::item('Cara Menghubungkan Google Sheet ke Web dengan Google Apps Script', 'Google Apps Script', 'Hubungkan data spreadsheet dengan halaman web melalui endpoint Apps Script sederhana.', 'Gratis', ['Persiapan spreadsheet', 'Web app endpoint', 'Uji respons data'], ['Google Apps Script']),
                self::item('Dasar Pemrograman JavaScript untuk Pemula: Variable & DOM', 'JavaScript', 'Kenali variabel, event, dan manipulasi DOM dengan contoh kecil yang bisa langsung dicoba.', 'Gratis', ['Variabel dan tipe data', 'Event handler', 'Manipulasi DOM'], ['JavaScript']),
                self::item('Tips Mengamankan Database MySQL di Server Produksi', 'Database', 'Checklist konfigurasi akun, hak akses, backup, dan koneksi database yang aman.', 'Gratis', ['Hak akses minimum', 'Backup terjadwal', 'Koneksi terlindungi'], ['MySQL']),
                self::item('Panduan Membuat Website untuk Pemula', 'HTML & CSS', 'Kenali langkah dasar merencanakan halaman, menyiapkan konten, dan menerbitkan website.', 'Gratis', ['Panduan langkah demi langkah', 'Checklist publikasi'], ['HTML', 'CSS']),
                self::item('Instalasi Laravel di Windows', 'PHP & MySQL', 'Persiapan PHP, Composer, dan Laravel untuk memulai proyek di Windows.', 'Gratis', ['Persiapan lingkungan', 'Perintah instalasi'], ['PHP', 'Laravel']),
                self::item('Dasar Relasi Database', 'PHP & MySQL', 'Memahami tabel, primary key, foreign key, dan relasi database melalui contoh.', 'Gratis', ['Contoh relasi', 'Latihan skema'], ['MySQL']),
                self::item('Membuat Form Kontak', 'Laravel', 'Membangun form kontak yang tervalidasi dan nyaman digunakan.', 'Gratis', ['Validasi input', 'Feedback pengguna'], ['Laravel', 'Blade']),
                self::item('Tips Merawat Website', 'Tips & Trik', 'Kebiasaan sederhana untuk menjaga konten, performa, dan backup website.', 'Gratis', ['Checklist rutin', 'Saran performa'], ['Website']),
            ],
            'article' => [
                self::item('Memilih Teknologi Website untuk Bisnis', 'Teknologi', 'Pertimbangan praktis memilih platform dan teknologi sesuai kebutuhan bisnis.', 'Artikel gratis', ['Perbandingan kebutuhan', 'Panduan keputusan'], ['Web']),
                self::item('Cara Menyiapkan Proyek Website', 'Pengembangan Website', 'Rangkaian persiapan kebutuhan, konten, dan ruang lingkup sebelum proyek dimulai.', 'Artikel gratis', ['Brief proyek', 'Prioritas fitur'], ['Web']),
                self::item('Studi Kasus Digitalisasi Proses Kerja', 'Studi Kasus', 'Contoh pendekatan memindahkan proses manual menjadi alur kerja digital.', 'Artikel gratis', ['Analisis proses', 'Tahapan solusi'], ['Laravel']),
                self::item('Tips Keamanan Dasar Website', 'Tips Teknologi', 'Kebiasaan dasar yang membantu menjaga akun dan data website tetap terlindungi.', 'Artikel gratis', ['Akun admin', 'Backup', 'Pembaruan'], ['Web']),
                self::item('Tren Pengembangan Web', 'Teknologi Terbaru', 'Ringkasan perkembangan web dan cara menentukan mana yang relevan untuk proyek Anda.', 'Artikel gratis', ['Tren web', 'Fokus pada kebutuhan'], ['Web']),
            ],
            'testimonial' => [],
        ];

        $imageMap = [
            'jasa-pembuatan-website' => '/images/Jasa-pemWeb.jpeg',
            'jasa-pembuatan-sistem-informasi' => '/images/SistemInfo.jpeg',
            'jasa-pembuatan-aplikasi-web' => '/images/Pem-ApkWeb.jpeg',
            'jasa-pembuatan-e-commerce' => '/images/pem-ecommerce.jpeg',
            'jasa-maintenance-website' => '/images/Maintanance.jpeg',
            'jasa-konsultasi-it' => '/images/Konsultasi TI.jpeg',
            'company-profile' => '/images/company_pt.jpeg',
            'e-commerce' => '/images/e-commerc.jpeg',
            'website-sekolah' => '/images/school.jpeg',
            'website-klinik' => '/images/Klinik sehat.jpeg',
            'website-travel' => '/images/web_travel_nusantara.jpeg',
            'website-portfolio' => '/images/portofolio.jpeg',
            'custom-website' => '/images/Nusantara.jpeg',
            'landing-page' => '/images/Jasa-pemWeb.jpeg',
            'sistem-informasi' => '/images/SistemInfo.jpeg',
            'dashboard-admin' => '/images/next growth.jpeg',
        ];

        foreach ($defaults as $type => $items) {
            foreach ($items as $index => $item) {
                $defaults[$type][$index]['image_url'] = $imageMap[$item['slug']] ?? null;
            }
        }

        return $defaults;
    }

    private static function websiteCatalog(): array
    {
        $catalog = [
            ['Company Profile Modern', 'Company Profile', 'Website profil perusahaan modern dengan halaman layanan, profil, dan kontak.', 'Estimasi Rp 1.500.000', ['Responsive', 'SEO friendly', 'Contact form'], ['Laravel', 'Tailwind CSS'], 'company-profile'],
            ['E-Commerce Retail', 'E-Commerce', 'Toko online retail dengan katalog produk dan alur checkout praktis.', 'Estimasi Rp 2.500.000', ['Keranjang', 'WhatsApp checkout', 'Multi-kategori'], ['Laravel', 'AlpineJS'], 'e-commerce'],
            ['Website Sekolah / Academy', 'Website Sekolah', 'Portal sekolah dengan informasi akademik, agenda, pengumuman, dan galeri.', 'Estimasi Rp 2.000.000', ['Informasi siswa', 'Agenda', 'Pengumuman', 'Galeri'], ['PHP', 'Bootstrap'], 'website-sekolah'],
            ['Website Klinik', 'Website Klinik', 'Website klinik untuk mengenalkan layanan, dokter, dan jadwal praktik.', 'Mulai Rp 1.000.000', ['Profil dokter', 'Daftar layanan', 'Kontak']],
            ['Website Restoran', 'Website Restoran', 'Website restoran dengan menu digital dan informasi reservasi.', 'Mulai Rp 850.000', ['Menu digital', 'Jam operasional', 'WhatsApp']],
            ['Website Properti', 'Website Properti', 'Website promosi properti dengan detail dan galeri unit.', 'Mulai Rp 1.200.000', ['Daftar properti', 'Galeri', 'Form minat']],
            ['Website Travel', 'Website Travel', 'Website agen perjalanan dengan paket dan informasi destinasi.', 'Mulai Rp 1.200.000', ['Daftar paket', 'Informasi destinasi', 'Kontak']],
            ['Website Portfolio', 'Website Portfolio', 'Website portfolio profesional untuk menampilkan karya dan pengalaman.', 'Mulai Rp 500.000', ['Galeri karya', 'Profil', 'Kontak']],
            ['Landing Page', 'Landing Page', 'Halaman kampanye ringkas yang fokus pada satu tujuan bisnis.', 'Mulai Rp 250.000', ['Desain responsif', 'CTA', 'Analitik siap pasang']],
            ['Sistem Informasi', 'Sistem Informasi', 'Aplikasi khusus untuk mengelola data dan alur kerja organisasi.', 'Konsultasi kebutuhan', ['Manajemen data', 'Laporan', 'Hak akses']],
            ['Dashboard Admin', 'Dashboard Admin', 'Panel admin untuk mengelola konten dan ringkasan operasional.', 'Mulai Rp 1.500.000', ['Ringkasan statistik', 'Manajemen konten', 'Hak akses']],
            ['Custom Website', 'Custom Website', 'Website yang dirancang berdasarkan kebutuhan unik bisnis Anda.', 'Konsultasi kebutuhan', ['Analisis kebutuhan', 'Fitur custom', 'Pendampingan']],
        ];

        return array_map(
            fn (array $entry) => self::item($entry[0], $entry[1], $entry[2], $entry[3], $entry[4], $entry[5] ?? ['Laravel', 'MySQL'], $entry[6] ?? null),
            $catalog
        );
    }

    private static function articleBody(string $title, string $description): string
    {
        $articles = [
            'Panduan Lengkap Membuat Website Portfolio dengan Laravel & Tailwind CSS' => "Mulai dari kebutuhan portfolio: siapa target pembacanya, karya apa yang perlu ditampilkan, dan cara pengunjung menghubungi Anda.\n\n1. Buat proyek Laravel dan siapkan database hanya jika portfolio memerlukan konten dinamis.\n2. Susun halaman Beranda, Tentang, Karya, dan Kontak. Gunakan route bernama agar tautan tetap mudah dirawat.\n3. Buat komponen Blade untuk navigasi, kartu proyek, dan footer supaya tampilan konsisten.\n4. Gunakan Tailwind CSS dengan skala spacing dan warna yang konsisten. Pastikan kartu proyek tetap terbaca di layar kecil.\n5. Simpan judul, deskripsi, kategori, teknologi, gambar, dan tautan demo sebagai data terstruktur.\n6. Uji navigasi keyboard, alt text gambar, formulir, tampilan mobile, dan tautan eksternal sebelum deploy.\n\nGunakan gambar proyek yang memang boleh dipublikasikan. Untuk hasil yang cepat, mulai dari tiga karya terbaik dan tambahkan detail studi kasus secara bertahap.",
            'Cara Menghubungkan Google Sheet ke Web dengan Google Apps Script' => "Buat spreadsheet dengan kolom yang konsisten, lalu buka Extensions → Apps Script. Buat fungsi yang membaca data dan mengembalikannya dalam format JSON.\n\nUntuk menyajikan data, deploy script sebagai Web App dengan akses yang sesuai kebutuhan. Jangan memasukkan kredensial atau data pribadi ke dalam respons publik.\n\nDari halaman web, gunakan fetch ke URL deployment, periksa response.ok, lalu tampilkan data setelah berhasil diparse. Tangani kegagalan jaringan dengan pesan yang jelas.\n\nUji ulang izin akses setelah perubahan deployment dan batasi data yang dikirim agar hanya kolom yang diperlukan yang terekspos.",
            'Dasar Pemrograman JavaScript untuk Pemula: Variable & DOM' => "Variabel menyimpan nilai yang dipakai program. Gunakan const ketika referensi tidak diganti dan let saat nilainya perlu diperbarui.\n\nContoh:\nconst button = document.querySelector('[data-action]');\nconst status = document.querySelector('[data-status]');\n\nbutton?.addEventListener('click', () => {\n  status.textContent = 'Tombol berhasil ditekan';\n});\n\nDOM adalah representasi elemen HTML yang dapat dibaca dan diperbarui JavaScript. Pilih elemen dengan selector yang spesifik, dengarkan event pada elemen yang tepat, lalu ubah teks atau atribut secara aman.\n\nCoba contoh ini pada halaman latihan sederhana dan periksa Console browser jika selector mengembalikan null.",
            'Tips Mengamankan Database MySQL di Server Produksi' => "Gunakan akun database khusus aplikasi, bukan akun root. Berikan hak minimum yang dibutuhkan dan simpan kredensial di environment server, bukan di repository.\n\nBatasi akses jaringan ke database hanya dari host yang diperlukan. Gunakan koneksi terenkripsi ketika database diakses melalui jaringan.\n\nAktifkan backup terjadwal, simpan salinan di lokasi terpisah, dan uji proses restore. Pantau log dan perbarui MySQL sesuai prosedur pemeliharaan.\n\nJangan menampilkan pesan error SQL atau detail koneksi kepada pengunjung. Tinjau izin akun dan masa retensi backup secara berkala.",
            'Panduan Membuat Website untuk Pemula' => "Mulai dari tujuan, bukan dari warna atau animasi. Tentukan siapa yang akan menggunakan website dan tindakan apa yang perlu mereka lakukan.\n\n1. Susun struktur halaman seperti Beranda, Tentang, Layanan, dan Kontak.\n2. Siapkan teks, foto, alamat, dan informasi layanan sebelum mulai mendesain.\n3. Buat layout responsif dan pastikan navigasi mudah digunakan di ponsel.\n4. Uji tautan, formulir, kecepatan, dan tampilan di beberapa ukuran layar.\n5. Setelah domain dan hosting siap, terbitkan website lalu perbarui konten secara berkala.\n\nMulailah dari versi sederhana yang menjawab kebutuhan utama, kemudian tambahkan fitur berdasarkan masukan pengguna.",
            'Instalasi Laravel di Windows' => "Persiapan: pasang PHP versi yang didukung proyek, Composer, dan Git. Periksa terminal agar perintah php dan composer dapat dijalankan.\n\n1. Buat proyek baru dengan Composer atau buka folder proyek Laravel.\n2. Salin berkas konfigurasi lingkungan, siapkan database, lalu buat application key.\n3. Jalankan migrasi database menggunakan Artisan.\n4. Pasang dependensi frontend, lalu jalankan Vite untuk pengembangan aset.\n5. Jalankan server Laravel dan buka alamat lokal yang ditampilkan.\n\nJika perintah gagal, baca pesan error pertama, periksa versi PHP dan ekstensi yang dibutuhkan, lalu jalankan kembali perintah setelah memperbaiki penyebabnya.",
            'Dasar Relasi Database' => "Tabel menyimpan data dengan satu jenis entitas. Setiap baris sebaiknya mempunyai primary key yang unik.\n\nForeign key menghubungkan baris pada tabel lain. Contohnya, tabel orders menyimpan user_id yang merujuk ke users.id. Satu pengguna dapat memiliki banyak pesanan, sehingga relasinya disebut one-to-many.\n\nSebelum membuat tabel, tulis contoh data dan identifikasi hubungan antar entitas. Hindari menyimpan daftar nilai berulang dalam satu kolom; gunakan tabel terpisah jika nilai tersebut perlu dicari atau dikelola.\n\nSetelah skema dibuat, uji dengan beberapa data contoh dan pastikan aturan foreign key mencegah relasi yang tidak valid.",
            'Membuat Form Kontak' => "Form kontak memerlukan label yang jelas, validasi di sisi server, dan konfirmasi hasil kepada pengguna.\n\n1. Gunakan input yang sesuai untuk nama, email, nomor telepon, subjek, dan pesan.\n2. Validasi field wajib, format email, serta panjang input di server.\n3. Simpan pesan dengan status awal agar tim dapat menindaklanjutinya.\n4. Tampilkan pesan validasi yang mudah dimengerti ketika data tidak sesuai.\n5. Jika mengarahkan pengguna ke kanal pesan eksternal, encode isi pesan dan jangan menganggap redirect sebagai bukti pesan sudah terkirim.\n\nJangan meminta kata sandi atau data sensitif yang tidak diperlukan pada formulir umum.",
            'Tips Merawat Website' => "Buat jadwal perawatan sederhana dan catat siapa yang bertanggung jawab.\n\n• Perbarui konten layanan, jam operasional, dan informasi kontak.\n• Pasang pembaruan platform dan dependensi setelah memeriksa kompatibilitas.\n• Buat backup berkala dan sesekali uji proses pemulihannya.\n• Periksa tautan rusak, formulir, tampilan mobile, dan performa halaman.\n• Batasi akun admin hanya untuk orang yang memerlukannya dan gunakan kata sandi kuat.\n\nCatatan perawatan yang konsisten membantu tim menemukan perubahan lebih cepat dan mengurangi kejutan ketika terjadi gangguan.",
        ];

        return $articles[$title] ?? $description . "\n\nTentukan kebutuhan dan tujuan pembaca terlebih dahulu. Uraikan topik menjadi beberapa langkah kecil, jelaskan istilah penting, lalu berikan contoh yang bisa dicoba.\n\nAkhiri dengan memeriksa kembali tautan, contoh, dan informasi teknis agar panduan tetap relevan dan mudah diikuti.";
    }

    private static function item(string $title, string $category, string $description, string $price, array $features, array $technologies, ?string $slug = null): array
    {
        return [
            'title' => $title,
            'slug' => $slug ?? Str::slug($title),
            'category' => $category,
            'description' => $description,
            'body' => self::articleBody($title, $description),
            'price' => $price,
            'features' => $features,
            'technologies' => $technologies,
            'read_minutes' => match ($title) {
                'Panduan Lengkap Membuat Website Portfolio dengan Laravel & Tailwind CSS' => 12,
                'Cara Menghubungkan Google Sheet ke Web dengan Google Apps Script' => 8,
                'Dasar Pemrograman JavaScript untuk Pemula: Variable & DOM' => 10,
                'Tips Mengamankan Database MySQL di Server Produksi' => 15,
                default => null,
            },
            'demo_url' => null,
            'image_url' => null,
        ];
    }
}
