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
        if (Schema::hasColumn('san_bong', 'id')) {
            Schema::table('san_bong', function (Blueprint $table) {
                $table->renameColumn('id', 'idsan');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('san_bong', 'idsan')) {
            Schema::table('san_bong', function (Blueprint $table) {
                $table->renameColumn('idsan', 'id');
            });
        }
    }
};
