<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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

            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('user')->index();
            }

            if (!Schema::hasColumn('users', 'remember_token')) {
                $table->rememberToken();
            }
        });

        if (Schema::hasColumn('users', 'contact_number')) {
            DB::table('users')
                ->whereNull('phone')
                ->update(['phone' => DB::raw('contact_number')]);
        }

        DB::table('users')
            ->where('usertype', 'admin')
            ->update(['role' => 'admin']);

        Schema::table('dogs', function (Blueprint $table): void {
            if (!Schema::hasColumn('dogs', 'dog_name')) {
                $table->string('dog_name')->nullable();
            }

            if (!Schema::hasColumn('dogs', 'age')) {
                $table->unsignedSmallInteger('age')->nullable();
            }

            if (!Schema::hasColumn('dogs', 'gender')) {
                $table->string('gender', 30)->nullable();
            }

            if (!Schema::hasColumn('dogs', 'image')) {
                $table->string('image')->nullable();
            }

            if (!Schema::hasColumn('dogs', 'date_impounded')) {
                $table->date('date_impounded')->nullable();
            }

            if (!Schema::hasColumn('dogs', 'location_found')) {
                $table->string('location_found')->nullable();
            }

            if (!Schema::hasColumn('dogs', 'description')) {
                $table->text('description')->nullable();
            }

            if (!Schema::hasColumn('dogs', 'dog_status')) {
                $table->string('dog_status', 30)->default('impounded')->index();
            } else {
                $table->string('dog_status', 30)->default('impounded')->change();
            }
        });

        if (Schema::hasColumn('dogs', 'name')) {
            DB::table('dogs')
                ->whereNull('dog_name')
                ->whereNotNull('name')
                ->update(['dog_name' => DB::raw('name')]);
        }

        DB::table('dogs')
            ->whereNull('dog_name')
            ->update(['dog_name' => DB::raw('breed')]);

        if (Schema::hasColumn('dogs', 'apprehension_date')) {
            DB::table('dogs')
                ->whereNull('date_impounded')
                ->update(['date_impounded' => DB::raw('DATE(apprehension_date)')]);
        }

        if (Schema::hasColumn('dogs', 'capture_location')) {
            DB::table('dogs')
                ->whereNull('location_found')
                ->update(['location_found' => DB::raw('capture_location')]);
        }

        DB::table('dogs')->update(['dog_status' => DB::raw('LOWER(dog_status)')]);
    }

    /**
     * Keep compatibility columns and backfilled values when rolling back.
     */
    public function down(): void
    {
    }
};
