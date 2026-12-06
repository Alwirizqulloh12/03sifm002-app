<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        if (Service::count() > 0) {
            return;
        }

        // Harga di bawah hanya contoh. Ubah lewat panel admin sesuai harga toko.
        $items = [
            ['PPF Case Back', 'Case', 'Casing belakang (case back) semua jenis jam', 150000,
                'Perlindungan film transparan untuk bagian belakang jam agar bebas goresan akibat gesekan dengan pergelangan tangan.'],
            ['PPF Mid Case & Lug', 'Case', 'Badan jam dan lug (tanduk jam)', 350000,
                'Melindungi sisi casing dan lug dari baret halus, bagian yang paling sering terkena benturan ringan sehari-hari.'],
            ['PPF Bezel', 'Bezel', 'Bezel logam, keramik, atau aluminium', 250000,
                'Film pelindung presisi untuk bezel agar tetap mengkilap dan terhindar dari goresan.'],
            ['PPF Crystal (Kaca Depan)', 'Crystal', 'Kaca safir, mineral, atau akrilik', 200000,
                'Lapisan anti gores untuk kaca jam tanpa mengurangi kejernihan tampilan dial.'],
            ['PPF Bracelet / Strap Metal', 'Bracelet', 'Bracelet stainless steel, titanium, atau emas', 450000,
                'Pemasangan film pada seluruh link bracelet agar permukaan polish dan brushed tetap terjaga.'],
            ['PPF Clasp & Buckle', 'Clasp', 'Clasp lipat, deployant, dan buckle', 180000,
                'Perlindungan untuk clasp yang sering bergesekan dengan meja dan benda keras.'],
            ['Paket Full Body PPF Jam', 'Paket', 'Seluruh bagian jam (case, bezel, crystal, bracelet)', 1200000,
                'Paket lengkap perlindungan seluruh bagian jam tangan mewah dengan hasil rapi dan nyaris tidak terlihat.'],
            ['Pelepasan & Pemasangan Ulang PPF', 'Perawatan', 'Jam yang sudah terpasang PPF lama', 300000,
                'Layanan melepas film lama dengan aman lalu memasang film baru agar jam tetap terlindungi.'],
        ];

        foreach ($items as [$title, $category, $suitable, $price, $desc]) {
            Service::create([
                'title' => $title,
                'category' => $category,
                'suitable_for' => $suitable,
                'price' => $price,
                'description' => $desc,
            ]);
        }
    }
}
