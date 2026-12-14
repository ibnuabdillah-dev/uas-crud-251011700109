<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lapangans', function (Blueprint $table) {
            $table->string('kode_lapangan', 8)->nullable()->unique();
        });

        DB::table('lapangans')
            ->whereNull('kode_lapangan')
            ->orderBy('id')
            ->chunkById(100, function ($lapangans) {
                foreach ($lapangans as $lapangan) {
                    do {
                        $kode = 'LP-' . Str::upper(Str::random(5));
                    } while (
                        DB::table('lapangans')
                            ->where('kode_lapangan', $kode)
                            ->exists()
                    );

                    DB::table('lapangans')
                        ->where('id', $lapangan->id)
                        ->update(['kode_lapangan' => $kode]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('lapangans', function (Blueprint $table) {
            $table->dropUnique(['kode_lapangan']);
            $table->dropColumn('kode_lapangan');
        });
    }
};