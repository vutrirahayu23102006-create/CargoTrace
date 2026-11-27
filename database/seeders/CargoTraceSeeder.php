<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use App\Models\DelayRule;

class CargoTraceSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Membuat akun pengguna
        $admin = User::updateOrCreate(
            ['email' => 'admin@cargotrace.test'],
            [
                'name' => 'CargoTrace Admin',
                'password' => Hash::make('Admin123!'),
                'role' => 'admin',
            ]
        );

        $operator = User::updateOrCreate(
            ['email' => 'operator@cargotrace.test'],
            [
                'name' => 'CargoTrace Operator',
                'password' => Hash::make('Operator123!'),
                'role' => 'operator',
            ]
        );

        $customer = User::updateOrCreate(
            ['email' => 'vutri@cargotrace.test'],
            [
                'name' => 'Vutri',
                'password' => Hash::make('Customer123!'),
                'role' => 'customer',
            ]
        );

        // 2. Membuat perusahaan ekspedisi
        $dhl = Carrier::updateOrCreate(
            ['code' => 'DHL'],
            [
                'name' => 'DHL Express',
                'country' => 'Germany',
                'website' => 'https://www.dhl.com',
            ]
        );

        $fedex = Carrier::updateOrCreate(
            ['code' => 'FEDEX'],
            [
                'name' => 'FedEx',
                'country' => 'United States',
                'website' => 'https://www.fedex.com',
            ]
        );

        // 3. Membuat lokasi pengiriman
        $jakarta = Location::create([
            'country' => 'Indonesia',
            'city' => 'Jakarta',
            'latitude' => -6.2088,
            'longitude' => 106.8456,
        ]);

        $singapore = Location::create([
            'country' => 'Singapore',
            'city' => 'Singapore',
            'latitude' => 1.3521,
            'longitude' => 103.8198,
        ]);

        $tokyo = Location::create([
            'country' => 'Japan',
            'city' => 'Tokyo',
            'latitude' => 35.6762,
            'longitude' => 139.6503,
        ]);

        // 4. Membuat aturan keterlambatan awal
        DelayRule::firstOrCreate(
            ['id' => 1],
            [
                'low_max_hours' => 6,
                'medium_max_hours' => 24,
                'updated_by' => $admin->id,
            ]
        );

        // 5. Membuat contoh pengiriman
        $shipment = Shipment::updateOrCreate(
            ['shipment_number' => 'CT-2026-001'],
            [
                'customer_id' => $customer->id,
                'created_by' => $operator->id,
                'carrier_id' => $dhl->id,
                'origin_location_id' => $jakarta->id,
                'destination_location_id' => $tokyo->id,
                'cargo_type' => 'Electronics',
                'total_weight_kg' => 12.50,
                'total_volume_m3' => 0.150,
                'status' => 'IN_TRANSIT',
                'expected_departure_at' => now()->subDays(2),
                'expected_arrival_at' => now()->addDays(3),
                'estimated_arrival_at' => now()->addDays(3),
            ]
        );

        // 6. Membuat detail barang
        ShipmentItem::firstOrCreate(
            [
                'shipment_id' => $shipment->id,
                'item_name' => 'Laptop',
            ],
            [
                'quantity' => 2,
                'weight_kg' => 12.50,
                'description' => 'Electronic equipment',
            ]
        );

        // 7. Membuat riwayat tracking
        TrackingEvent::firstOrCreate(
            [
                'shipment_id' => $shipment->id,
                'status' => 'CREATED',
            ],
            [
                'location_id' => $jakarta->id,
                'created_by' => $operator->id,
                'event_time' => now()->subDays(2),
                'description' => 'Shipment successfully created.',
            ]
        );

        TrackingEvent::firstOrCreate(
            [
                'shipment_id' => $shipment->id,
                'status' => 'IN_TRANSIT',
            ],
            [
                'location_id' => $singapore->id,
                'created_by' => $operator->id,
                'event_time' => now()->subDay(),
                'description' => 'Shipment is currently in transit.',
            ]
        );
    }
}
