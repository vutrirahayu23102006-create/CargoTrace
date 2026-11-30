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
use App\Models\ShipmentException;
use App\Models\Notification;

class CargoTraceSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users (all passwords = vutri123)
        $admin = User::updateOrCreate(
            ['email' => 'admin@cargotrace.test'],
            [
                'name' => 'CargoTrace Admin',
                'password' => Hash::make('vutri123'),
                'role' => 'admin',
            ]
        );

        $operator = User::updateOrCreate(
            ['email' => 'operator@cargotrace.test'],
            [
                'name' => 'CargoTrace Operator',
                'password' => Hash::make('vutri123'),
                'role' => 'operator',
            ]
        );

        $customer = User::updateOrCreate(
            ['email' => 'vutri@cargotrace.test'],
            [
                'name' => 'Vutri',
                'password' => Hash::make('vutri123'),
                'role' => 'customer',
            ]
        );

        // 2. Carriers (Air, Sea, Land)
        $dhl = Carrier::updateOrCreate(
            ['code' => 'DHL'],
            ['name' => 'DHL Express', 'country' => 'Germany', 'website' => 'https://www.dhl.com']
        );

        $fedex = Carrier::updateOrCreate(
            ['code' => 'FEDEX'],
            ['name' => 'FedEx Air Cargo', 'country' => 'United States', 'website' => 'https://www.fedex.com']
        );

        $maersk = Carrier::updateOrCreate(
            ['code' => 'MAERSK'],
            ['name' => 'Maersk Line (Sea)', 'country' => 'Denmark', 'website' => 'https://www.maersk.com']
        );

        $jne = Carrier::updateOrCreate(
            ['code' => 'JNE'],
            ['name' => 'JNE Trucking (Land)', 'country' => 'Indonesia', 'website' => 'https://www.jne.co.id']
        );

        // 3. Global Hub Locations
        $loc = function (string $city, string $country, float $lat, float $lng): Location {
            return Location::firstOrCreate(
                ['city' => $city, 'country' => $country],
                ['latitude' => $lat, 'longitude' => $lng]
            );
        };

        $jakarta    = $loc('Jakarta', 'Indonesia', -6.2088, 106.8456);
        $surabaya   = $loc('Surabaya', 'Indonesia', -7.2575, 112.7521);
        $singapore  = $loc('Singapore', 'Singapore', 1.3521, 103.8198);
        $tokyo      = $loc('Tokyo', 'Japan', 35.6762, 139.6503);
        $shanghai   = $loc('Shanghai', 'China', 31.2304, 121.4737);
        $rotterdam  = $loc('Rotterdam', 'Netherlands', 51.9244, 4.4777);
        $hamburg    = $loc('Hamburg', 'Germany', 53.5511, 9.9937);
        $losAngeles = $loc('Los Angeles', 'United States', 33.7405, -118.2719);
        $newYork    = $loc('New York', 'United States', 40.7128, -74.0060);
        $sydney     = $loc('Sydney', 'Australia', -33.8688, 151.2093);
        $melbourne  = $loc('Melbourne', 'Australia', -37.8136, 144.9631);

        // 4. Delay Rules (aligned with Group A 12h, Group B 18h, Group C 24h)
        DelayRule::firstOrCreate(
            ['id' => 1],
            [
                'low_max_hours' => 12,
                'medium_max_hours' => 24,
                'updated_by' => $admin->id,
            ]
        );

        // 5. Shipments across Group A (SEA -> Europe), Group B (Asia -> North America), Group C (SEA -> Australia) & Land Truck
        $shipmentsData = [
            [
                'number' => 'CT-2026-001',
                'carrier' => $dhl,
                'origin' => $jakarta,
                'checkpoint' => $singapore,
                'destination' => $tokyo,
                'cargo' => 'Electronics',
                'weight' => 12.50,
                'volume' => 0.150,
                'status' => 'IN_TRANSIT',
                'dep' => now()->subDays(2),
                'exp_arr' => now()->addDays(3),
                'est_arr' => now()->addDays(3),
                'act_arr' => null,
                'item' => ['Laptop & Avionics', 2, 12.50, 'High-value electronic equipment'],
                'event_desc' => 'Air cargo departed Singapore Hub en route to Tokyo.',
            ],
            [
                'number' => 'CT-2026-002',
                'carrier' => $maersk,
                'origin' => $jakarta,
                'checkpoint' => $singapore,
                'destination' => $rotterdam,
                'cargo' => 'Industrial Machinery',
                'weight' => 4200.00,
                'volume' => 28.500,
                'status' => 'IN_TRANSIT',
                'dep' => now()->subDays(8),
                'exp_arr' => now()->addDays(4),
                'est_arr' => now()->addDays(5),
                'act_arr' => null,
                'item' => ['CNC Turbine Components', 6, 4200.00, 'Group A: Southeast Asia to Europe sea freight'],
                'event_desc' => 'Container vessel sailing via Suez corridor toward Rotterdam Port.',
            ],
            [
                'number' => 'CT-2026-003',
                'carrier' => $fedex,
                'origin' => $tokyo,
                'checkpoint' => null,
                'destination' => $losAngeles,
                'cargo' => 'Medical Supplies',
                'weight' => 340.00,
                'volume' => 2.400,
                'status' => 'IN_TRANSIT',
                'dep' => now()->subDays(1),
                'exp_arr' => now()->addDays(2),
                'est_arr' => now()->addHours(60),
                'act_arr' => null,
                'item' => ['Cold-Chain Diagnostic Kits', 24, 340.00, 'Group B: Asia to North America air freight'],
                'event_desc' => 'Trans-Pacific cargo flight cruising toward Los Angeles.',
            ],
            [
                'number' => 'CT-2026-004',
                'carrier' => $maersk,
                'origin' => $singapore,
                'checkpoint' => $jakarta,
                'destination' => $sydney,
                'cargo' => 'Automotive Parts',
                'weight' => 1850.00,
                'volume' => 14.200,
                'status' => 'IN_TRANSIT',
                'dep' => now()->subDays(3),
                'exp_arr' => now()->addDays(3),
                'est_arr' => now()->addDays(3),
                'act_arr' => null,
                'item' => ['EV Battery Modules', 40, 1850.00, 'Group C: Southeast Asia to Australia sea freight'],
                'event_desc' => 'Cargo vessel cleared Tanjung Priok checkpoint toward Port Botany, Sydney.',
            ],
            [
                'number' => 'CT-2026-005',
                'carrier' => $jne,
                'origin' => $jakarta,
                'checkpoint' => null,
                'destination' => $surabaya,
                'cargo' => 'Retail & E-Commerce',
                'weight' => 620.00,
                'volume' => 5.800,
                'status' => 'DELIVERED',
                'dep' => now()->subDays(5),
                'exp_arr' => now()->subDays(3),
                'est_arr' => now()->subDays(3),
                'act_arr' => now()->subDays(3)->subHours(2),
                'item' => ['Packaged Consumer Parcels', 120, 620.00, 'Java Trans-Toll Express Cargo Truck'],
                'event_desc' => 'Delivered on time by cargo truck to Surabaya Hub.',
            ],
            [
                'number' => 'CT-2026-006',
                'carrier' => $dhl,
                'origin' => $singapore,
                'checkpoint' => null,
                'destination' => $hamburg,
                'cargo' => 'Semiconductors',
                'weight' => 185.00,
                'volume' => 1.150,
                'status' => 'DELIVERED',
                'dep' => now()->subDays(7),
                'exp_arr' => now()->subDays(4),
                'est_arr' => now()->subDays(4),
                'act_arr' => now()->subDays(4)->subHours(4),
                'item' => ['Silicon Wafer Boxes', 15, 185.00, 'Group A: Southeast Asia to Europe priority air'],
                'event_desc' => 'Delivered ahead of schedule at Hamburg Air Cargo Center.',
            ],
            [
                'number' => 'CT-2026-007',
                'carrier' => $maersk,
                'origin' => $shanghai,
                'checkpoint' => $tokyo,
                'destination' => $newYork,
                'cargo' => 'Consumer Electronics',
                'weight' => 2900.00,
                'volume' => 21.000,
                'status' => 'BOOKED',
                'dep' => now()->subHours(18),
                'exp_arr' => now()->addDays(12),
                'est_arr' => now()->addDays(12),
                'act_arr' => null,
                'item' => ['Smart Home Appliances', 80, 2900.00, 'Group B: Asia to North America container booking'],
                'event_desc' => 'Vessel slot booked at Shanghai Port for New York.',
            ],
            [
                'number' => 'CT-2026-008',
                'carrier' => $fedex,
                'origin' => $surabaya,
                'checkpoint' => $singapore,
                'destination' => $melbourne,
                'cargo' => 'Textiles & Apparel',
                'weight' => 410.00,
                'volume' => 3.600,
                'status' => 'PICKED_UP',
                'dep' => now()->subHours(12),
                'exp_arr' => now()->addDays(2),
                'est_arr' => now()->addDays(2),
                'act_arr' => null,
                'item' => ['Export Garment Pallets', 18, 410.00, 'Group C: Southeast Asia to Australia express'],
                'event_desc' => 'Cargo picked up from Surabaya warehouse for Melbourne flight.',
            ],
            [
                'number' => 'CT-2026-009',
                'carrier' => $dhl,
                'origin' => $jakarta,
                'checkpoint' => $singapore,
                'destination' => $hamburg,
                'cargo' => 'Medical Instruments',
                'weight' => 95.00,
                'volume' => 0.850,
                'status' => 'DELIVERED',
                'dep' => now()->subDays(24),
                'exp_arr' => now()->subDays(20),
                'est_arr' => now()->subDays(20),
                'act_arr' => now()->subDays(20)->subHours(3),
                'item' => ['Precision Diagnostic Scanners', 5, 95.00, 'Group A: Southeast Asia to Europe delivered'],
                'event_desc' => 'Delivered on schedule at Hamburg Air Cargo Center.',
            ],
            [
                'number' => 'CT-2026-010',
                'carrier' => $maersk,
                'origin' => $tokyo,
                'checkpoint' => null,
                'destination' => $losAngeles,
                'cargo' => 'Robotics Components',
                'weight' => 1450.00,
                'volume' => 11.200,
                'status' => 'DELIVERED',
                'dep' => now()->subDays(19),
                'exp_arr' => now()->subDays(12),
                'est_arr' => now()->subDays(12),
                'act_arr' => now()->subDays(12)->subHours(1),
                'item' => ['Industrial Robotic Arms', 8, 1450.00, 'Group B: Asia to North America delivered'],
                'event_desc' => 'Container cleared Port of Los Angeles and delivered.',
            ],
            [
                'number' => 'CT-2026-011',
                'carrier' => $jne,
                'origin' => $surabaya,
                'checkpoint' => null,
                'destination' => $jakarta,
                'cargo' => 'Consumer Goods',
                'weight' => 520.00,
                'volume' => 4.400,
                'status' => 'DELIVERED',
                'dep' => now()->subDays(14),
                'exp_arr' => now()->subDays(12),
                'est_arr' => now()->subDays(12),
                'act_arr' => now()->subDays(12),
                'item' => ['Retail Distribution Cartons', 90, 520.00, 'Java Land Corridor'],
                'event_desc' => 'Delivered to Jakarta Distribution Hub.',
            ],
            [
                'number' => 'CT-2026-012',
                'carrier' => $fedex,
                'origin' => $singapore,
                'checkpoint' => null,
                'destination' => $sydney,
                'cargo' => 'Pharmaceuticals',
                'weight' => 210.00,
                'volume' => 1.600,
                'status' => 'CREATED',
                'dep' => now()->subDays(11),
                'exp_arr' => now()->addDays(1),
                'est_arr' => now()->addDays(1),
                'act_arr' => null,
                'item' => ['Temperature-Controlled Vaccines', 30, 210.00, 'Group C: Southeast Asia to Australia'],
                'event_desc' => 'Shipment registered and awaiting dispatch at Singapore Hub.',
            ],
        ];

        $shipmentsByNum = [];
        foreach ($shipmentsData as $s) {
            $sh = Shipment::updateOrCreate(
                ['shipment_number' => $s['number']],
                [
                    'customer_id' => $customer->id,
                    'created_by' => $operator->id,
                    'carrier_id' => $s['carrier']->id,
                    'origin_location_id' => $s['origin']->id,
                    'destination_location_id' => $s['destination']->id,
                    'cargo_type' => $s['cargo'],
                    'total_weight_kg' => $s['weight'],
                    'total_volume_m3' => $s['volume'],
                    'status' => $s['status'],
                    'expected_departure_at' => $s['dep'],
                    'expected_arrival_at' => $s['exp_arr'],
                    'estimated_arrival_at' => $s['est_arr'],
                    'actual_delivered_at' => $s['act_arr'],
                ]
            );
            $sh->created_at = $s['dep'];
            $sh->updated_at = $s['dep'];
            $sh->save();
            $shipmentsByNum[$s['number']] = $sh;

            ShipmentItem::firstOrCreate(
                ['shipment_id' => $sh->id, 'item_name' => $s['item'][0]],
                [
                    'quantity' => $s['item'][1],
                    'weight_kg' => $s['item'][2],
                    'description' => $s['item'][3],
                ]
            );

            TrackingEvent::firstOrCreate(
                ['shipment_id' => $sh->id, 'status' => 'CREATED'],
                [
                    'location_id' => $s['origin']->id,
                    'created_by' => $operator->id,
                    'event_time' => $s['dep'],
                    'description' => 'Shipment successfully created at ' . $s['origin']->city . '.',
                ]
            );

            if (in_array($s['status'], ['IN_TRANSIT', 'DELIVERED'], true)) {
                TrackingEvent::firstOrCreate(
                    ['shipment_id' => $sh->id, 'status' => 'IN_TRANSIT'],
                    [
                        'location_id' => ($s['checkpoint'] ?? $s['origin'])->id,
                        'created_by' => $operator->id,
                        'event_time' => $s['dep']->copy()->addHours(12),
                        'description' => $s['event_desc'],
                    ]
                );
            } elseif ($s['status'] !== 'CREATED') {
                TrackingEvent::firstOrCreate(
                    ['shipment_id' => $sh->id, 'status' => $s['status']],
                    [
                        'location_id' => $s['origin']->id,
                        'created_by' => $operator->id,
                        'event_time' => $s['dep']->copy()->addHours(4),
                        'description' => $s['event_desc'],
                    ]
                );
            }

            if ($s['status'] === 'DELIVERED') {
                TrackingEvent::firstOrCreate(
                    ['shipment_id' => $sh->id, 'status' => 'DELIVERED'],
                    [
                        'location_id' => $s['destination']->id,
                        'created_by' => $operator->id,
                        'event_time' => $s['act_arr'] ?? now()->subDays(1),
                        'description' => 'Shipment delivered at ' . $s['destination']->city . '.',
                    ]
                );
            }
        }

        // 6. Exceptions matching Group A (customs_hold), Group B (weather_delay), Group C (documentation_issue)
        ShipmentException::firstOrCreate(
            [
                'shipment_id' => $shipmentsByNum['CT-2026-002']->id,
                'exception_type' => 'Customs Hold',
            ],
            [
                'reported_by' => $operator->id,
                'severity' => 'HIGH',
                'status' => 'OPEN',
                'description' => 'Group A (12h threshold): Customs hold inspection at Rotterdam Port.',
                'detected_at' => now()->subHours(14),
            ]
        );

        ShipmentException::firstOrCreate(
            [
                'shipment_id' => $shipmentsByNum['CT-2026-003']->id,
                'exception_type' => 'Weather Delay',
            ],
            [
                'reported_by' => $operator->id,
                'severity' => 'MEDIUM',
                'status' => 'OPEN',
                'description' => 'Group B (18h threshold): North Pacific storm weather delay affecting air corridor.',
                'detected_at' => now()->subHours(18),
            ]
        );

        ShipmentException::firstOrCreate(
            [
                'shipment_id' => $shipmentsByNum['CT-2026-004']->id,
                'exception_type' => 'Documentation Issue',
            ],
            [
                'reported_by' => $operator->id,
                'resolved_by' => $admin->id,
                'severity' => 'MEDIUM',
                'status' => 'RESOLVED',
                'description' => 'Group C (24h threshold): Bill of Lading documentation issue resolved before Sydney arrival.',
                'detected_at' => now()->subHours(12),
                'resolved_at' => now()->subHours(4),
            ]
        );

        // 7. Sample Notifications
        foreach ([$admin, $operator, $customer] as $u) {
            Notification::firstOrCreate(
                ['user_id' => $u->id, 'title' => 'Group A Alert: Customs Hold'],
                [
                    'shipment_id' => $shipmentsByNum['CT-2026-002']->id,
                    'message' => 'CT-2026-002 (Jakarta → Rotterdam) exceeded 12h Group A threshold due to Customs Hold.',
                    'type' => 'WARNING',
                ]
            );
        }
    }
}
