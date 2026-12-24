<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Database\Seeders\Concerns\GeneratesBookCovers;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class BookCatalogSeeder extends Seeder
{
    use GeneratesBookCovers;

    /**
     * Katalog contoh: 8 kategori, 64 judul, masing-masing dengan sampul.
     *
     * Setiap entri: [judul, penulis, penerbit, tahun, stok].
     */
    private const CATALOG = [
        'teknologi-informasi' => [
            'name' => 'Teknologi Informasi',
            'top' => '#0B1F3A',
            'bottom' => '#06111F',
            'accent' => '#00C8ED',
            'description' => 'Panduan praktis teknologi informasi lengkap dengan contoh kasus dan latihan.',
            'books' => [
                ['Dasar Pemrograman Web Modern', 'Ahmad Wijaya', 'Informatika Press', 2024, 6],
                ['Python untuk Pemula', 'Rina Kartika', 'Andi Publisher', 2023, 8],
                ['Database Relasional Praktis', 'Budi Santoso', 'DJK Publishers', 2022, 5],
                ['Laravel: Membangun Aplikasi Web', 'Fajar Nugroho', 'Elex Media', 2024, 7],
                ['Jaringan Komputer Dasar', 'Siti Rahmawati', 'Informatika Press', 2021, 4],
                ['Keamanan Informasi Modern', 'Arif Prasetyo', 'Mitra Media', 2025, 6],
                ['JavaScript dari Nol', 'Dimas Aditya', 'Andi Publisher', 2023, 9],
                ['Analisis Data dengan Excel', 'Lina Marlina', 'Gramedia', 2022, 10],
            ],
        ],
        'fiksi' => [
            'name' => 'Fiksi',
            'top' => '#4A0E17',
            'bottom' => '#1F070B',
            'accent' => '#ED2939',
            'description' => 'Karya sastra yang menghadirkan kisah, karakter, dan makna yang membekas.',
            'books' => [
                ['Hujan di Ujung Senja', 'Ayu Lestari', 'Gramedia Pustaka Utama', 2024, 5],
                ['Jejak Langit dan Laut', 'Rendra Wibowo', 'Bentang Pustaka', 2023, 4],
                ['Surat yang Tak Pernah Dikirim', 'Nadia Putri', 'GagasMedia', 2022, 6],
                ['Rumah di Atas Bukit', 'Bambang Suryono', 'Gramedia', 2021, 3],
                ['Senja di Pelabuhan Lama', 'Intan Permata', 'Bentang Pustaka', 2025, 5],
                ['Langit Keenam', 'Citra Ayu', 'Mizan Pustaka', 2023, 7],
                ['Kisah Dua Kota', 'Farhan Maulana', 'GagasMedia', 2020, 4],
                ['Daun Terakhir', 'Sri Wahyuni', 'Gramedia', 2024, 6],
            ],
        ],
        'non-fiksi' => [
            'name' => 'Non-Fiksi',
            'top' => '#0B3B33',
            'bottom' => '#041C18',
            'accent' => '#34D399',
            'description' => 'Wawasan dan gagasan penting untuk mengembangkan pengetahuan serta kemampuan diri.',
            'books' => [
                ['Berpikir Kritis di Era Informasi', 'Prof. Dr. Haryanto', 'Gramedia', 2024, 5],
                ['Komunikasi Efektif di Tempat Kerja', 'Dewi Anggraini', 'Elex Media', 2023, 8],
                ['Manajemen Waktu untuk Pelajar', 'Ryan Kurniawan', 'Andi Publisher', 2022, 10],
                ['Psikologi Belajar', 'Dr. Maya Sari', 'Kencana', 2021, 4],
                ['Literasi Media dan Informasi', 'Nugroho Adi', 'Pustaka Pelajar', 2025, 6],
                ['Etika dalam Kehidupan Modern', 'Ahmad Fuad', 'Mizan Pustaka', 2023, 5],
                ['Menulis dengan Jelas', 'Eka Susanti', 'Gramedia', 2022, 7],
                ['Kecerdasan Emosional', 'Dr. Andri Setiawan', 'Kencana', 2024, 6],
            ],
        ],
        'pendidikan' => [
            'name' => 'Pendidikan',
            'top' => '#1B1B4B',
            'bottom' => '#090923',
            'accent' => '#818CF8',
            'description' => 'Materi pembelajaran sistematis sesuai kurikulum dan kebutuhan siswa.',
            'books' => [
                ['Matematika SMA Kelas X', 'Tim Kemendikbud', 'Erlangga', 2024, 12],
                ['Fisika untuk SMA Kelas XI', 'Dr. Slamet Riyadi', 'Erlangga', 2023, 10],
                ['Kimia Dasar dan Terapan', 'Lili Indrawati', 'Gramedia', 2022, 8],
                ['Biologi SMA Kelas XII', 'Prof. Dr. Suharto', 'Erlangga', 2024, 9],
                ['Bahasa Indonesia untuk SMA', 'Siti Aminah', 'Yudhistira', 2023, 11],
                ['Sejarah Indonesia SMA', 'Bambang Wibowo', 'Erlangga', 2021, 7],
                ['English for High School', 'Linda Wijaya', 'Yudhistira', 2025, 10],
                ['Panduan Belajar Efektif', 'Tim Pusat Kajian', 'Gramedia', 2024, 8],
            ],
        ],
        'bisnis-ekonomi' => [
            'name' => 'Bisnis & Ekonomi',
            'top' => '#1F2937',
            'bottom' => '#0B1220',
            'accent' => '#FBBF24',
            'description' => 'Panduan praktis memahami dunia usaha, manajemen, dan ekonomi sehari-hari.',
            'books' => [
                ['Dasar-Dasar Manajemen', 'Prof. Dr. Sopian', 'Gramedia', 2023, 6],
                ['Kewirausahaan untuk Pemula', 'Dedi Sumarsono', 'Andi Publisher', 2024, 9],
                ['Akuntansi Dasar', 'Dra. Sri Handayani', 'Erlangga', 2022, 7],
                ['Pemasaran Digital Modern', 'Rizky Pratama', 'Elex Media', 2025, 8],
                ['Ekonomi Mikro Praktis', 'Dr. Hadi Susilo', 'Kencana', 2021, 5],
                ['Strategi Branding UMKM', 'Nina Kusuma', 'Gramedia', 2024, 6],
                ['Manajemen Keuangan Perusahaan', 'Andi Wijaya', 'Salemba Empat', 2023, 4],
                ['Bisnis Online dari Rumah', 'Tiara Ramadhani', 'GagasMedia', 2025, 10],
            ],
        ],
        'sejarah-budaya' => [
            'name' => 'Sejarah & Budaya',
            'top' => '#3B2412',
            'bottom' => '#170E06',
            'accent' => '#F59E0B',
            'description' => 'Menggali jejak sejarah dan kekayaan budaya Nusantara dengan bahasa yang mudah dipahami.',
            'books' => [
                ['Sejarah Indonesia Modern', 'Prof. Dr. Taufik Abdullah', 'Gramedia', 2024, 5],
                ['Budaya Jawa dalam Kehidupan', 'Dr. Sri Mulyani', 'Pustaka Pelajar', 2022, 4],
                ['Peradaban Dunia Kuno', 'Ahmad Rofiq', 'Mizan Pustaka', 2023, 6],
                ['Jejak Kolonial di Nusantara', 'Dr. Bambang Purwanto', 'Gramedia', 2021, 3],
                ['Seni dan Estetika Tradisional', 'I Wayan Sudarma', 'ISI Press', 2024, 5],
                ['Bahasa dan Sastra Daerah', 'Dr. Ni Luh Sari', 'Pustaka Pelajar', 2025, 4],
                ['Pahlawan Nasional Indonesia', 'Tim Sejarah', 'Erlangga', 2023, 8],
                ['Tradisi Lisan Nusantara', 'Dr. Agus Sunyoto', 'Mizan', 2022, 4],
            ],
        ],
        'sains-alam' => [
            'name' => 'Sains & Alam',
            'top' => '#083344',
            'bottom' => '#021720',
            'accent' => '#22D3EE',
            'description' => 'Penjelasan ilmiah tentang alam semesta, proses alam, dan metode berpikir ilmiah.',
            'books' => [
                ['Pengantar Ilmu Fisika', 'Prof. Dr. Atmanto', 'Erlangga', 2024, 7],
                ['Kimia Organik Dasar', 'Dr. Yuniarti', 'Gramedia', 2023, 5],
                ['Biologi Sel dan Genetika', 'Dr. Ratna Dewi', 'Kencana', 2025, 6],
                ['Matematika Diskrit', 'Dr. Edi Winarko', 'Andi Publisher', 2022, 4],
                ['Alam Semesta dan Astronomi', 'Rizky Maulana', 'Mizan Pustaka', 2024, 8],
                ['Lingkungan Hidup dan Keberlanjutan', 'Dr. Siti Nurhayati', 'Pustaka Pelajar', 2023, 7],
                ['Dasar Geologi Indonesia', 'Dr. Harianto', 'Gramedia', 2021, 4],
                ['Statistik untuk Penelitian', 'Prof. Dr. Imam Suyitno', 'Erlangga', 2025, 6],
            ],
        ],
        'kesehatan' => [
            'name' => 'Kesehatan',
            'top' => '#2E1065',
            'bottom' => '#130729',
            'accent' => '#C084FC',
            'description' => 'Informasi kesehatan tepercaya untuk membantu pembaca menjaga tubuh dan pikiran.',
            'books' => [
                ['Gizi Seimbang untuk Keluarga', 'Dr. Ani Wulandari', 'Gramedia', 2024, 8],
                ['Dasar-Dasar Keperawatan', 'Dr. Rina Puspita', 'Kencana', 2023, 6],
                ['Kesehatan Mental Remaja', 'Ps. Andini Pratiwi', 'Mizan Pustaka', 2025, 7],
                ['Olahraga dan Kebugaran', 'Dr. Bagus Helmanto', 'Andi Publisher', 2022, 9],
                ['Pencegahan Penyakit Menular', 'Dr. Vina Anggraini', 'Kencana', 2024, 6],
                ['Farmakologi Dasar', 'Dr. Yusuf Mahendra', 'Gramedia', 2021, 4],
                ['Pola Hidup Sehat', 'Tim Kesehatan', 'Elex Media', 2023, 10],
                ['Anatomi Tubuh Manusia', 'Prof. Dr. Soedjono', 'Erlangga', 2022, 5],
            ],
        ],
        'olahraga-rekreasi' => [
            'name' => 'Olahraga & Rekreasi',
            'top' => '#7C2D12',
            'bottom' => '#2A1006',
            'accent' => '#FB923C',
            'description' => 'Panduan praktis olahraga dan rekreasi untuk membangun kebugaran serta keterampilan.',
            'books' => [
                ['Panduan Lari untuk Pemula', 'Andi Setiawan', 'Andi Publisher', 2024, 8],
                ['Sepak Bola: Taktik dan Strategi', 'Coach Rizky', 'Gramedia', 2023, 6],
                ['Bulutangkis Teknik Dasar', 'Dr. Hendra Wijaya', 'Kencana', 2022, 7],
                ['Yoga untuk Kesehatan', 'Dewi Larasati', 'Mizan Pustaka', 2025, 9],
                ['Renang Gaya Bebas', 'Bambang Susilo', 'Andi Publisher', 2021, 5],
                ['Kebugaran Jasmani di Rumah', 'Fitra Ramadhan', 'Elex Media', 2024, 10],
                ['Biliar dan Snooker Dasar', 'Ardi Nugroho', 'Gramedia', 2023, 4],
                ['Mendaki Gunung Aman', 'Tim Petualang', 'Bentang Pustaka', 2025, 6],
                ['Basket: Dasar Permainan', 'Rony Prasetyo', 'Erlangga', 2022, 7],
                ['Rekreasi Alam dan Camping', 'Lina Susanti', 'GagasMedia', 2024, 8],
            ],
        ],
        'manga-anime' => [
            'name' => 'Manga & Anime',
            'top' => '#312E81',
            'bottom' => '#0F0E2B',
            'accent' => '#F43F5E',
            'description' => 'Koleksi manga dan anime populer bagi penggemar komik serta animasi Jepang.',
            'books' => [
                ['Boruto: Naruto Next Generations Jilid 1', 'Mikio Ikemoto & Masashi Kishimoto', 'Shueisha', 2024, 8],
                ['Boruto: Naruto Next Generations Jilid 2', 'Mikio Ikemoto & Masashi Kishimoto', 'Shueisha', 2024, 7],
                ['Naruto Jilid 1', 'Masashi Kishimoto', 'Shueisha', 2023, 9],
                ['One Piece Jilid 100', 'Eiichiro Oda', 'Shueisha', 2024, 6],
                ['Attack on Titan', 'Hajime Isayama', 'Kodansha', 2023, 5],
                ['Demon Slayer: Kimetsu no Yaiba', 'Koyoharu Gotouge', 'Shueisha', 2024, 8],
                ['Jujutsu Kaisen', 'Gege Akutami', 'Shueisha', 2025, 7],
                ['My Hero Academia', 'Kohei Horikoshi', 'Shueisha', 2023, 6],
                ['Dragon Ball Super', 'Akira Toriyama', 'Shueisha', 2022, 5],
                ['Fullmetal Alchemist: Brotherhood', 'Hiromu Arakawa', 'Square Enix', 2024, 6],
            ],
        ],
    ];

    public function run(): void
    {
        $counter = 10001;

        foreach (self::CATALOG as $slug => $meta) {
            $category = Category::firstOrCreate(
                ['slug' => $slug],
                ['name' => $meta['name']],
            );

            foreach ($meta['books'] as [$title, $author, $publisher, $year, $stock]) {
                $isbn = sprintf('978-602-%05d-%d', $counter, $counter % 10);

                Book::firstOrCreate(
                    ['isbn' => $isbn],
                    [
                        'category_id' => $category->id,
                        'title' => $title,
                        'author' => $author,
                        'publisher' => $publisher,
                        'year' => $year,
                        'stock' => $stock,
                        'description' => $title . ' — ' . $meta['description'],
                    ],
                );

                $counter++;
            }
        }

        // Pastikan semua buku (termasuk data lama) memiliki sampul yang tersedia.
        foreach (Book::with('category')->get() as $book) {
            if ($book->cover && Storage::disk('public')->exists($book->cover)) {
                continue;
            }

            $meta = self::CATALOG[$book->category->slug ?? ''] ?? self::CATALOG['non-fiksi'];

            $cover = $this->generateCover(
                $book->isbn,
                $book->title,
                $book->author,
                $book->publisher,
                (int) $book->year,
                $book->category->name ?? $meta['name'],
                $meta['top'],
                $meta['bottom'],
                $meta['accent'],
            );

            if ($cover !== null) {
                $book->update(['cover' => $cover]);
            }
        }
    }
}
