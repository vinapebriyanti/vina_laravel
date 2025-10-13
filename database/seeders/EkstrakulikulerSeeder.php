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
            
           ],
            [
            'nama'=> 'IT Club',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/it.BYa_G51_.jpg',
            
           ],
            [
            'nama'=> 'Perisai Diri',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/pd.BUD6DakP.jpg',
            
           ],
            [
            'nama'=> 'Bulu Tangkis',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/bultang.dnbauifs.jpg',
            
           ],
            [
            'nama'=> 'Futsal',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/futsal.BLhIBqzK.jpg',
            
           ],
            [
            'nama'=> 'Cinematografi',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/cineam.BSgSd7Nd.jpg',
            
           ],
            [
            'nama'=> 'Pramuka',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/pramuk.DwXMHsR8.jpg',
            
           ],
            [
            'nama'=> 'PMR',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/pmr.BOmGoy_Q.jpg',
            
           ],
            [
            'nama'=> 'Voli',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/voli.CWmBNJvq.jpg',
            
           ],
            [
            'nama'=> 'Basket',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/bskt.c2-G4Eus.jpg',
            
           ],
            [
            'nama'=> 'PKS',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/ks.CXv3QUJt.jpg',
            
           ],
           [
            'nama'=> 'Seni',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/seni.Vv4aX6zv.jpg',
            
           ],
           [
            'nama'=> 'Paskibra',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/paskib.D4NzW5Pg.jpg',
            
           ],
           [
            'nama'=> 'PLH',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/plh.BJVb1d8R.jpg',
            
           ],
           [
            'nama'=> 'Laskar Pustaka',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/laskar.CeBn1OtK.jpg',
            
           ],
           [
            'nama'=> 'Sepak Bola',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/sepak.Bn50BOOv.jpg',
            
           ],
            [
            'nama'=> 'Rohis',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/rohis.D44E_ZGr.jpg',
            
            ],
            [
            'nama'=> 'Boxing',
            'foto'=> 'https://web-sekolah-tawny.vercel.app/_nuxt/boxi.B17rqw08.jpg',
            ]
            ];

        DB::table('ekstrakulikulers')->insert($ekstrakulikulerlist);
    }
}
