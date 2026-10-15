<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KnowledgeBaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('knowledge_base')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $diseases = DB::table('diseases')->pluck('id', 'code');
        $symptoms = DB::table('symptoms')->pluck('id', 'code');

        $data = [
            // P1 - Black Sigatoka
            ['P1', 'G1',  0.6, 0.2],
            ['P1', 'G2',  0.9, 0.1],
            ['P1', 'G3',  0.8, 0.1],
            ['P1', 'G4',  0.4, 0.3],
            ['P1', 'G5',  0.2, 0.4],
            ['P1', 'G6',  0.4, 0.3],
            ['P1', 'G7',  0.8, 0.1],
            ['P1', 'G8',  0.0, 0.9],
            ['P1', 'G9',  0.0, 0.8],
            ['P1', 'G10', 0.0, 0.8],

            // P2 - Yellow Sigatoka
            ['P2', 'G1',  0.9, 0.1],
            ['P2', 'G2',  0.2, 0.6],
            ['P2', 'G3',  0.8, 0.1],
            ['P2', 'G4',  0.6, 0.2],
            ['P2', 'G5',  0.2, 0.4],
            ['P2', 'G6',  0.4, 0.3],
            ['P2', 'G7',  0.6, 0.2],
            ['P2', 'G8',  0.0, 0.9],
            ['P2', 'G9',  0.0, 0.8],
            ['P2', 'G10', 0.0, 0.8],

            // P3 - Fusarium Wilt
            ['P3', 'G1',  0.2, 0.4],
            ['P3', 'G2',  0.0, 0.8],
            ['P3', 'G3',  0.0, 0.7],
            ['P3', 'G4',  0.8, 0.1],
            ['P3', 'G5',  0.8, 0.1],
            ['P3', 'G6',  0.6, 0.2],
            ['P3', 'G7',  0.0, 0.7],
            ['P3', 'G8',  0.0, 0.9],
            ['P3', 'G9',  0.0, 0.8],
            ['P3', 'G10', 0.0, 0.8],

            // P4 - Bacterial Wilt
            ['P4', 'G1',  0.2, 0.4],
            ['P4', 'G2',  0.0, 0.8],
            ['P4', 'G3',  0.0, 0.7],
            ['P4', 'G4',  0.8, 0.1],
            ['P4', 'G5',  0.9, 0.1],
            ['P4', 'G6',  0.8, 0.1],
            ['P4', 'G7',  0.2, 0.4],
            ['P4', 'G8',  0.0, 0.9],
            ['P4', 'G9',  0.0, 0.8],
            ['P4', 'G10', 0.0, 0.8],

            // P5 - Healthy Leaf
            ['P5', 'G1',  0.0, 0.9],
            ['P5', 'G2',  0.0, 0.9],
            ['P5', 'G3',  0.0, 0.9],
            ['P5', 'G4',  0.0, 0.9],
            ['P5', 'G5',  0.0, 0.9],
            ['P5', 'G6',  0.0, 0.9],
            ['P5', 'G7',  0.0, 0.9],
            ['P5', 'G8',  0.9, 0.0],
            ['P5', 'G9',  0.0, 0.9],
            ['P5', 'G10', 0.0, 0.9],


            // P7 - Insect Pest
            ['P7', 'G1',  0.2, 0.5],
            ['P7', 'G2',  0.2, 0.5],
            ['P7', 'G3',  0.1, 0.7],
            ['P7', 'G4',  0.3, 0.4],
            ['P7', 'G5',  0.2, 0.5],
            ['P7', 'G6',  0.8, 0.1],
            ['P7', 'G7',  0.4, 0.3],
            ['P7', 'G8',  0.0, 0.9],
            ['P7', 'G9',  0.9, 0.1],
            ['P7', 'G10', 0.9, 0.1],
        ];

        foreach ($data as [$dc, $gc, $mb, $md]) {
            DB::table('knowledge_base')->insert([
                'disease_id'  => $diseases[$dc],
                'symptom_id'  => $symptoms[$gc],
                'mb'          => $mb,
                'md'          => $md,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }
}