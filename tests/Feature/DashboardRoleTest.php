<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardRoleTest extends TestCase
{
    use RefreshDatabase;

    private User $operator;
    private User $customer;
    private User $otherCustomer;
    private Carrier $carrier;
    private Location $location;

    protected function setUp(): void
    {
        parent::setUp();

        $this->operator = User::factory()->create(['role' => User::ROLE_OPERATOR]);
        $this->customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $this->otherCustomer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $this->carrier = Carrier::create(['name' => 'Ocean Carrier', 'code' => 'OCN', 'is_active' => true]);
        $this->location = Location::create([
            'name' => 'Jakarta Port',
            'code' => 'IDJKT',
            'type' => 'PORT',
            'city' => 'Jakarta',
            'country' => 'Indonesia',
            'latitude' => -6.1,
            'longitude' => 106.88,
        ]);
    }

    public function test_customer_dashboard_is_personalized_and_lists_only_their_shipments(): void
    {
        $this->createShipment($this->customer, 'CUSTOMER-OWN-SHIPMENT');
        $this->createShipment($this->otherCustomer, 'OTHER-CUSTOMER-SHIPMENT');

        $this->actingAs($this->customer)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Customer workspace')
            ->assertSee('My Shipments')
            ->assertSee('Track shipment')
            ->assertSee('CUSTOMER-OWN-SHIPMENT')
            ->assertDontSee('OTHER-CUSTOMER-SHIPMENT')
            ->assertDontSee('Buat pengiriman')
            ->assertDontSee('>Carriers</span>', false);
    }

    public function test_operator_dashboard_shows_operational_actions(): void
    {
        $this->actingAs($this->operator)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Global logistics operations')
            ->assertSee('Global Shipments')
            ->assertSee('New Shipment')
            ->assertSee('Global Map')
            ->assertDontSee('Customer workspace');
    }

    public function test_customer_report_exception_breakdown_is_limited_to_their_shipments(): void
    {
        $ownShipment = $this->createShipment($this->customer, 'CUSTOMER-REPORT-SHIPMENT');
        $otherShipment = $this->createShipment($this->otherCustomer, 'OTHER-REPORT-SHIPMENT');

        foreach ([
            [$ownShipment, ShipmentException::TYPE_WEATHER_DELAY],
            [$otherShipment, ShipmentException::TYPE_PORT_CONGESTION],
        ] as [$shipment, $type]) {
            ShipmentException::create([
                'shipment_id' => $shipment->id,
                'exception_type' => $type,
                'severity' => ShipmentException::SEVERITY_MEDIUM,
                'status' => ShipmentException::STATUS_OPEN,
                'detected_at' => now(),
                'description' => 'Test report exception.',
                'reported_by' => $this->operator->id,
            ]);
        }

        $this->actingAs($this->customer)
            ->get(route('reports.index'))
            ->assertOk()
            ->assertSee('WEATHER DELAY')
            ->assertDontSee('PORT CONGESTION');
    }

    public function test_dashboard_delayed_filter_only_changes_the_shipment_table(): void
    {
        $delayedShipment = $this->createShipment($this->customer, 'DELAYED-DASHBOARD-SHIPMENT');
        $delayedShipment->update(['is_delayed' => true]);
        $this->createShipment($this->otherCustomer, 'ON-TIME-DASHBOARD-SHIPMENT');

        $response = $this->actingAs($this->operator)
            ->get(route('dashboard', ['status' => 'DELAYED']));

        $response->assertOk()
            ->assertSee('id="stat-total" class="text-2xl font-bold text-slate-900 leading-tight">2</div>', false);
        preg_match('/<tbody id="dashboard-shipments-tbody".*?<\/tbody>/s', $response->getContent(), $table);
        $this->assertNotEmpty($table);
        $this->assertStringContainsString('DELAYED-DASHBOARD-SHIPMENT', $table[0]);
        $this->assertStringNotContainsString('ON-TIME-DASHBOARD-SHIPMENT', $table[0]);
    }

    public function test_global_shipment_search_matches_location_country_without_exposing_other_customers(): void
    {
        $this->createShipment($this->customer, 'CUSTOMER-COUNTRY-MATCH');
        $this->createShipment($this->otherCustomer, 'OTHER-COUNTRY-MATCH');

        $this->actingAs($this->customer)
            ->get(route('shipments.index', ['search' => 'Indonesia']))
            ->assertOk()
            ->assertSee('CUSTOMER-COUNTRY-MATCH')
            ->assertDontSee('OTHER-COUNTRY-MATCH');
    }

    private function createShipment(User $customer, string $shipmentNumber): Shipment
    {
        return Shipment::create([
            'shipment_number' => $shipmentNumber,
            'customer_id' => $customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->location->id,
            'destination_id' => $this->location->id,
            'weight' => 1000,
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'expected_departure' => now(),
            'expected_arrival' => now()->addDays(3),
        ]);
    }
}
