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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'clave_institucional')) {
                $table->string('clave_institucional')->nullable()->unique()->after('email');
            }

            if (!Schema::hasColumn('users', 'rol')) {
                $table->string('rol')->default('user')->after('password');
            }

            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('rol');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'is_active')) {
                $table->dropColumn('is_active');
            }

            if (Schema::hasColumn('users', 'rol')) {
                $table->dropColumn('rol');
            }

            if (Schema::hasColumn('users', 'clave_institucional')) {
                $table->dropUnique('users_clave_institucional_unique');
                $table->dropColumn('clave_institucional');
            }
        });
    }
};
