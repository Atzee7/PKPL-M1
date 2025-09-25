<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cow;

class CowSeeder extends Seeder
{
    public function run(): void
    {
        Cow::create(['kode_sapi' => 'SAPI001', 'status_pmk' => 'sehat', 'pemilik' => 'Pak Budi']);
        Cow::create(['kode_sapi' => 'SAPI002', 'status_pmk' => 'suspect', 'pemilik' => 'Pak Joko']);
        Cow::create(['kode_sapi' => 'SAPI003', 'status_pmk' => 'sehat', 'pemilik' => 'Bu Sari']);
    }
}
