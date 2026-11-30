<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role): User
    {
        return User::create([
            'name' => 'Test ' . ucfirst($role),
            'email' => $role . '-' . Str::uuid() . '@test.com',
            'password' => 'password123',
            'role' => $role,
        ]);
    }

    private function createShipment(User $customer): Shipment
    {
        $carrier = Carrier::create([
            'name' => 'Test Carrier',
            'code' => strtoupper(Str::random(5)),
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

        return Shipment::create([
            'shipment_number' => 'CT-' . strtoupper(Str::random(10)),
            'customer_id' => $customer->id,
            'created_by' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $destination->id,
            'cargo_type' => 'Electronics',
            'status' => 'CREATED',
            'expected_departure_at' => now()->addDay(),
            'expected_arrival_at' => now()->addDays(5),
        ]);
    }

    public function test_customer_dashboard_only_shows_own_shipments(): void
    {
        $customer = $this->createUser('customer');
        $anotherCustomer = $this->createUser('customer');

        $ownShipment = $this->createShipment($customer);
        $this->createShipment($anotherCustomer);

        $response = $this->actingAs($customer)
            ->get(route('dashboard'));

        $response->assertOk();

        $response->assertViewHas('totalShipments', 1);

        $response->assertViewHas('recentShipments', function ($shipments) use ($ownShipment) {
            return $shipments->count() === 1
                && $shipments->first()->id === $ownShipment->id;
        });
    }

    public function test_admin_dashboard_can_show_all_shipments(): void
    {
        $admin = $this->createUser('admin');
        $customerOne = $this->createUser('customer');
        $customerTwo = $this->createUser('customer');

        $this->createShipment($customerOne);
        $this->createShipment($customerTwo);

        $response = $this->actingAs($admin)
            ->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewHas('totalShipments', 2);
    }
}
