<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudioSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('studios')->updateOrInsert(
            ['name' => 'VADIVA Studio'],
            [
                'address' => 'Alamat studio belum ditentukan',
                'description' => 'VADIVA Studio menyediakan layanan fotografi dengan berbagai pilihan paket untuk mengabadikan momen spesial.',
                'cover_image' => null,
                'is_active' => true,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}
