<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SymptomSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('symptoms')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        DB::table('symptoms')->insert([
            [
                'code'        => 'G1',
                'name'        => 'Terdapat bercak kuning pada daun',
                'indication'  => 'Ciri khas awal Yellow Sigatoka. Awal Black Sigatoka juga bisa dimulai dari bercak kuning sebelum berubah hitam.',
                'description' => 'Bercak berwarna kuning yang muncul pada permukaan daun pisang, umumnya berbentuk oval atau tidak beraturan.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'code'        => 'G2',
                'name'        => 'Terdapat bercak coklat atau hitam pada daun',
                'indication'  => 'Khas Black Sigatoka. Bercak hitam pekat menandakan jaringan daun sudah mati akibat serangan jamur.',
                'description' => 'Bercak berwarna coklat gelap hingga hitam pekat pada permukaan daun, menunjukkan kematian jaringan.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'code'        => 'G3',
                'name'        => 'Bercak memanjang mengikuti tulang daun',
                'indication'  => 'Terlihat pada Black dan Yellow Sigatoka. Jamur menyebar mengikuti aliran nutrisi di tulang daun.',
                'description' => 'Pola bercak yang memanjang mengikuti arah tulang daun atau urat daun utama.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'code'        => 'G4',
                'name'        => 'Daun menguning',
                'indication'  => 'Fusarium dan Bacterial Wilt menyebabkan daun menguning mulai dari bawah karena pembuluh tersumbat.',
                'description' => 'Perubahan warna daun dari hijau menjadi kuning, biasanya dimulai dari daun bagian bawah.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'code'        => 'G5',
                'name'        => 'Daun terlihat layu',
                'indication'  => 'Tanda serius bahwa sistem pembuluh tanaman terganggu. Layu total mengindikasikan Fusarium Wilt atau Bacterial Wilt stadium lanjut.',
                'description' => 'Daun kehilangan turgor dan tampak terkulai atau menggulung, menunjukkan gangguan suplai air.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'code'        => 'G6',
                'name'        => 'Tepi daun kering atau rusak',
                'indication'  => 'Khas Bacterial Wilt. Kerusakan dimulai dari tepi daun akibat bakteri yang menyerang pembuluh dari luar.',
                'description' => 'Bagian tepi daun mengering, mengkerut, atau rusak, sering berwarna coklat kering.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'code'        => 'G7',
                'name'        => 'Bercak menyebar pada permukaan daun',
                'indication'  => 'Black Sigatoka stadium lanjut. Bercak bisa menutupi hampir seluruh daun menandakan infeksi parah.',
                'description' => 'Bercak yang tersebar merata pada sebagian besar permukaan daun, bukan hanya di satu titik.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'code'        => 'G8',
                'name'        => 'Daun terlihat normal tanpa bercak',
                'indication'  => 'Daun hijau merata, tidak ada bercak, tidak ada kelayuan. Kondisi daun sehat.',
                'description' => 'Daun berwarna hijau segar merata, permukaan bersih tanpa bercak, bentuk normal.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'code'        => 'G9',
                'name'        => 'Terdapat lubang atau robekan pada daun',
                'indication'  => 'Kerusakan fisik akibat gigitan serangga hama. Lubang tidak beraturan pada permukaan daun.',
                'description' => 'Daun memiliki lubang atau sobekan yang tidak beraturan akibat aktivitas makan serangga.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'code'        => 'G10',
                'name'        => 'Terdapat bekas gigitan pada tepi daun',
                'indication'  => 'Tepi daun tidak rata akibat dimakan serangga. Berbeda dengan tepi kering yang disebabkan bakteri.',
                'description' => 'Tepi daun tampak tidak beraturan dengan pola bergelombang akibat aktivitas makan serangga.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}