<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The first superadmin, named by the owner on 2026-12-02. Only a superadmin
 * can make another, so the role needs one account to start from. Matched by
 * email, never by id, and does nothing if that account does not exist.
 */
return new class extends Migration
{
    private const EMAIL = 'mathias@pilot-telematics.com';

    public function up(): void
    {
        DB::table('users')
            ->whereRaw('LOWER(email) = ?', [self::EMAIL])
            ->update(['role' => 'superadmin']);
    }

    public function down(): void
    {
        // Every superadmin goes back to admin: the code being rolled back
        // does not know the role, and an unknown role would lock them out.
        DB::table('users')->where('role', 'superadmin')->update(['role' => 'admin']);
    }
};
