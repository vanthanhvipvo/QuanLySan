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
        Schema::table('dat_san', function (Blueprint $table) {
            $table->enum('trang_thai', ['cho_duyet', 'da_duyet', 'huy'])
                ->default('cho_duyet')
                ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dat_san', function (Blueprint $table) {
            $table->enum('trang_thai', ['cho_xac_nhan', 'da_xac_nhan', 'da_huy'])
                ->default('cho_xac_nhan')
                ->change();
        });
    }
};
