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
        if (Schema::hasColumn('adoption_requests', 'contact_number')) {
            Schema::table('adoption_requests', function (Blueprint $table): void {
                $table->string('contact_number', 50)->nullable(false)->change();
            });
        }
    }

    /**
     * Keep the wider column so rolling back cannot truncate saved contact numbers.
     */
    public function down(): void
    {
    }
};
