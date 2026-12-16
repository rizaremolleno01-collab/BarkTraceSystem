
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
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('adoption_requests');
        Schema::dropIfExists('impound_records');
    }
};
