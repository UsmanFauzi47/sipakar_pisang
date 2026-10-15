<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('diagnoses', function (Blueprint $table) {
            $table->json('ml_probabilities')->nullable()->after('all_cf_results');
            $table->float('ml_confidence')->nullable()->after('ml_probabilities');
        });
    }

    public function down(): void
    {
        Schema::table('diagnoses', function (Blueprint $table) {
            $table->dropColumn(['ml_probabilities', 'ml_confidence']);
        });
    }
};