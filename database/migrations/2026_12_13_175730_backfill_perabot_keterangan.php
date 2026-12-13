<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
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

        foreach ($keteranganPerabot as $namaPerabot => $keterangan) {
            DB::table('perabots')
                ->where('nama_perabot', $namaPerabot)
                ->where(function (Builder $query) {
                    $query->whereNull('keterangan')->orWhere('keterangan', '');
                })
                ->update(['keterangan' => $keterangan]);
        }
    }

    /**
     * Reverse the migrations.
     * Existing and subsequently edited descriptions are intentionally preserved.
     */
    public function down(): void {}
};
