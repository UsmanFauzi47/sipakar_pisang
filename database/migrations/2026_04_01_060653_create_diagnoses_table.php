<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diagnoses', function (Blueprint $table) {
            $table->id();
            $table->string('image_path');
            $table->string('image_original_name');
            $table->foreignId('result_disease_id')
                  ->nullable()
                  ->constrained('diseases')
                  ->onDelete('set null');
            $table->decimal('cf_value', 4, 2)->nullable();
            $table->json('all_cf_results')->nullable();
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->text('expert_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diagnoses');
    }
};