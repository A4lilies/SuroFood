<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('food_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('offer_type', 30)->default('discount'); // discount | donation
            $table->string('name', 150);
            $table->string('category', 80)->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('normal_price')->default(0);
            $table->unsignedInteger('discount_price')->default(0);
            $table->unsignedInteger('stock')->default(1);
            $table->string('district', 100)->nullable();
            $table->text('pickup_address')->nullable();
            $table->string('pickup_window', 100)->nullable();
            $table->dateTime('best_before')->nullable();
            $table->string('image_path')->nullable();
            $table->string('status', 30)->default('available'); // available | claimed | expired
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('food_items');
    }
};
