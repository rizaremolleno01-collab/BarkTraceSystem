<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dogs', function (Blueprint $table) {
            $table->id();
            $table->string('qr_code')->unique()->nullable();
            $table->string('breed');
            $table->string('color');
            $table->string('capture_location');
            $table->dateTime('apprehension_date');
            $table->string('cage_number')->nullable();
            $table->string('owner_name')->nullable();
            $table->tinyInteger('status')->default(1); // 1 = Active, 0 = Inactive (Removed)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dogs');
    }
};