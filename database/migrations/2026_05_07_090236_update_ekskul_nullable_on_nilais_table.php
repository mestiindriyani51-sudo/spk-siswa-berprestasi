<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('nilais', function (Blueprint $table) {

            // ekstrakurikuler_id jadi nullable
            $table->unsignedBigInteger('ekstrakurikuler_id')
                ->nullable()
                ->change();

            // nilai ekskul default 0
            $table->integer('ekstrakurikuler')
                ->default(0)
                ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('nilais', function (Blueprint $table) {

            $table->unsignedBigInteger('ekstrakurikuler_id')
                ->nullable(false)
                ->change();

            $table->integer('ekstrakurikuler')
                ->default(null)
                ->change();
        });
    }
};