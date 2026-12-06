<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        if (CompanyProfile::count() > 0) {
            return;
        }

        // Alamat, telepon, dan email adalah contoh. Ubah lewat menu Profil Perusahaan di admin.
        CompanyProfile::create([
            'name' => 'Invishield',
            'tagline' => 'Perlindungan tak terlihat untuk jam tangan',
            'about' => 'Invishield adalah jasa pemasangan Paint Protection Film (PPF) khusus jam tangan. Kami melindungi case, bezel, crystal, dan bracelet dari goresan harian tanpa mengubah tampilan asli jam kesayangan Anda.',
            'vision' => 'Menjadi pilihan utama perlindungan jam tangan mewah dengan hasil pemasangan yang presisi dan nyaris tidak terlihat.',
            'mission' => 'Memberikan layanan pemasangan PPF yang rapi, aman untuk jam, dan menggunakan film berkualitas dengan pelayanan yang ramah dan transparan.',
            'address' => 'Jl. Raya Serpong Kilometer 7 No.86, Pd. Jagung, Kec. Serpong Utara, Kota Tangerang Selatan, Banten 15326',
            'phone' => '0895384816730',
            'email' => 'info@invishield.id',
        ]);
    }
}
