<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('siswas', 'jenis_kelamin')) {
            Schema::table('siswas', function (Blueprint $table) {
                $table->string('jenis_kelamin')->nullable()->after('nama');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('siswas', 'jenis_kelamin')) {
            Schema::table('siswas', function (Blueprint $table) {
                $table->dropColumn('jenis_kelamin');
            });
        }
    }
};