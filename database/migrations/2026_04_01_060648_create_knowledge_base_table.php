<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('knowledge_base', function (Blueprint $table) {
            $table->id();
            $table->foreignId('disease_id')->constrained('diseases')->onDelete('cascade');
            $table->foreignId('symptom_id')->constrained('symptoms')->onDelete('cascade');
            $table->decimal('mb', 3, 1)->default(0.0);
            $table->decimal('md', 3, 1)->default(0.0);
            $table->timestamps();
            $table->unique(['disease_id', 'symptom_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('knowledge_base');
    }
};