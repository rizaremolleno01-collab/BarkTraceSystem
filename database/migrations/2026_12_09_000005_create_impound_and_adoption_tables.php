<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('impound_records')) {
            Schema::create('impound_records', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('dog_id')->nullable()->constrained()->nullOnDelete();
                $table->string('dog_name');
                $table->date('date_impounded');
                $table->string('location_found');
                $table->text('reason_for_impoundment');
                $table->text('remarks')->nullable();
                $table->timestamps();
                $table->index('date_impounded');
            });
        } elseif (
            Schema::hasColumn('impound_records', 'reason')
            && !Schema::hasColumn('impound_records', 'reason_for_impoundment')
        ) {
            Schema::table('impound_records', function (Blueprint $table): void {
                $table->renameColumn('reason', 'reason_for_impoundment');
            });
        }

        if (!Schema::hasTable('adoption_requests')) {
            Schema::create('adoption_requests', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->constrained('users', 'userid')->restrictOnDelete();
                $table->foreignId('dog_id')->constrained()->restrictOnDelete();
                $table->string('applicant_name');
                $table->string('email');
                $table->string('contact_number', 50);
                $table->text('address');
                $table->text('reason');
                $table->string('status', 30)->default('pending')->index();
                $table->timestamps();
                $table->index(['dog_id', 'status']);
                $table->index(['user_id', 'created_at']);
            });
        } elseif (
            Schema::hasColumn('adoption_requests', 'applicant_email')
            && !Schema::hasColumn('adoption_requests', 'email')
        ) {
            Schema::table('adoption_requests', function (Blueprint $table): void {
                $table->renameColumn('applicant_email', 'email');
            });
        }

        if (Schema::hasTable('adoption_requests')
            && !Schema::hasIndex('adoption_requests', ['user_id', 'created_at'])) {
            Schema::table('adoption_requests', function (Blueprint $table): void {
                $table->index(['user_id', 'created_at']);
            });
        }

        if (Schema::hasTable('adoption_requests')
            && Schema::hasIndex('adoption_requests', ['user_id', 'dog_id'], 'unique')) {
            Schema::table('adoption_requests', function (Blueprint $table): void {
                $table->dropUnique(['user_id', 'dog_id']);
            });
        }
    }

    /**
     * This migration reconciles existing tables; it does not own their stored records.
     */
    public function down(): void
    {
    }
};
