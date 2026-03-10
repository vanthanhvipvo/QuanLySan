<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_chat', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // user chat với admin
            $table->enum('sender', ['user', 'admin']); // ai gửi tin nhắn
            $table->text('message'); // nội dung tin nhắn
            $table->timestamps(); // created_at + updated_at

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_chat');
    }
};
