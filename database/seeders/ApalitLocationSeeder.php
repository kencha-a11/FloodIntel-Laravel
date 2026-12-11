<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class ApalitLocationSeeder extends Seeder
{
    public function run(): void
    {
        $barangays = [
            ['0305402001', 'Balucuc'],
            ['0305402003', 'Calantipe'],
            ['0305402004', 'Cansinala'],
            ['0305402005', 'Capalangan'],
            ['0305402007', 'Colgante'],
            ['0305402009', 'Paligui'],
            ['0305402010', 'Sampaloc'],
            ['0305402011', 'San Juan'],
            ['0305402012', 'San Vicente'],
            ['0305402013', 'Sucad'],
            ['0305402014', 'Sulipan'],
            ['0305402015', 'Tabuyuc'],
        ];

        foreach ($barangays as [$code, $name]) {
            Location::updateOrCreate(
                ['psgc_code' => $code],
                [
                    'province' => 'Pampanga',
                    'municipality' => 'Apalit',
                    'barangay' => $name,
                    'is_active' => true,
                ]
            );
        }
    }
}