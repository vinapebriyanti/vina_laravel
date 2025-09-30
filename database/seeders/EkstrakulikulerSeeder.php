<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EkstrakulikulerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ekstrakulikulerlist = [
           [
            'nama'=> 'English Club',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/ec.BQTqDsuh.jpg',
            'isi'=> 'Melatih kemampuan berbahasa Inggris melalui diskusi, debat, dan kegiatan interaktif lainnya.',
           ],
            [
            'nama'=> 'IT Club',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/it.BYa_G51_.jpg',
            'isi'=> 'Mengembangkan keterampilan teknologi informasi, termasuk pemrograman, desain grafis, dan jaringan.',
           ],
            [
            'nama'=> '>Perisai Diri',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/pd.BUD6DakP.jpg',
            'isi'=> 'Ekstrakurikuler seni bela diri tradisional untuk melatih fisik dan mental sekaligus menjaga warisan budaya.',
           ],
            [
            'nama'=> 'Bulu Tangkis',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/bultang.dnbauifs.jpg',
            'isi'=> 'Meningkatkan kemampuan bermain bulu tangkis sambil menjaga kesehatan dan semangat sportivitas.',
           ],
            [
            'nama'=> 'Futsal',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/futsal.BLhIBqzK.jpg',
            'isi'=> 'Melatih keterampilan bermain futsal dengan fokus pada kerjasama tim dan strategi permainan.',
           ],
            [
            'nama'=> 'Cinematografi',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/cineam.BSgSd7Nd.jpg',
            'isi'=> 'Mengajarkan seni pembuatan film, mulai dari pengambilan gambar, editing, hingga produksi video kreatif.',
           ],
            [
            'nama'=> 'Pramuka',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/pramuk.DwXMHsR8.jpg',
            'isi'=> 'Mengembangkan karakter, keterampilan, dan rasa tanggung jawab melalui kegiatan kepramukaan.',
           ],
            [
            'nama'=> 'PMR',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/pmr.BOmGoy_Q.jpg',
            'isi'=>'Melatih siswa untuk siap siaga dalam memberikan pertolongan pertama dan kegiatan kemanusiaan.',
           ],
            [
            'nama'=> 'Voli',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/voli.CWmBNJvq.jpg',
            'isi'=> 'Melatih kemampuan bermain voli dengan fokus pada teknik dan kerja sama tim.',
           ],
            [
            'nama'=> 'Basket',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/bskt.c2-G4Eus.jpg',
            'isi'=> 'Mengasah keterampilan bermain bola basket dan membangun jiwa kompetitif yang sehat.',
           ],
            [
            'nama'=> 'PKS',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/ks.CXv3QUJt.jpg',
            'isi'=> 'Menanamkan disiplin dan tanggung jawab untuk menjaga ketertiban di lingkungan sekolah.',
           ],
           [
            'nama'=> 'Seni',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/seni.Vv4aX6zv.jpg',
            'isi'=> 'Mengeksplorasi bakat seni siswa, seperti tari, musik, dan teater.',
           ],
           [
            'nama'=> 'Paskibra',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/paskib.D4NzW5Pg.jpg',
            'isi'=> 'Melatih keterampilan baris-berbaris serta menanamkan semangat kebangsaan dan kedisiplinan.',
           ],
           [
            'nama'=> 'PLH',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/plh.BJVb1d8R.jpg',
            'isi'=> 'Mengedukasi tentang pelestarian lingkungan melalui berbagai kegiatan ramah lingkungan.',
           ],
           [
            'nama'=> 'Laskar Pustaka',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/laskar.CeBn1OtK.jpg',
            'isi'=> 'Meningkatkan minat baca dan pengelolaan perpustakaan untuk mendukung literasi siswa.',
           ],
           [
            'nama'=> 'Sepak Bola',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/sepak.Bn50BOOv.jpg',
            'isi'=> 'Mengembangkan keterampilan bermain sepak bola sambil meningkatkan daya tahan fisik dan kerjasama tim.',
           ],
            [
            'nama'=> 'Rohis',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/rohis.D44E_ZGr.jpg',
            'isi'=> 'Menanamkan nilai-nilai keagamaan Islam melalui kajian, diskusi, dan kegiatan ibadah bersama.',
            ],
            [
            'nama'=> 'Boxing',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/boxi.B17rqw08.jpg',
            'isi'=> 'Melatih teknik tinju untuk kebugaran fisik, kepercayaan diri, dan pengendalian diri.',
           ]
        ];

        DB::table('ekstrakulikuler')->insert($ekstrakulikulerlist);
    }
}
