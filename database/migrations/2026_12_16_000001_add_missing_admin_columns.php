<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Kolom yang dipakai form admin tetapi belum ada di database.
// Hanya menambah kolom (data lama aman) dan dilewati jika kolomnya sudah ada.
return new class extends Migration
{
    private array $columns = [
        'skills' => ['category' => 'string', 'icon_url' => 'text'],
        'experiences' => ['period' => 'string'],
        'documentations' => ['category' => 'string'],
    ];

    public function up(): void
    {
        foreach ($this->columns as $table => $columns) {
            foreach ($columns as $column => $type) {
                if (! Schema::hasColumn($table, $column)) {
                    Schema::table($table, fn (Blueprint $t) => $t->{$type}($column)->nullable());
                }
            }
        }
    }

    public function down(): void
    {
        // Sengaja kosong: sebagian kolom mungkin sudah ada sebelum migrasi ini.
    }
};
