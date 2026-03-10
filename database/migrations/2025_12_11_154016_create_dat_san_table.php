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
        Schema::create('dat_san', function (Blueprint $table) {
            $table->id();

            // Khóa ngoại đến bảng san_bong
            $table->unsignedBigInteger('san_id');
            $table->foreign('san_id')->references('id')->on('san_bong')->onDelete('cascade');

            $table->string('ten_khach');
            $table->string('so_dien_thoai');

            $table->date('ngay_dat');
            $table->time('gio_bat_dau');
            $table->time('gio_ket_thuc');

            $table->text('ghi_chu')->nullable();

            $table->enum('trang_thai', ['cho_xac_nhan', 'da_xac_nhan', 'da_huy'])
                ->default('cho_xac_nhan');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dat_san');
    }
};
