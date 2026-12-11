<?php

namespace Database\Seeders;

use App\Models\Sitrep;
use App\Services\SitrepSyncService;
use Illuminate\Database\Seeder;

class SitrepSampleSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'report_no' => 'SITREP-' . now()->year . '-001',
            'addressee' => 'CHAIRPERSON, MDRRMC',
            'thru' => 'GLENN J. DANTING',
            'from_name' => 'CESAR M. CARLOS',
            'from_title' => 'Municipal DRRM Officer',
            'subject' => 'Situational Report No. 01 Re: TS "JUAN" / Effects of Southwest Monsoon',
            'as_of' => now()->setTime(14, 30),
            'weather_condition' => 'Cloudy skies with scattered rainshowers and thunderstorms. Southwest Monsoon affecting Central Luzon. PAG-ASA raised Signal No. 1 over Pampanga.',
            'weather_source' => 'DOST PAG-ASA',
            'status' => 'final',

            'floods' => [
                ['barangay' => 'San Juan', 'depth' => '1.2 m', 'remarks' => 'Impassable to all vehicles'],
                ['barangay' => 'San Vicente', 'depth' => '0.8 m', 'remarks' => 'Impassable to light vehicles'],
                ['barangay' => 'Sulipan', 'depth' => '0.5 m', 'remarks' => 'Passable to heavy vehicles'],
                ['barangay' => 'San Pedro', 'depth' => '0.3 m', 'remarks' => 'Passable to all vehicles'],
            ],

            'stations' => [
                ['station' => 'Sulipan', 'water_level' => 5.20, 'alert_level' => 4.00, 'alarm_level' => 5.00, 'critical_level' => 6.00],
                ['station' => 'Candaba', 'water_level' => 6.80, 'alert_level' => 5.00, 'alarm_level' => 6.00, 'critical_level' => 7.00],
                ['station' => 'Apalit Bridge', 'water_level' => 3.90, 'alert_level' => 4.00, 'alarm_level' => 5.00, 'critical_level' => 6.50],
            ],

            'lifelines' => [
                ['category' => 'road', 'name' => 'MacArthur Highway (San Juan segment)', 'status' => 'Not passable', 'interrupted_at' => '11/22/2026 04:15 AM', 'restored_at' => null, 'remarks' => 'Flooded at 1.2 m; DPWH clearing operations ongoing'],
                ['category' => 'road', 'name' => 'Sulipan Bridge', 'status' => 'Passable', 'interrupted_at' => null, 'restored_at' => null, 'remarks' => 'Structural integrity confirmed'],
                ['category' => 'power', 'name' => 'San Juan, San Vicente, Sulipan', 'status' => 'Interrupted', 'interrupted_at' => '11/22/2026 02:30 AM', 'restored_at' => '11/22/2026 09:45 AM', 'remarks' => 'Restored by PELCO III'],
                ['category' => 'comms', 'name' => 'All barangays', 'status' => 'Operational', 'interrupted_at' => null, 'restored_at' => null, 'remarks' => 'No interruption reported'],
                ['category' => 'water', 'name' => 'Sulipan water system', 'status' => 'Interrupted', 'interrupted_at' => '11/22/2026 03:00 AM', 'restored_at' => null, 'remarks' => 'Tanker distribution ongoing'],
            ],

            'evacuations' => [
                ['barangay' => 'San Juan', 'no_barangays' => 1, 'families' => 85, 'persons' => 340, 'centers' => 2, 'evacuation_date' => now()->subDay()->toDateString(), 'remarks' => 'Pre-emptive'],
                ['barangay' => 'San Vicente', 'no_barangays' => 1, 'families' => 42, 'persons' => 168, 'centers' => 1, 'evacuation_date' => now()->subDay()->toDateString(), 'remarks' => 'Pre-emptive'],
            ],

            'populations' => [
                ['barangay' => 'San Juan', 'centers' => 2, 'inside_families' => 85, 'inside_persons' => 340, 'outside_families' => 20, 'outside_persons' => 80, 'households' => 105, 'affected_families' => 105, 'affected_individuals' => 420],
                ['barangay' => 'San Vicente', 'centers' => 1, 'inside_families' => 42, 'inside_persons' => 168, 'outside_families' => 15, 'outside_persons' => 60, 'households' => 57, 'affected_families' => 57, 'affected_individuals' => 228],
                ['barangay' => 'Sulipan', 'centers' => 0, 'inside_families' => 0, 'inside_persons' => 0, 'outside_families' => 30, 'outside_persons' => 120, 'households' => 30, 'affected_families' => 30, 'affected_individuals' => 120],
            ],

            'casualties' => [
                ['barangay' => 'San Juan', 'name' => 'Dela Cruz, Juan P.', 'gender' => 'Male', 'age' => 42, 'address' => 'Purok 3, San Juan', 'cause_date_remark' => 'Drowning, 11/21/2026, swept by strong current'],
            ],

            'houses' => [
                ['barangay' => 'San Juan', 'partially_damaged' => 12, 'totally_damaged' => 3],
                ['barangay' => 'San Vicente', 'partially_damaged' => 5, 'totally_damaged' => 1],
            ],

            'damage_costs' => [
                ['category' => 'Infrastructure (Roads, Bridges, and Other Structure)', 'amount' => 1250000, 'remarks' => 'MacArthur Highway shoulder erosion'],
                ['category' => 'School Facilities', 'amount' => 180000, 'remarks' => 'San Juan ES roof damage'],
                ['category' => 'Health Facilities', 'amount' => 0, 'remarks' => 'No damage reported'],
                ['category' => 'Agriculture', 'amount' => 0, 'remarks' => 'See sub-items'],
                ['category' => 'Crops', 'amount' => 480000, 'remarks' => 'Rice, 32 hectares'],
                ['category' => 'Livestock', 'amount' => 65000, 'remarks' => '12 heads'],
                ['category' => 'HVCC', 'amount' => 22000, 'remarks' => 'Vegetables'],
                ['category' => 'Fisheries', 'amount' => 0, 'remarks' => 'No damage reported'],
                ['category' => 'Other Agricultural Facilities / Equipment', 'amount' => 15000, 'remarks' => 'Irrigation pump'],
                ['category' => 'Other Properties (Private Properties)', 'amount' => 90000, 'remarks' => 'Estimated'],
            ],

            'incidents' => [
                ['incident' => 'Fallen tree blocking barangay road', 'status' => 'Cleared', 'remarks' => 'Cleared by BDRRMC 11/22 08:00'],
                ['incident' => 'Stranded residents rescued', 'status' => 'Completed', 'remarks' => '12 pax rescued by MDRRMO'],
                ['incident' => 'Landslide along Sapang Balen', 'status' => 'Monitored', 'remarks' => 'Ongoing assessment'],
            ],

            'assistances' => [
                ['agency' => 'MSWDO', 'kind_of_assistance' => 'Family food packs (150)', 'remarks' => 'Distributed 11/22'],
                ['agency' => 'MDRRMO', 'kind_of_assistance' => 'Rescue operations', 'remarks' => '3 teams deployed'],
                ['agency' => 'Provincial DRRMO', 'kind_of_assistance' => 'Additional rescue boat', 'remarks' => 'Received 11/22 10:00'],
            ],

            'actions' => [
                ['description' => 'Activated MDRRMC Emergency Operations Center at 03:00 AM, 11/22/2026.'],
                ['description' => 'Conducted pre-emptive evacuation in San Juan and San Vicente affecting 127 families (508 individuals).'],
                ['description' => 'Deployed 3 rescue teams with 2 rubber boats to flooded barangays.'],
                ['description' => 'Coordinated with DPWH for road clearing along MacArthur Highway.'],
                ['description' => 'Distributed 150 family food packs in coordination with MSWDO.'],
                ['description' => 'Maintained 24/7 monitoring of Pampanga River water levels.'],
            ],
        ];

        $sitrep = app(SitrepSyncService::class)->create($data);

        $this->command->info("Sample SITREP created: {$sitrep->report_no} (id={$sitrep->id})");
    }
}