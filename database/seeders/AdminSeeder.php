<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            // Cek apakah sudah ada admin
            $existingAdmins = Admin::count();
            
            if ($existingAdmins > 0) {
                $this->command->info('Admin sudah ada, skipping seeder.');
                return;
            }
            
            // Data admin default
           $adminData = [
                [
                    'name' => 'Rachmat Wijaya',
                    'email' => 'rahmatwijaya@gmail.com',
                    'password' => Hash::make('12345678'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Andi',
                    'email' => 'andi123@gmail.com',
                    'password' => Hash::make('12345678'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ];
            
            foreach ($adminData as $admin) {
                Admin::create($admin);
            }
            
            $this->command->info('Admin berhasil dibuat!');
            $this->command->info('Daftar Admin:');
            foreach ($adminData as $admin) {
                $this->command->info('   - ' . $admin['name'] . ' (' . $admin['email'] . ')');
            }
            
            Log::info('Admin users seeded', ['count' => count($adminData)]);
            
        } catch (\Exception $e) {
            Log::error('Admin Seeder Error: ' . $e->getMessage());
            $this->command->error('Gagal membuat admin: ' . $e->getMessage());
        }
    }
}