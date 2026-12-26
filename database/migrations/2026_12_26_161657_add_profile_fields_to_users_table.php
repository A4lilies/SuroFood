<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 30)->default('umum')->after('email');
            $table->string('district', 100)->nullable()->after('role');
            $table->string('whatsapp', 30)->nullable()->after('district');
            $table->text('address')->nullable()->after('whatsapp');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'district', 'whatsapp', 'address']);
        });
    }
};
