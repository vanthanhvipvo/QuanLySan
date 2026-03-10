<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('otps')) {
            Schema::table('otps', function (Blueprint $table) {
                if (! Schema::hasColumn('otps', 'email')) {
                    $table->string('email')->index()->after('id');
                }
                if (! Schema::hasColumn('otps', 'otp_code')) {
                    $table->string('otp_code')->after('email');
                }
                if (! Schema::hasColumn('otps', 'expires_at')) {
                    $table->timestamp('expires_at')->nullable()->after('otp_code');
                }
                if (! Schema::hasColumn('otps', 'used')) {
                    $table->boolean('used')->default(false)->after('expires_at');
                }
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('otps')) {
            Schema::table('otps', function (Blueprint $table) {
                if (Schema::hasColumn('otps', 'used')) {
                    $table->dropColumn('used');
                }
                if (Schema::hasColumn('otps', 'expires_at')) {
                    $table->dropColumn('expires_at');
                }
                if (Schema::hasColumn('otps', 'otp_code')) {
                    $table->dropColumn('otp_code');
                }
                if (Schema::hasColumn('otps', 'email')) {
                    $table->dropColumn('email');
                }
            });
        }
    }
};
