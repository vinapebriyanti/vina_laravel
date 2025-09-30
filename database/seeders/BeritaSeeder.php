<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BeritaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $beritalist = [
            [
                'judul' => 'SMKN 4 Tasikmalaya Terapkan Aturan Ketat Terhadap Kendaraan Bermotor',
                'gambar' => 'https://assets.radartasik.id/main/2025/01/SMKn-4-tasikmalaya.webp',
                'isi' => 'https://radartasik.id/2025/01/02/smkn-4-tasikmalaya-terapkan-aturan-ketat-terhadap-kendaraan-bermotor/',
            ],
            [
                'judul' => 'Kapolsek Cibeureum Berikan Penyuluhan tentang Larangan Knalpot Brong dan Geng Motor di SMKN 4 Kota Tasikmalaya',
                'gambar' => 'https://newstasikmalaya.com/storage/kapolsek-cibeureum-berikan-penyuluhan.jpg',
                'isi' => 'https://newstasikmalaya.com/tag/smkn-4-kota-tasikmalaya',
            ],
            [
                'judul' => 'SMKN 4 Tasikmalaya koneksikan iduka dengan pencari kerja',
                'gambar' => 'https://assets.radartasik.id/main/2023/10/SMKN-4.jpg',
                'isi' => 'https://radartasik.id/2023/10/12/smkn-4-tasikmalaya-koneksikan-iduka-dengan-pencari-kerja/',
            ],
            [
                'judul' => 'Astra honda motor resmikan sefety riding lab ke-7 di smkn 4 tasikmalaya,Kampanye keselamatan berkendara',
                'gambar' => 'https://asset-2.tribunnews.com/priangan/foto/bank/images/peresmian-SRL-Astra-Honda.jpg',
                'isi' => 'https://priangan.tribunnews.com/2024/05/20/astra-honda-resmikan-safety-riding-lab-ke-7-di-smkn-4-tasikmalaya-tingkatkan-keselamatan-berkendara',
            ]
        ];
        DB::table('beritas')->insert($beritalist);
    }
}
