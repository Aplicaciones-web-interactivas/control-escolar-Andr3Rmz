<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('grupos')
            ->join('horarios', 'grupos.horario_id', '=', 'horarios.id')
            ->whereNull('grupos.user_id')
            ->update([
                'grupos.user_id' => DB::raw('horarios.user_id'),
                'grupos.updated_at' => now(),
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('grupos')->update(['user_id' => null]);
    }
};
