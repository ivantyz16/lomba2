<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const CONSTRAINT_NAME = 'users_desa_id_required_check';

    public function up(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        $desaId = DB::table('desa')->orderBy('id')->value('id');

        if ($desaId !== null) {
            DB::table('users')
                ->where('role', '!=', 'mitra')
                ->whereNull('desa_id')
                ->update(['desa_id' => $desaId]);
        }

        DB::statement(
            'ALTER TABLE users ADD CONSTRAINT '.self::CONSTRAINT_NAME.
            " CHECK (role = 'mitra' OR desa_id IS NOT NULL)"
        );
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::statement('ALTER TABLE users DROP CHECK '.self::CONSTRAINT_NAME);
    }
};
