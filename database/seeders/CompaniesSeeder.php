<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\companies;

class CompaniesSeeder extends Seeder
{
    public function run(): void
    {
        companies::insert([
            [
                'nama' => 'PT Transisi Teknologi Mandiri',
                'email' => 'info@transisi.id',
                'logo' => 'logos/transisi.png',
                'website' => 'transisi.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'PT Nusantara Digital',
                'email' => 'info@nusantara.id',
                'logo' => 'logos/nusantara.png',
                'website' => 'nusantara.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
