<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DiseaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('diseases')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        DB::table('diseases')->insert([
            [
                'code'        => 'P1',
                'name'        => 'Black Sigatoka',
                'local_name'  => 'Bercak Daun Hitam',
                'description' => 'Penyakit jamur yang menyerang daun pisang ditandai bercak hitam pekat.',
                'cause'       => 'Jamur Mycosphaerella fijiensis',
                'impact'      => 'Menyebabkan kematian jaringan daun secara bertahap, mengurangi kemampuan fotosintesis hingga 50%, dan menurunkan hasil panen secara signifikan.',
                'treatment'   => 'Semprot fungisida berbahan aktif propikonazol atau mankozeb. Buang daun yang terinfeksi parah. Jaga sirkulasi udara kebun.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'code'        => 'P2',
                'name'        => 'Yellow Sigatoka',
                'local_name'  => 'Bercak Daun Kuning',
                'description' => 'Penyakit jamur yang menyerang daun pisang ditandai bercak kuning hingga coklat.',
                'cause'       => 'Jamur Mycosphaerella musicola',
                'impact'      => 'Menyebabkan penurunan fotosintesis dan kualitas buah. Lebih ringan dibanding Black Sigatoka namun tetap merugikan.',
                'treatment'   => 'Semprot fungisida sistemik. Pangkas daun yang terinfeksi. Hindari kelembaban berlebih di sekitar tanaman.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'code'        => 'P3',
                'name'        => 'Fusarium Wilt',
                'local_name'  => 'Layu Fusarium',
                'description' => 'Penyakit layu yang disebabkan jamur tanah menyerang sistem pembuluh tanaman pisang.',
                'cause'       => 'Jamur Fusarium oxysporum f.sp. Cubense (Foc)',
                'impact'      => 'Menyumbat pembuluh air tanaman sehingga daun menguning dan layu total. Tanaman yang terinfeksi umumnya harus dicabut karena tidak bisa disembuhkan.',
                'treatment'   => 'Cabut dan bakar tanaman terinfeksi. Tidak ada penanganan kimiawi yang efektif. Gunakan bibit tahan penyakit dan sanitasi lahan.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'code'        => 'P4',
                'name'        => 'Bacterial Wilt',
                'local_name'  => 'Layu Bakteri',
                'description' => 'Penyakit layu bakteri yang menyerang tanaman pisang dengan cepat dan agresif.',
                'cause'       => 'Bakteri Ralstonia solanacearum (Moko Disease)',
                'impact'      => 'Menyebabkan layu mendadak pada seluruh tanaman. Menyebar cepat melalui tanah, serangga, dan alat pertanian.',
                'treatment'   => 'Cabut dan bakar tanaman terinfeksi. Disinfeksi alat pertanian. Hindari luka pada tanaman. Tidak ada penanganan kimiawi yang efektif.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'code'        => 'P5',
                'name'        => 'Healthy Leaf',
                'local_name'  => 'Daun Sehat',
                'description' => 'Kondisi daun pisang yang sehat tanpa tanda-tanda penyakit.',
                'cause'       => '-',
                'impact'      => 'Tidak ada dampak negatif. Tanaman dalam kondisi normal dan produktif.',
                'treatment'   => 'Pertahankan kondisi dengan pemupukan rutin, penyiraman cukup, dan sanitasi kebun. Lakukan pemantauan berkala.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],

            [
                'code'        => 'P7',
                'name'        => 'Insect Pest',
                'local_name'  => 'Hama Serangga',
                'description' => 'Kerusakan daun pisang akibat serangan serangga hama yang memakan jaringan daun.',
                'cause'       => 'Serangga hama seperti ulat daun, thrips, atau kutu daun',
                'impact'      => 'Menyebabkan lubang dan sobekan pada daun yang mengganggu fotosintesis. Serangan berat dapat melemahkan tanaman dan memudahkan infeksi penyakit sekunder.',
                'treatment'   => 'Semprot insektisida berbahan aktif imidakloprid atau lambda-sihalotrin. Pasang perangkap serangga. Buang bagian tanaman yang terserang parah.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}