<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dduc = env('ADMIN_DDUC_ID', 'DDUCADMIN001');
        $password = env('ADMIN_PASSWORD', 'A8v#s9Pq!2Lr');

        $dduc = strtoupper($dduc);
        if (! str_starts_with($dduc, 'DDUC')) {
            $dduc = 'DDUC'.$dduc;
        }

        User::updateOrCreate(
            ['dduc_id' => $dduc],
            [
                'name' => env('ADMIN_NAME', 'System Admin'),
                'password' => Hash::make($password),
                'role' => 'Admin',
                'is_active' => true,
            ]
        );
    }
}
