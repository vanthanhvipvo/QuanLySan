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
            $table->decimal('gia_tai_thoi_diem', 12, 2)->nullable()->after('trang_thai');
            $table->decimal('tong_tien', 12, 2)->nullable()->after('gia_tai_thoi_diem');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dat_san', function (Blueprint $table) {
            $table->dropColumn(['gia_tai_thoi_diem', 'tong_tien']);
        });
    }
};
