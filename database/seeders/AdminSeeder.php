<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Perabot;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@perabot.local'],
            ['name' => 'Administrator', 'password' => Hash::make('admin123')]
        );
        CompanyProfile::updateOrCreate(['id' => 1], [
            'nama_perusahaan' => 'Sarris Perabot',
            'deskripsi' => 'Menjual perabot rumah tangga berkualitas untuk melengkapi hunian nyaman.',
            'alamat' => 'Jl. Contoh Alamat No. 1',
            'telepon' => '081234567890',
            'email' => 'info@sarrisperabot.local',
        ]);
        $perabot = [
            [
                'nama_perabot' => 'Kursi Kayu Jati',
                'bahan' => 'Kayu Jati',
                'ukuran' => '45 x 45 x 90 cm',
                'harga' => 1250000,
                'gambar' => 'images/Kayu Jati 45 x 45 x 90 cm.jpeg',
            ],
            [
                'nama_perabot' => 'Kabinet Dapur Modular',
                'bahan' => 'Multipleks dan HPL',
                'ukuran' => '240 x 60 x 220 cm',
                'harga' => 18500000,
                'gambar' => 'images/Kabinet Dapur Modular.jpeg',
            ],
            [
                'nama_perabot' => 'Kabinet Dapur Atas',
                'bahan' => 'Multipleks dan HPL',
                'ukuran' => '120 x 35 x 70 cm',
                'harga' => 3250000,
                'gambar' => 'images/Kabinet Dapur Atas.jpeg',
            ],
            [
                'nama_perabot' => 'Kabinet Dapur Bawah dengan Sink',
                'bahan' => 'Multipleks, HPL, dan stainless steel',
                'ukuran' => '120 x 60 x 85 cm',
                'harga' => 4750000,
                'gambar' => 'images/Kabinet Dapur Bawah dengan Sink.jpeg',
            ],
            [
                'nama_perabot' => 'Meja Countertop Dapur',
                'bahan' => 'Granit dan multipleks',
                'ukuran' => '180 x 60 x 3 cm',
                'harga' => 2800000,
                'gambar' => 'images/Meja Countertop Dapur.jpeg',
            ],
            [
                'nama_perabot' => 'Lemari Pantry Dapur',
                'bahan' => 'Kayu olahan dan HPL',
                'ukuran' => '80 x 40 x 180 cm',
                'harga' => 3900000,
                'gambar' => 'images/Lemari Pantry Dapur.jpeg',
            ],
            [
                'nama_perabot' => 'Meja Makan Minimalis 4 Kursi',
                'bahan' => 'Kayu Jati Belanda',
                'ukuran' => '120 x 75 x 75 cm',
                'harga' => 4250000,
                'gambar' => 'images/Meja Makan Minimalis 4 Kursi.jpeg',
            ],
            [
                'nama_perabot' => 'Kursi Makan Minimalis',
                'bahan' => 'Kayu jati dan kain',
                'ukuran' => '45 x 48 x 85 cm',
                'harga' => 675000,
                'gambar' => 'images/Kursi Makan Minimalis.jpeg',
            ],
            [
                'nama_perabot' => 'Buffet Ruang Makan',
                'bahan' => 'Kayu mahoni',
                'ukuran' => '120 x 40 x 85 cm',
                'harga' => 3250000,
                'gambar' => 'images/Buffet Ruang Makan.jpeg',
            ],
            [
                'nama_perabot' => 'Tempat Tidur Minimalis Queen',
                'bahan' => 'Kayu solid',
                'ukuran' => '160 x 200 x 100 cm',
                'harga' => 4800000,
                'gambar' => 'images/Tempat Tidur Minimalis Queen.jpeg',
            ],
            [
                'nama_perabot' => 'Lemari Pakaian 2 Pintu',
                'bahan' => 'Kayu olahan dan HPL',
                'ukuran' => '120 x 55 x 200 cm',
                'harga' => 3900000,
                'gambar' => 'images/Lemari Pakaian 2 Pintu.jpeg',
            ],
            [
                'nama_perabot' => 'Nakas Samping Tempat Tidur',
                'bahan' => 'Kayu mahoni',
                'ukuran' => '45 x 40 x 50 cm',
                'harga' => 650000,
                'gambar' => 'images/Nakas Samping Tempat Tidur.jpeg',
            ],
            [
                'nama_perabot' => 'Meja Rias Minimalis',
                'bahan' => 'Kayu olahan dan cermin',
                'ukuran' => '90 x 40 x 150 cm',
                'harga' => 2100000,
                'gambar' => 'images/Meja Rias Minimalis.jpeg',
            ],
            [
                'nama_perabot' => 'Sofa Ruang Tamu 3 Dudukan',
                'bahan' => 'Kayu solid dan kain',
                'ukuran' => '200 x 85 x 80 cm',
                'harga' => 7800000,
                'gambar' => 'images/Sofa Ruang Tamu 3 Dudukan.jpeg',
            ],
            [
                'nama_perabot' => 'Kursi Santai Ruang Tamu',
                'bahan' => 'Kayu solid dan kain',
                'ukuran' => '75 x 80 x 85 cm',
                'harga' => 2850000,
                'gambar' => 'images/Kursi Santai Ruang Tamu.jpeg',
            ],
            [
                'nama_perabot' => 'Meja Tamu Minimalis',
                'bahan' => 'Kayu mahoni',
                'ukuran' => '100 x 55 x 42 cm',
                'harga' => 1650000,
                'gambar' => 'images/Meja Tamu Minimalis.jpeg',
            ],
            [
                'nama_perabot' => 'Meja TV Minimalis',
                'bahan' => 'Kayu olahan dan HPL',
                'ukuran' => '160 x 40 x 55 cm',
                'harga' => 2950000,
                'gambar' => 'images/Meja TV Minimalis.jpeg',
            ],
            [
                'nama_perabot' => 'Lemari Pajangan Ruang Tamu',
                'bahan' => 'Kayu mahoni dan kaca',
                'ukuran' => '90 x 40 x 180 cm',
                'harga' => 5200000,
                'gambar' => 'images/Lemari Pajangan Ruang Tamu.jpeg',
            ],
            [
                'nama_perabot' => 'Meja Samping Sofa',
                'bahan' => 'Kayu jati',
                'ukuran' => '45 x 45 x 50 cm',
                'harga' => 875000,
                'gambar' => 'images/Meja Samping Sofa.jpeg',
            ],
            [
                'nama_perabot' => 'Rak Buku Ruang Tamu',
                'bahan' => 'Kayu olahan dan HPL',
                'ukuran' => '80 x 30 x 160 cm',
                'harga' => 2250000,
                'gambar' => 'images/Rak Buku Ruang Tamu.jpeg',
            ],
        ];

        $keteranganPerabot = [
            'Kursi Kayu Jati' => 'Digunakan sebagai tempat duduk di ruang makan atau ruang keluarga. Model kayu yang sederhana mudah dipadukan dengan berbagai gaya interior. Kayu jati dikenal kuat dan memiliki serat alami yang khas.',
            'Kabinet Dapur Modular' => 'Membantu menyimpan peralatan dan kebutuhan dapur dalam satu rangkaian kabinet. Desain modular memberi tampilan dapur yang rapi dan teratur. Multipleks menjadi bahan dasar, sedangkan lapisan HPL membantu memberi permukaan yang mudah dibersihkan.',
            'Kabinet Dapur Atas' => 'Digunakan untuk menyimpan perlengkapan dapur agar mudah dijangkau dan meja kerja tetap rapi. Model kabinet dinding memanfaatkan ruang vertikal dengan tampilan minimalis. Multipleks dan lapisan HPL membuat permukaannya praktis dibersihkan.',
            'Kabinet Dapur Bawah dengan Sink' => 'Menggabungkan ruang penyimpanan bawah meja dengan area sink untuk membantu aktivitas mencuci di dapur. Desainnya menyatukan fungsi kerja dan penyimpanan. Multipleks berlapis HPL dipadukan dengan sink stainless steel yang praktis dibersihkan.',
            'Meja Countertop Dapur' => 'Digunakan sebagai permukaan kerja untuk menyiapkan bahan dan perlengkapan memasak. Model meja yang ringkas melengkapi area kabinet dapur. Granit memberi tampilan permukaan batu yang khas, sementara multipleks menjadi bagian dasar.',
            'Lemari Pantry Dapur' => 'Menyediakan ruang untuk menyimpan bahan makanan kering dan perlengkapan dapur. Bentuk lemari vertikal membantu memanfaatkan ruang secara efisien. Bahan kayu olahan dengan lapisan HPL memberi tampilan rapi dan mudah dirawat.',
            'Meja Makan Minimalis 4 Kursi' => 'Digunakan untuk menikmati hidangan dan berkumpul bersama keluarga. Desain minimalisnya cocok untuk ruang makan dengan penataan sederhana. Kayu jati Belanda menampilkan serat kayu alami; nama produk menunjukkan paket untuk empat kursi.',
            'Kursi Makan Minimalis' => 'Menjadi tempat duduk saat makan atau berkumpul di ruang makan. Model minimalis mudah dipadukan dengan meja makan bergaya sederhana. Rangka kayu jati memberi karakter serat kayu, sementara kain menambah sentuhan lembut pada tampilannya.',
            'Buffet Ruang Makan' => 'Membantu menyimpan perlengkapan makan dan menyajikan barang di ruang makan. Bentuk buffet yang memanjang memberi area penyimpanan sekaligus permukaan untuk meletakkan barang. Kayu mahoni memiliki warna dan serat alami yang memberi kesan hangat.',
            'Tempat Tidur Minimalis Queen' => 'Digunakan sebagai rangka tempat tidur untuk kamar tidur berukuran queen. Desain minimalis membantu menciptakan tampilan kamar yang rapi dan tenang. Bahan kayu solid memberi struktur yang kokoh; ukuran kasur yang sesuai dapat dikonfirmasi sebelum pemesanan.',
            'Lemari Pakaian 2 Pintu' => 'Digunakan untuk menyimpan dan merapikan pakaian di kamar tidur. Model dua pintu memberi akses ke ruang penyimpanan dalam satu lemari. Kayu olahan berlapis HPL menghadirkan tampilan rapi dan permukaan yang mudah dibersihkan.',
            'Nakas Samping Tempat Tidur' => 'Diletakkan di samping tempat tidur untuk menyimpan atau meletakkan barang yang sering digunakan. Bentuknya ringkas sehingga tidak memakan banyak ruang. Kayu mahoni menampilkan serat alami dan nuansa hangat.',
            'Meja Rias Minimalis' => 'Mendukung aktivitas merias diri dan menyimpan perlengkapan rias. Desain minimalis dilengkapi cermin agar mudah digunakan sehari-hari. Kayu olahan menjadi bagian meja, sementara cermin membantu kebutuhan berdandan.',
            'Sofa Ruang Tamu 3 Dudukan' => 'Digunakan sebagai tempat duduk untuk bersantai atau menerima tamu di ruang keluarga. Model tiga dudukan menyediakan area duduk untuk beberapa orang. Rangka kayu solid dipadukan dengan kain sebagai pelapis; warna dan jenis kain dapat dikonfirmasi sebelum pemesanan.',
            'Kursi Santai Ruang Tamu' => 'Menjadi tempat duduk untuk membaca atau bersantai di ruang tamu. Model kursi individual mudah ditempatkan sebagai pelengkap sofa. Rangka kayu solid dipadukan dengan kain yang memberi sentuhan tekstil pada desainnya.',
            'Meja Tamu Minimalis' => 'Digunakan untuk meletakkan minuman, buku, atau barang kecil di area duduk. Model minimalis membantu ruang tamu tetap terasa rapi. Kayu mahoni menampilkan warna dan serat alami yang hangat.',
            'Meja TV Minimalis' => 'Menjadi tempat meletakkan televisi dan membantu merapikan perangkat hiburan di ruang keluarga. Desain minimalis menyediakan permukaan meja dengan tampilan sederhana. Kayu olahan berlapis HPL memiliki permukaan praktis untuk dibersihkan.',
            'Lemari Pajangan Ruang Tamu' => 'Digunakan untuk menyimpan dan memajang koleksi atau dekorasi di ruang tamu. Perpaduan lemari dan kaca membantu barang pajangan terlihat sekaligus tersimpan rapi. Kayu mahoni memberi tampilan hangat, sedangkan kaca menambah kesan ringan.',
            'Meja Samping Sofa' => 'Ditempatkan di samping sofa untuk meletakkan minuman, buku, atau barang kecil. Bentuknya ringkas dan cocok sebagai pelengkap area duduk. Kayu jati dikenal kuat dan memiliki serat alami yang khas.',
            'Rak Buku Ruang Tamu' => 'Membantu menyimpan dan menata buku atau koleksi di ruang tamu. Bentuk rak vertikal memanfaatkan ruang ke atas agar koleksi lebih tertata. Kayu olahan berlapis HPL memberi tampilan rapi dan mudah dibersihkan.',
        ];

        foreach ($perabot as $index => $item) {
            $perabot[$index]['keterangan'] = $keteranganPerabot[$item['nama_perabot']];
        }

        $namaPerabotLama = [
            'Kitchen Set Lengkap 240 cm' => 'Kabinet Dapur Modular',
            'Kitchen Set Kabinet Atas' => 'Kabinet Dapur Atas',
            'Kitchen Set Kabinet Bawah dengan Sink' => 'Kabinet Dapur Bawah dengan Sink',
            'Meja Countertop Kitchen Set' => 'Meja Countertop Dapur',
        ];

        foreach ($namaPerabotLama as $namaLama => $namaBaru) {
            Perabot::where('nama_perabot', $namaLama)->update(['nama_perabot' => $namaBaru]);
        }

        foreach ($perabot as $item) {
            Perabot::firstOrCreate(['nama_perabot' => $item['nama_perabot']], $item);
        }

        $articles = [
            [
                'judul' => 'Tips Memilih Perabot Rumah',
                'slug' => 'tips-memilih-perabot-rumah',
                'ringkasan' => 'Panduan singkat memilih perabot sesuai kebutuhan dan ruangan.',
                'isi' => 'Pilih perabot yang sesuai ukuran ruangan, memiliki bahan berkualitas, dan mudah dirawat.',
                'aktif' => true,
            ],
            [
                'judul' => 'Cara Menentukan Ukuran Kitchen Set',
                'slug' => 'cara-menentukan-ukuran-kitchen-set',
                'ringkasan' => 'Kenali ukuran dapur dan alur kerja sebelum memilih kitchen set.',
                'isi' => 'Ukur panjang dinding, tinggi plafon, posisi jendela, pintu, air, dan listrik. Sisakan ruang kerja yang cukup di antara area memasak, mencuci, dan menyimpan bahan.',
                'aktif' => true,
            ],
            [
                'judul' => 'Memilih Bahan Kitchen Set yang Mudah Dirawat',
                'slug' => 'memilih-bahan-kitchen-set-mudah-dirawat',
                'ringkasan' => 'Pertimbangkan bahan kabinet dan lapisan permukaan untuk area dapur.',
                'isi' => 'Pilih material kabinet yang sesuai kondisi dapur dan pastikan permukaannya mudah dibersihkan. Jaga area tetap kering dan segera bersihkan tumpahan agar perabot lebih awet.',
                'aktif' => true,
            ],
            [
                'judul' => 'Menata Ruang Tamu agar Terasa Lebih Luas',
                'slug' => 'menata-ruang-tamu-terasa-lebih-luas',
                'ringkasan' => 'Penempatan sofa dan meja yang tepat dapat membuat ruang terasa lapang.',
                'isi' => 'Sesuaikan ukuran sofa dengan luas ruangan, jaga jalur berjalan tetap terbuka, dan gunakan meja dengan bentuk sederhana agar ruang tamu terasa lebih lega.',
                'aktif' => true,
            ],
            [
                'judul' => 'Mengenal Perbedaan Kayu Jati dan Mahoni',
                'slug' => 'perbedaan-kayu-jati-dan-mahoni',
                'ringkasan' => 'Pelajari karakter umum dua jenis kayu yang sering digunakan untuk perabot.',
                'isi' => 'Kayu jati dan mahoni memiliki tampilan serta karakter berbeda. Pertimbangkan gaya ruangan, anggaran, dan perawatan yang diinginkan sebelum memilih.',
                'aktif' => true,
            ],
            [
                'judul' => 'Tips Merawat Sofa agar Tetap Nyaman',
                'slug' => 'tips-merawat-sofa-tetap-nyaman',
                'ringkasan' => 'Perawatan rutin membantu menjaga kebersihan dan kenyamanan sofa.',
                'isi' => 'Bersihkan debu secara berkala, gunakan pembersih yang sesuai bahan pelapis, dan hindari paparan matahari langsung dalam waktu lama.',
                'aktif' => true,
            ],
            [
                'judul' => 'Inspirasi Warna Natural untuk Interior Rumah',
                'slug' => 'inspirasi-warna-natural-interior-rumah',
                'ringkasan' => 'Warna natural memberi suasana hangat dan mudah dipadukan.',
                'isi' => 'Padukan warna kayu dengan warna netral dan pencahayaan yang cukup. Gunakan aksen seperlunya agar ruangan tetap terasa seimbang.',
                'aktif' => true,
            ],
        ];

        foreach ($articles as $article) {
            Article::firstOrCreate(['slug' => $article['slug']], $article);
        }

        $inspirasiRuangan = [
            [
                'judul' => 'Contoh Ruang Keluarga',
                'keterangan' => 'Inspirasi ruang keluarga yang nyaman untuk berkumpul dan bersantai.',
                'gambar' => 'images/ruang tamu.jpeg',
                'perabot' => [
                    'Sofa Ruang Tamu 3 Dudukan',
                    'Meja Tamu Minimalis',
                    'Meja TV Minimalis',
                    'Meja Samping Sofa',
                    'Rak Buku Ruang Tamu',
                ],
            ],
            [
                'judul' => 'Inspirasi Ruang Tamu',
                'keterangan' => 'Penataan ruang tamu yang hangat untuk menyambut keluarga dan kerabat.',
                'gambar' => 'images/ruangtamu.jpeg',
                'perabot' => [
                    'Sofa Ruang Tamu 3 Dudukan',
                    'Kursi Santai Ruang Tamu',
                    'Meja Tamu Minimalis',
                    'Lemari Pajangan Ruang Tamu',
                ],
            ],
            [
                'judul' => 'Inspirasi Kamar Tidur',
                'keterangan' => 'Pilihan perabot untuk kamar tidur yang rapi dan menenangkan.',
                'gambar' => 'images/ruang tidur.jpeg',
                'perabot' => [
                    'Tempat Tidur Minimalis Queen',
                    'Lemari Pakaian 2 Pintu',
                    'Nakas Samping Tempat Tidur',
                    'Meja Rias Minimalis',
                ],
            ],
            [
                'judul' => 'Inspirasi Ruang Makan',
                'keterangan' => 'Ruang makan yang fungsional untuk menikmati waktu bersama.',
                'gambar' => 'images/ruang makan.jpeg',
                'perabot' => [
                    'Meja Makan Minimalis 4 Kursi',
                    'Kursi Makan Minimalis',
                    'Buffet Ruang Makan',
                ],
            ],
            [
                'judul' => 'Inspirasi Dapur',
                'keterangan' => 'Susunan kabinet dan tempat penyimpanan untuk dapur yang tertata.',
                'gambar' => 'images/dapur.jpeg',
                'perabot' => [
                    'Kabinet Dapur Modular',
                    'Kabinet Dapur Atas',
                    'Kabinet Dapur Bawah dengan Sink',
                    'Meja Countertop Dapur',
                    'Lemari Pantry Dapur',
                ],
            ],
        ];

        foreach ($inspirasiRuangan as $ruang) {
            $gallery = Gallery::updateOrCreate(
                ['judul' => $ruang['judul']],
                [
                    'keterangan' => $ruang['keterangan'],
                    'gambar' => $ruang['gambar'],
                ]
            );
            $perabotIds = Perabot::query()
                ->whereIn('nama_perabot', $ruang['perabot'])
                ->pluck('id');

            $gallery->perabot()->syncWithoutDetaching($perabotIds);
        }
    }
}
