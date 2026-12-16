<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('departments')) {
            Schema::create('departments', function (Blueprint $table): void {
                $table->id();
                $table->string('department_id')->unique();
                $table->string('college');
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('student_employees')) {
            Schema::create('student_employees', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('userid')->constrained('users', 'userid')->cascadeOnDelete();
                $table->string('student_id')->unique();
                $table->string('name');
                $table->string('last_name');
                $table->string('middlename')->nullable();
                $table->foreignId('department_id')->constrained()->restrictOnDelete();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('student_employees');
        Schema::dropIfExists('departments');
    }
};