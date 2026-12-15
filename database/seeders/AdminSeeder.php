<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Creates the three staff accounts. The password comes from
 * `ADMIN_SEED_PASSWORD` so a real deployment never ships the demo password.
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = (string) config('app.admin_seed_password');

        if ($password === '') {
            if (app()->environment('production')) {
                throw new RuntimeException('ADMIN_SEED_PASSWORD wajib diisi sebelum menjalankan seeder di produksi.');
            }

            $password = 'password123';
        }

        $accounts = [
            ['name' => 'Super Admin', 'email' => 'admin@skinlab.com', 'role' => Admin::ROLE_SUPER_ADMIN],
            ['name' => 'Staf Gudang', 'email' => 'warehouse@skinlab.com', 'role' => Admin::ROLE_WAREHOUSE],
            ['name' => 'Marketing', 'email' => 'marketing@skinlab.com', 'role' => Admin::ROLE_MARKETING],
        ];

        foreach ($accounts as $account) {
            Admin::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => $password,
                    'role' => $account['role'],
                    'is_active' => true,
                ],
            );
        }
    }
}
