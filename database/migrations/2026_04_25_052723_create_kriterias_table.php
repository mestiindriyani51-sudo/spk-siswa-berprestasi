<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kriterias', function (Blueprint $table) {
            $table->id();

            // kode kriteria (C1, C2, dst)
            $table->string('kode')->unique();

            // nama kriteria
            $table->string('nama');

            // bobot (contoh: 0.4, 0.2)
            $table->double('bobot');

            // jenis (benefit / cost)
            $table->enum('jenis', ['benefit', 'cost'])->default('benefit');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kriterias');
    }
};