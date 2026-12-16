<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (!Schema::hasColumn('users', 'name')) {
                $table->string('name')->nullable();
            }

            if (!Schema::hasColumn('users', 'email')) {
                $table->string('email')->nullable()->unique();
            }

            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 50)->nullable();
            }

            if (!Schema::hasColumn('users', 'address')) {
                $table->text('address')->nullable();
            }

            if (!Schema::hasColumn('users', 'remember_token')) {
                $table->rememberToken();
            }
        });
    }

    public function down(): void
    {
        $columns = array_values(array_filter(
            ['name', 'email', 'phone', 'address', 'remember_token'],
            fn (string $column): bool => Schema::hasColumn('users', $column),
        ));

        if (Schema::hasIndex('users', ['email'], 'unique')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->dropUnique(['email']);
            });
        }

        if ($columns !== []) {
            Schema::table('users', function (Blueprint $table) use ($columns): void {
                $table->dropColumn($columns);
            });
        }
    }
};