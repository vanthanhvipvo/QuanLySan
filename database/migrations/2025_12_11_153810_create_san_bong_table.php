<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('san_bong', function (Blueprint $table) {
            $table->id();
            $table->string('ten_san');
            $table->text('mo_ta')->nullable();
            $table->integer('gia_gio')->default(0); // giá theo giờ
            $table->string('hinh_anh')->nullable();
            $table->enum('trang_thai', ['con_trong', 'bao_tri'])->default('con_trong');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dat_san');
        Schema::dropIfExists('san_bong');
    }
};
