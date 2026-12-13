<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const PERABOT_IMAGES = [
        'Kursi Kayu Jati' => ['perabot-placeholder.svg', 'images/Kayu Jati 45 x 45 x 90 cm.jpeg'],
        'Kabinet Dapur Modular' => ['perabot-placeholder-kitchen.svg', 'images/Kabinet Dapur Modular.jpeg'],
        'Kabinet Dapur Atas' => ['perabot-placeholder-kitchen.svg', 'images/Kabinet Dapur Atas.jpeg'],
        'Kabinet Dapur Bawah dengan Sink' => ['perabot-placeholder-kitchen.svg', 'images/Kabinet Dapur Bawah dengan Sink.jpeg'],
        'Meja Countertop Dapur' => ['perabot-placeholder-kitchen.svg', 'images/Meja Countertop Dapur.jpeg'],
        'Lemari Pantry Dapur' => ['perabot-placeholder-kitchen.svg', 'images/Lemari Pantry Dapur.jpeg'],
        'Meja Makan Minimalis 4 Kursi' => ['perabot-placeholder-kitchen.svg', 'images/Meja Makan Minimalis 4 Kursi.jpeg'],
        'Kursi Makan Minimalis' => ['perabot-placeholder-kitchen.svg', 'images/Kursi Makan Minimalis.jpeg'],
        'Buffet Ruang Makan' => ['perabot-placeholder-living.svg', 'images/Buffet Ruang Makan.jpeg'],
        'Tempat Tidur Minimalis Queen' => ['perabot-placeholder-bedroom.svg', 'images/Tempat Tidur Minimalis Queen.jpeg'],
        'Lemari Pakaian 2 Pintu' => ['perabot-placeholder-bedroom.svg', 'images/Lemari Pakaian 2 Pintu.jpeg'],
        'Nakas Samping Tempat Tidur' => ['perabot-placeholder-bedroom.svg', 'images/Nakas Samping Tempat Tidur.jpeg'],
        'Meja Rias Minimalis' => ['perabot-placeholder-bedroom.svg', 'images/Meja Rias Minimalis.jpeg'],
        'Sofa Ruang Tamu 3 Dudukan' => ['perabot-placeholder-living.svg', 'images/Sofa Ruang Tamu 3 Dudukan.jpeg'],
        'Kursi Santai Ruang Tamu' => ['perabot-placeholder-living.svg', 'images/Kursi Santai Ruang Tamu.jpeg'],
        'Meja Tamu Minimalis' => ['perabot-placeholder-living.svg', 'images/Meja Tamu Minimalis.jpeg'],
        'Meja TV Minimalis' => ['perabot-placeholder-living.svg', 'images/Meja TV Minimalis.jpeg'],
        'Lemari Pajangan Ruang Tamu' => ['perabot-placeholder-living.svg', 'images/Lemari Pajangan Ruang Tamu.jpeg'],
        'Meja Samping Sofa' => ['perabot-placeholder-living.svg', 'images/Meja Samping Sofa.jpeg'],
        'Rak Buku Ruang Tamu' => ['perabot-placeholder-living.svg', 'images/Rak Buku Ruang Tamu.jpeg'],
    ];

    private const PERABOT_FALLBACKS = [
        'perabot-placeholder.svg' => 'images/Kayu Jati 45 x 45 x 90 cm.jpeg',
        'perabot-placeholder-kitchen.svg' => 'images/Kabinet Dapur Modular.jpeg',
        'perabot-placeholder-bedroom.svg' => 'images/Tempat Tidur Minimalis Queen.jpeg',
        'perabot-placeholder-living.svg' => 'images/Sofa Ruang Tamu 3 Dudukan.jpeg',
    ];

    private const GALLERY_IMAGES = [
        'inspirasi-ruang-keluarga.svg' => 'images/ruang tamu.jpeg',
        'inspirasi-ruang-tamu.svg' => 'images/ruangtamu.jpeg',
        'inspirasi-kamar-tidur.svg' => 'images/ruang tidur.jpeg',
        'inspirasi-ruang-makan.svg' => 'images/ruang makan.jpeg',
        'inspirasi-dapur.svg' => 'images/dapur.jpeg',
        'galeri-placeholder.svg' => 'images/ruang tamu.jpeg',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach (self::PERABOT_IMAGES as $namaPerabot => [$placeholder, $gambar]) {
            DB::table('perabots')
                ->where('nama_perabot', $namaPerabot)
                ->where('gambar', $placeholder)
                ->update(['gambar' => $gambar]);
        }

        foreach (self::PERABOT_FALLBACKS as $placeholder => $gambar) {
            DB::table('perabots')
                ->where('gambar', $placeholder)
                ->update(['gambar' => $gambar]);
        }

        foreach (self::GALLERY_IMAGES as $placeholder => $gambar) {
            DB::table('galleries')
                ->where('gambar', $placeholder)
                ->update(['gambar' => $gambar]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (self::PERABOT_IMAGES as $namaPerabot => [$placeholder, $gambar]) {
            DB::table('perabots')
                ->where('nama_perabot', $namaPerabot)
                ->where('gambar', $gambar)
                ->update(['gambar' => $placeholder]);
        }

        foreach (self::PERABOT_FALLBACKS as $placeholder => $gambar) {
            DB::table('perabots')
                ->where('gambar', $gambar)
                ->whereNotIn('nama_perabot', array_keys(self::PERABOT_IMAGES))
                ->update(['gambar' => $placeholder]);
        }

        foreach (self::GALLERY_IMAGES as $placeholder => $gambar) {
            DB::table('galleries')
                ->where('gambar', $gambar)
                ->update(['gambar' => $placeholder]);
        }
    }
};
