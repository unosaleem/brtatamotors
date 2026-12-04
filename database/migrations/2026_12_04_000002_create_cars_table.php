<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('image')->nullable();
            $table->string('category')->default('SUV');
            $table->string('tagline')->nullable();
            $table->string('engine_details')->nullable();
            $table->string('power_details')->nullable();
            $table->string('transmission')->nullable();
            $table->string('variants_info')->nullable();
            $table->string('price')->nullable();
            $table->string('ex_showroom_price')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
