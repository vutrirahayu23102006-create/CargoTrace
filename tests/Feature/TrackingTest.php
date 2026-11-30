<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrackingTest extends TestCase
{
    use RefreshDatabase;

    private function createShipment(): array
    {
        $customer = User::create([
            'name' => 'Test Customer',
            'email' => 'customer@test.com',
            'password' => 'password123',
            'role' => 'customer',
        ]);

        $admin = User::create([
            'name' => 'Test Admin',
            'email' => 'admin@test.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $carrier = Carrier::create([
            'name' => 'Test Carrier',
            'code' => 'TEST',
            'country' => 'Indonesia',
        ]);

        $origin = Location::create([
            'country' => 'Indonesia',
            'city' => 'Jakarta',
        ]);

        $destination = Location::create([
            'country' => 'Singapore',
            'city' => 'Singapore',
        ]);

        $shipment = Shipment::create([
            'shipment_number' => 'CT-TEST-001',
            'customer_id' => $customer->id,
            'created_by' => $admin->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $destination->id,
            'cargo_type' => 'Electronics',
            'total_weight_kg' => 100,
            'total_volume_m3' => 2,
            'status' => 'CREATED',
            'expected_departure_at' => now(),
            'expected_arrival_at' => now()->addDays(5),
        ]);

        return [
            'customer' => $customer,
            'admin' => $admin,
            'origin' => $origin,
            'shipment' => $shipment,
        ];
    }

    public function test_customer_cannot_add_tracking(): void
    {
        $data = $this->createShipment();

        $response = $this->actingAs($data['customer'])
            ->post(route('shipments.tracking.store', $data['shipment']->id), [
                'status' => 'BOOKED',
                'location_id' => $data['origin']->id,
                'event_time' => now()->toDateTimeString(),
                'description' => 'Test tracking',
            ]);

        $response->assertForbidden();

        $this->assertDatabaseCount('tracking_events', 0);
    }

    public function test_admin_can_add_tracking_in_correct_order(): void
    {
        $data = $this->createShipment();

        $response = $this->actingAs($data['admin'])
            ->post(route('shipments.tracking.store', $data['shipment']->id), [
                'status' => 'BOOKED',
                'location_id' => $data['origin']->id,
                'event_time' => now()->toDateTimeString(),
                'description' => 'Shipment booked',
            ]);

        $response->assertRedirect(
            route('shipments.show', $data['shipment']->id)
        );

        $this->assertDatabaseHas('shipments', [
            'id' => $data['shipment']->id,
            'status' => 'BOOKED',
        ]);

        $this->assertDatabaseHas('tracking_events', [
            'shipment_id' => $data['shipment']->id,
            'status' => 'BOOKED',
            'created_by' => $data['admin']->id,
        ]);
    }

    public function test_admin_cannot_skip_tracking_status(): void
    {
        $data = $this->createShipment();

        $response = $this->actingAs($data['admin'])
            ->post(route('shipments.tracking.store', $data['shipment']->id), [
                'status' => 'IN_TRANSIT',
                'location_id' => $data['origin']->id,
                'event_time' => now()->toDateTimeString(),
                'description' => 'Attempt to skip status',
            ]);

        $response->assertSessionHasErrors('status');

        $this->assertDatabaseHas('shipments', [
            'id' => $data['shipment']->id,
            'status' => 'CREATED',
        ]);

        $this->assertDatabaseCount('tracking_events', 0);
    }
}
