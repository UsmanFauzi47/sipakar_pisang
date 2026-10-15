<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('diseases', function (Blueprint $table) {
            $table->string('cause')->nullable()->after('description');
            $table->text('impact')->nullable()->after('cause');
            $table->text('treatment')->nullable()->after('impact');
        });

        Schema::table('symptoms', function (Blueprint $table) {
            $table->string('indication')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('diseases', function (Blueprint $table) {
            $table->dropColumn(['cause', 'impact', 'treatment']);
        });

        Schema::table('symptoms', function (Blueprint $table) {
            $table->dropColumn('indication');
        });
    }
};