<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * @var array<string, array<string, array<int, string>>>
     */
    private const INDEXES = [
        'spps' => [
            'spps_kat_tipe_ta_tingkat_idx' => ['kategori', 'tipe', 'tahun_ajaran', 'tingkat'],
        ],
        'pembayarans' => [
            'pembayarans_siswa_void_bln_thn_idx' => ['siswa_id', 'void_at', 'bulan_dibayar', 'tahun_dibayar'],
            'pembayarans_gabungan_id_idx' => ['gabungan_id'],
        ],
        'siswas' => [
            'siswas_nisn_idx' => ['nisn'],
            'siswas_nis_idx' => ['nis'],
        ],
        'siswa_subsidies' => [
            'siswa_subsidies_siswa_aktif_idx' => ['siswa_id', 'is_aktif'],
        ],
        'pengeluaran_sekolahs' => [
            'pengeluaran_void_tgl_idx' => ['void_at', 'tanggal'],
            'pengeluaran_ta_void_idx' => ['tahun_ajaran_id', 'void_at'],
        ],
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach (self::INDEXES as $table => $indexes) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $existing = collect(Schema::getIndexes($table))->pluck('name')->all();

            foreach ($indexes as $name => $columns) {
                if (in_array($name, $existing, true)) {
                    continue;
                }

                Schema::table($table, function (Blueprint $blueprint) use ($columns, $name): void {
                    $blueprint->index($columns, $name);
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (self::INDEXES as $table => $indexes) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $existing = collect(Schema::getIndexes($table))->pluck('name')->all();

            foreach (array_keys($indexes) as $name) {
                if (! in_array($name, $existing, true)) {
                    continue;
                }

                Schema::table($table, function (Blueprint $blueprint) use ($name): void {
                    $blueprint->dropIndex($name);
                });
            }
        }
    }
};
