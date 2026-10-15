<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SampleSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            // P1 - Black Sigatoka (disease_id = 1)
            // is_reference: 2 gambar referensi visual, 8 sisanya untuk pengujian
            ['disease_id' => 1, 'label' => 'Black Sigatoka', 'is_reference' => true,  'image_name' => 'Black Sigatoka Disease (35).jpg',  'image_path' => 'samples/black-sigatoka/Black Sigatoka Disease (35).jpg'],
            ['disease_id' => 1, 'label' => 'Black Sigatoka', 'is_reference' => true,  'image_name' => 'Black Sigatoka Disease (61).jpg',  'image_path' => 'samples/black-sigatoka/Black Sigatoka Disease (61).jpg'],
            ['disease_id' => 1, 'label' => 'Black Sigatoka', 'is_reference' => false, 'image_name' => 'Black Sigatoka Disease (36).jpg',  'image_path' => 'samples/black-sigatoka/Black Sigatoka Disease (36).jpg'],
            ['disease_id' => 1, 'label' => 'Black Sigatoka', 'is_reference' => false, 'image_name' => 'Black Sigatoka Disease (41).jpg',  'image_path' => 'samples/black-sigatoka/Black Sigatoka Disease (41).jpg'],
            ['disease_id' => 1, 'label' => 'Black Sigatoka', 'is_reference' => false, 'image_name' => 'Black Sigatoka Disease (42).jpg',  'image_path' => 'samples/black-sigatoka/Black Sigatoka Disease (42).jpg'],
            ['disease_id' => 1, 'label' => 'Black Sigatoka', 'is_reference' => false, 'image_name' => 'Black Sigatoka Disease (47).jpg',  'image_path' => 'samples/black-sigatoka/Black Sigatoka Disease (47).jpg'],
            ['disease_id' => 1, 'label' => 'Black Sigatoka', 'is_reference' => false, 'image_name' => 'Black Sigatoka Disease (48).jpg',  'image_path' => 'samples/black-sigatoka/Black Sigatoka Disease (48).jpg'],
            ['disease_id' => 1, 'label' => 'Black Sigatoka', 'is_reference' => false, 'image_name' => 'Black Sigatoka Disease (56).jpg',  'image_path' => 'samples/black-sigatoka/Black Sigatoka Disease (56).jpg'],
            ['disease_id' => 1, 'label' => 'Black Sigatoka', 'is_reference' => false, 'image_name' => 'Black Sigatoka Disease (60).jpg',  'image_path' => 'samples/black-sigatoka/Black Sigatoka Disease (60).jpg'],
            ['disease_id' => 1, 'label' => 'Black Sigatoka', 'is_reference' => false, 'image_name' => 'Black Sigatoka Disease (64).jpg',  'image_path' => 'samples/black-sigatoka/Black Sigatoka Disease (64).jpg'],

            // P2 - Yellow Sigatoka (disease_id = 2)
            ['disease_id' => 2, 'label' => 'Yellow Sigatoka', 'is_reference' => true,  'image_name' => 'Yellow Sigatoka Disease (11).jpg', 'image_path' => 'samples/yellow-sigatoka/Yellow Sigatoka Disease (11).jpg'],
            ['disease_id' => 2, 'label' => 'Yellow Sigatoka', 'is_reference' => true,  'image_name' => 'Yellow Sigatoka Disease (21).jpg', 'image_path' => 'samples/yellow-sigatoka/Yellow Sigatoka Disease (21).jpg'],
            ['disease_id' => 2, 'label' => 'Yellow Sigatoka', 'is_reference' => false, 'image_name' => 'Yellow Sigatoka Disease (12).jpg', 'image_path' => 'samples/yellow-sigatoka/Yellow Sigatoka Disease (12).jpg'],
            ['disease_id' => 2, 'label' => 'Yellow Sigatoka', 'is_reference' => false, 'image_name' => 'Yellow Sigatoka Disease (14).jpg', 'image_path' => 'samples/yellow-sigatoka/Yellow Sigatoka Disease (14).jpg'],
            ['disease_id' => 2, 'label' => 'Yellow Sigatoka', 'is_reference' => false, 'image_name' => 'Yellow Sigatoka Disease (15).jpg', 'image_path' => 'samples/yellow-sigatoka/Yellow Sigatoka Disease (15).jpg'],
            ['disease_id' => 2, 'label' => 'Yellow Sigatoka', 'is_reference' => false, 'image_name' => 'Yellow Sigatoka Disease (16).jpg', 'image_path' => 'samples/yellow-sigatoka/Yellow Sigatoka Disease (16).jpg'],
            ['disease_id' => 2, 'label' => 'Yellow Sigatoka', 'is_reference' => false, 'image_name' => 'Yellow Sigatoka Disease (17).jpg', 'image_path' => 'samples/yellow-sigatoka/Yellow Sigatoka Disease (17).jpg'],
            ['disease_id' => 2, 'label' => 'Yellow Sigatoka', 'is_reference' => false, 'image_name' => 'Yellow Sigatoka Disease (18).jpg', 'image_path' => 'samples/yellow-sigatoka/Yellow Sigatoka Disease (18).jpg'],
            ['disease_id' => 2, 'label' => 'Yellow Sigatoka', 'is_reference' => false, 'image_name' => 'Yellow Sigatoka Disease (23).jpg', 'image_path' => 'samples/yellow-sigatoka/Yellow Sigatoka Disease (23).jpg'],
            ['disease_id' => 2, 'label' => 'Yellow Sigatoka', 'is_reference' => false, 'image_name' => 'Yellow Sigatoka Disease (7).jpg',  'image_path' => 'samples/yellow-sigatoka/Yellow Sigatoka Disease (7).jpg'],

            // P3 - Fusarium Wilt (disease_id = 3)
            ['disease_id' => 3, 'label' => 'Fusarium Wilt', 'is_reference' => true,  'image_name' => 'Panama Disease (2).jpg',  'image_path' => 'samples/fusarium-wilt/Panama Disease (2).jpg'],
            ['disease_id' => 3, 'label' => 'Fusarium Wilt', 'is_reference' => true,  'image_name' => 'Panama Disease (6).jpg',  'image_path' => 'samples/fusarium-wilt/Panama Disease (6).jpg'],
            ['disease_id' => 3, 'label' => 'Fusarium Wilt', 'is_reference' => false, 'image_name' => 'Panama Disease (7).jpg',  'image_path' => 'samples/fusarium-wilt/Panama Disease (7).jpg'],
            ['disease_id' => 3, 'label' => 'Fusarium Wilt', 'is_reference' => false, 'image_name' => 'Panama Disease (8).jpg',  'image_path' => 'samples/fusarium-wilt/Panama Disease (8).jpg'],
            ['disease_id' => 3, 'label' => 'Fusarium Wilt', 'is_reference' => false, 'image_name' => 'Panama Disease (12).jpg', 'image_path' => 'samples/fusarium-wilt/Panama Disease (12).jpg'],
            ['disease_id' => 3, 'label' => 'Fusarium Wilt', 'is_reference' => false, 'image_name' => 'Panama Disease (15).jpg', 'image_path' => 'samples/fusarium-wilt/Panama Disease (15).jpg'],
            ['disease_id' => 3, 'label' => 'Fusarium Wilt', 'is_reference' => false, 'image_name' => 'Panama Disease (21).jpg', 'image_path' => 'samples/fusarium-wilt/Panama Disease (21).jpg'],
            ['disease_id' => 3, 'label' => 'Fusarium Wilt', 'is_reference' => false, 'image_name' => 'Panama Disease (35).jpg', 'image_path' => 'samples/fusarium-wilt/Panama Disease (35).jpg'],
            ['disease_id' => 3, 'label' => 'Fusarium Wilt', 'is_reference' => false, 'image_name' => 'Panama Disease (36).jpg', 'image_path' => 'samples/fusarium-wilt/Panama Disease (36).jpg'],
            ['disease_id' => 3, 'label' => 'Fusarium Wilt', 'is_reference' => false, 'image_name' => 'Panama Disease (37).jpg', 'image_path' => 'samples/fusarium-wilt/Panama Disease (37).jpg'],

            // P4 - Bacterial Wilt (disease_id = 4)
            ['disease_id' => 4, 'label' => 'Bacterial Wilt', 'is_reference' => true,  'image_name' => 'Moko Disease (3).jpg',  'image_path' => 'samples/bacterial-wilt/Moko Disease (3).jpg'],
            ['disease_id' => 4, 'label' => 'Bacterial Wilt', 'is_reference' => true,  'image_name' => 'Moko Disease (5).jpg',  'image_path' => 'samples/bacterial-wilt/Moko Disease (5).jpg'],
            ['disease_id' => 4, 'label' => 'Bacterial Wilt', 'is_reference' => false, 'image_name' => 'Moko Disease (4).jpg',  'image_path' => 'samples/bacterial-wilt/Moko Disease (4).jpg'],
            ['disease_id' => 4, 'label' => 'Bacterial Wilt', 'is_reference' => false, 'image_name' => 'Moko Disease (14).jpg', 'image_path' => 'samples/bacterial-wilt/Moko Disease (14).jpg'],
            ['disease_id' => 4, 'label' => 'Bacterial Wilt', 'is_reference' => false, 'image_name' => 'Moko Disease (15).jpg', 'image_path' => 'samples/bacterial-wilt/Moko Disease (15).jpg'],
            ['disease_id' => 4, 'label' => 'Bacterial Wilt', 'is_reference' => false, 'image_name' => 'Moko Disease (16).jpg', 'image_path' => 'samples/bacterial-wilt/Moko Disease (16).jpg'],
            ['disease_id' => 4, 'label' => 'Bacterial Wilt', 'is_reference' => false, 'image_name' => 'Moko Disease (46).jpg', 'image_path' => 'samples/bacterial-wilt/Moko Disease (46).jpg'],
            ['disease_id' => 4, 'label' => 'Bacterial Wilt', 'is_reference' => false, 'image_name' => 'Moko Disease (47).jpg', 'image_path' => 'samples/bacterial-wilt/Moko Disease (47).jpg'],
            ['disease_id' => 4, 'label' => 'Bacterial Wilt', 'is_reference' => false, 'image_name' => 'Moko Disease (54).jpg', 'image_path' => 'samples/bacterial-wilt/Moko Disease (54).jpg'],
            ['disease_id' => 4, 'label' => 'Bacterial Wilt', 'is_reference' => false, 'image_name' => 'Moko Disease (55).jpg', 'image_path' => 'samples/bacterial-wilt/Moko Disease (55).jpg'],

            // P5 - Healthy Leaf (disease_id = 5)
            ['disease_id' => 5, 'label' => 'Healthy Leaf', 'is_reference' => true,  'image_name' => 'Healthy Leaf (69).jpg', 'image_path' => 'samples/healthy-leaf/Healthy Leaf (69).jpg'],
            ['disease_id' => 5, 'label' => 'Healthy Leaf', 'is_reference' => true,  'image_name' => 'Healthy Leaf (84).jpg', 'image_path' => 'samples/healthy-leaf/Healthy Leaf (84).jpg'],
            ['disease_id' => 5, 'label' => 'Healthy Leaf', 'is_reference' => false, 'image_name' => 'Healthy Leaf (74).jpg', 'image_path' => 'samples/healthy-leaf/Healthy Leaf (74).jpg'],
            ['disease_id' => 5, 'label' => 'Healthy Leaf', 'is_reference' => false, 'image_name' => 'Healthy Leaf (75).jpg', 'image_path' => 'samples/healthy-leaf/Healthy Leaf (75).jpg'],
            ['disease_id' => 5, 'label' => 'Healthy Leaf', 'is_reference' => false, 'image_name' => 'Healthy Leaf (77).jpg', 'image_path' => 'samples/healthy-leaf/Healthy Leaf (77).jpg'],
            ['disease_id' => 5, 'label' => 'Healthy Leaf', 'is_reference' => false, 'image_name' => 'Healthy Leaf (78).jpg', 'image_path' => 'samples/healthy-leaf/Healthy Leaf (78).jpg'],
            ['disease_id' => 5, 'label' => 'Healthy Leaf', 'is_reference' => false, 'image_name' => 'Healthy Leaf (79).jpg', 'image_path' => 'samples/healthy-leaf/Healthy Leaf (79).jpg'],
            ['disease_id' => 5, 'label' => 'Healthy Leaf', 'is_reference' => false, 'image_name' => 'Healthy Leaf (80).jpg', 'image_path' => 'samples/healthy-leaf/Healthy Leaf (80).jpg'],
            ['disease_id' => 5, 'label' => 'Healthy Leaf', 'is_reference' => false, 'image_name' => 'Healthy Leaf (85).jpg', 'image_path' => 'samples/healthy-leaf/Healthy Leaf (85).jpg'],
            ['disease_id' => 5, 'label' => 'Healthy Leaf', 'is_reference' => false, 'image_name' => 'Healthy Leaf (86).jpg', 'image_path' => 'samples/healthy-leaf/Healthy Leaf (86).jpg'],
        ];

        foreach ($samples as $s) {
            DB::table('samples')->insert([
                'disease_id'   => $s['disease_id'],
                'image_path'   => $s['image_path'],
                'image_name'   => $s['image_name'],
                'is_reference' => $s['is_reference'],
                'label'        => $s['label'],
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        }
    }
}