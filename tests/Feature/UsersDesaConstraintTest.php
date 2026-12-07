<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class UsersDesaConstraintTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_rejects_non_mitra_user_without_desa(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            $this->markTestSkipped('The check constraint is only applied on MySQL.');
        }

        $this->expectException(QueryException::class);
        $this->expectExceptionMessage('users_desa_id_required_check');

        User::create([
            'name' => 'Warga Tanpa Desa',
            'username' => 'warga.tanpa.desa',
            'email' => 'warga-tanpa-desa@example.test',
            'phone' => '081234567899',
            'password' => 'password123',
            'role' => 'masyarakat',
            'status' => 'aktif',
        ]);
    }

    public function test_allows_mitra_user_without_desa(): void
    {
        User::create([
            'name' => 'Mitra Tanpa Desa',
            'username' => 'mitra.tanpa.desa',
            'email' => 'mitra-tanpa-desa@example.test',
            'phone' => '081234567899',
            'password' => 'password123',
            'role' => 'mitra',
            'status' => 'menunggu_verifikasi',
        ]);

        $this->assertDatabaseHas('users', [
            'username' => 'mitra.tanpa.desa',
            'desa_id' => null,
            'role' => 'mitra',
        ]);
    }
}
