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
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'email_verified_at',
                'remember_token'
            ]);

            $table->string('mailing_address');
            $table->string('phone_number');
            $table->boolean('is_deleted');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'mailing_address',
                'phone_number',
                'is_deleted'
            ]);

            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
        });
    }
};
