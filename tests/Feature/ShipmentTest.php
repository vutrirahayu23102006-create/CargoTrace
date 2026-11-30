<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Shipment;
use App\Models\Carrier;
use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ShipmentTest extends TestCase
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

    private function createShipmentData(?User $customer = null): array
    {
        $customer = $customer ?? $this->createUser('customer');

        $carrier = Carrier::create([
            'name' => 'Test Carrier',
            'code' => 'TEST-' . strtoupper(Str::random(6)),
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

        return [
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $destination->id,
            'cargo_type' => 'Electronics',
            'total_weight_kg' => 100,
            'total_volume_m3' => 2,
            'expected_departure_at' => now()->addDay()->toDateTimeString(),
            'expected_arrival_at' => now()->addDays(5)->toDateTimeString(),
        ];
    }

    public function test_customer_cannot_open_shipment_creation_form(): void
    {
        $customer = $this->createUser('customer');

        $response = $this->actingAs($customer)
            ->get(route('shipments.create'));

        $response->assertForbidden();
    }

    public function test_customer_cannot_create_shipment(): void
    {
        $customer = $this->createUser('customer');
        $data = $this->createShipmentData();

        $response = $this->actingAs($customer)
            ->post(route('shipments.store'), $data);

        $response->assertForbidden();

        $this->assertDatabaseCount('shipments', 0);
    }

    public function test_admin_can_create_shipment(): void
    {
        $admin = $this->createUser('admin');
        $data = $this->createShipmentData();

        $response = $this->actingAs($admin)
            ->post(route('shipments.store'), $data);

        $response->assertRedirect(route('shipments.index'));

        $this->assertDatabaseHas('shipments', [
            'customer_id' => $data['customer_id'],
            'carrier_id' => $data['carrier_id'],
            'cargo_type' => 'Electronics',
            'created_by' => $admin->id,
            'status' => 'CREATED',
        ]);

        $this->assertDatabaseCount('shipments', 1);
    }

    public function test_shipment_arrival_must_be_after_departure(): void
    {
        $admin = $this->createUser('admin');
        $data = $this->createShipmentData();

        $data['expected_arrival_at'] = now()->toDateTimeString();

        $response = $this->actingAs($admin)
            ->post(route('shipments.store'), $data);

        $response->assertSessionHasErrors('expected_arrival_at');

        $this->assertDatabaseCount('shipments', 0);
    }

    public function test_customer_can_only_see_own_shipments_in_list(): void
    {
        $admin = $this->createUser('admin');
        $customerA = $this->createUser('customer');
        $customerB = $this->createUser('customer');

        $this->actingAs($admin)->post(
            route('shipments.store'),
            $this->createShipmentData($customerA)
        );

        $this->actingAs($admin)->post(
            route('shipments.store'),
            $this->createShipmentData($customerB)
        );

        $response = $this->actingAs($customerA)
            ->get(route('shipments.index'));

        $response->assertOk();

        $response->assertViewHas('shipments', function ($shipments) use ($customerA) {
            return $shipments->total() === 1
                && $shipments->getCollection()->every(
                    fn ($shipment) => (int) $shipment->customer_id === (int) $customerA->id
                );
        });
    }

    public function test_customer_cannot_view_another_customers_shipment(): void
    {
        $admin = $this->createUser('admin');
        $owner = $this->createUser('customer');
        $anotherCustomer = $this->createUser('customer');

        $this->actingAs($admin)->post(
            route('shipments.store'),
            $this->createShipmentData($owner)
        );

        $shipment = Shipment::where('customer_id', $owner->id)->firstOrFail();

        $response = $this->actingAs($anotherCustomer)
            ->get(route('shipments.show', $shipment->id));

        $response->assertForbidden();
    }
}
