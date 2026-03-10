<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // tên cấu hình (vd: website_name, hotline)
            $table->text('value')->nullable(); // giá trị (vd: “0905 123 456”)
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('settings');
    }


 
};
