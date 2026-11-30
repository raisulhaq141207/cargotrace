<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RealtimeLiveFeedTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer;
    private Carrier $carrier;
    private Location $origin;
    private Location $destination;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $this->customer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
        ]);

        $this->carrier = Carrier::create([
            'name' => 'Maersk Line',
            'code' => 'MSK',
            'contact_email' => 'ops@maersk.com',
            'is_active' => true,
        ]);

        $this->origin = Location::create([
            'name' => 'Tanjung Priok Port',
            'code' => 'IDTPP',
            'city' => 'Jakarta',
            'country' => 'Indonesia',
            'latitude' => -6.101,
            'longitude' => 106.883,
            'type' => 'PORT',
        ]);

        $this->destination = Location::create([
            'name' => 'Port of Rotterdam',
            'code' => 'NLRTM',
            'city' => 'Rotterdam',
            'country' => 'Netherlands',
            'latitude' => 51.954,
            'longitude' => 4.133,
            'type' => 'PORT',
        ]);
    }

    public function test_authenticated_user_can_poll_dashboard_stats(): void
    {
        $response = $this->actingAs($this->admin)->getJson('/realtime/dashboard-stats');

        $response->assertOk()
            ->assertJsonStructure([
                'timestamp',
                'total_shipments',
                'in_transit_count',
                'delivered_count',
                'delayed_count',
                'open_exceptions_count',
                'delay_rate',
                'status_counts',
                'carrier_counts',
                'recent_shipments',
                'recent_exceptions',
                'unread_notifications',
            ]);
    }

    public function test_authenticated_user_can_fetch_idr_currency_rates(): void
    {
        Cache::forget('currency.latest.v2.IDR');
        Cache::forget('currency.latest.last-good.v2.IDR');
        Http::fake([
            'open.er-api.com/v6/latest/IDR' => Http::response([
                'result' => 'success',
                'base_code' => 'IDR',
                'time_last_update_unix' => 1794268800,
                'rates' => [
                    'USD' => 0.000055,
                    'EUR' => 0.000049,
                    'SGD' => 0.000071,
                    'JPY' => 0.00875,
                    'GBP' => 0.000043,
                ],
            ]),
        ]);

        $response = $this->actingAs($this->admin)->getJson('/realtime/currency-rates');

        $response->assertOk()
            ->assertJsonPath('base', 'IDR')
            ->assertJsonPath('date', gmdate('Y-m-d', 1794268800))
            ->assertJsonPath('source', 'open.er-api.com')
            ->assertJsonPath('rates.USD', 0.000055)
            ->assertJsonPath('rates.SGD', 0.000071)
            ->assertJsonPath('rates.EUR', 0.000049)
            ->assertJsonPath('rates.JPY', 0.00875)
            ->assertJsonPath('rates.GBP', 0.000043);

        Http::assertSent(fn ($request) => str_contains($request->url(), 'open.er-api.com/v6/latest/IDR'));
    }

    public function test_currency_rate_service_failure_returns_a_clear_error(): void
    {
        Cache::forget('currency.latest.v2.IDR');
        Cache::forget('currency.latest.last-good.v2.IDR');
        Http::fake([
            'open.er-api.com/*' => Http::response(['message' => 'Unavailable'], 503),
        ]);

        $this->actingAs($this->admin)
            ->getJson('/realtime/currency-rates')
            ->assertStatus(503)
            ->assertJsonPath('message', 'Exchange rates are temporarily unavailable. Please try again shortly.');
    }

    public function test_currency_rates_support_a_selectable_base_and_return_provider_currencies(): void
    {
        Cache::forget('currency.latest.v2.USD');
        Cache::forget('currency.latest.last-good.v2.USD');
        Http::fake([
            'open.er-api.com/v6/latest/USD' => Http::response([
                'result' => 'success',
                'base_code' => 'USD',
                'time_last_update_unix' => 1794268800,
                'rates' => ['USD' => 1, 'EUR' => 0.92, 'IDR' => 15800, 'AED' => 3.67, 'CNY' => 7.1],
            ]),
        ]);

        $this->actingAs($this->admin)
            ->getJson('/realtime/currency-rates?base=USD')
            ->assertOk()
            ->assertJsonPath('base', 'USD')
            ->assertJsonPath('rates.EUR', 0.92)
            ->assertJsonPath('rates.IDR', 15800)
            ->assertJsonPath('rates.AED', 3.67);

        Http::assertSent(fn ($request) => str_contains($request->url(), 'open.er-api.com/v6/latest/USD'));
    }

    public function test_currency_rates_reject_invalid_base_codes(): void
    {
        $this->actingAs($this->admin)
            ->getJson('/realtime/currency-rates?base=USDD')
            ->assertUnprocessable();
    }

    public function test_currency_rates_use_a_last_known_good_table_on_provider_failure(): void
    {
        Cache::forget('currency.latest.v2.SGD');
        Cache::forget('currency.latest.last-good.v2.SGD');
        Http::fakeSequence('open.er-api.com/v6/latest/SGD')
            ->push([
                'result' => 'success',
                'base_code' => 'SGD',
                'time_last_update_unix' => 1794268800,
                'rates' => ['SGD' => 1, 'IDR' => 12000],
            ])
            ->push(['result' => 'error'], 503);

        $this->actingAs($this->admin)->getJson('/realtime/currency-rates?base=SGD')->assertOk();
        Cache::forget('currency.latest.v2.SGD');

        $this->actingAs($this->admin)
            ->getJson('/realtime/currency-rates?base=SGD')
            ->assertOk()
            ->assertJsonPath('stale', true)
            ->assertJsonPath('rates.IDR', 12000);
    }

    public function test_currency_converter_page_is_available_to_authenticated_users(): void
    {
        $this->actingAs($this->admin)
            ->get('/currency')
            ->assertOk()
            ->assertSee('International Currency Converter')
            ->assertSee('currency-swap')
            ->assertSee('currency-history');
    }

    public function test_authenticated_user_can_poll_live_activity_feed(): void
    {
        $shipment = Shipment::create([
            'shipment_number' => 'CT-TEST-001',
            'customer_id' => $this->customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'CONTAINER_FCL',
            'weight' => 15000,
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'expected_departure' => now()->subDays(2),
            'expected_arrival' => now()->addDays(5),
            'delay_severity' => 'NONE',
        ]);

        TrackingEvent::create([
            'shipment_id' => $shipment->id,
            'location_name' => 'Suez Canal',
            'status' => Shipment::STATUS_IN_TRANSIT,
            'event_time' => now(),
            'latitude' => 30.5,
            'longitude' => 32.3,
            'description' => 'Vessel transit authorized through canal.',
            'created_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)->getJson('/realtime/live-feed');

        $response->assertOk()
            ->assertJsonStructure([
                'timestamp',
                'events',
            ])
            ->assertJsonFragment([
                'location' => 'Suez Canal',
                'shipment_number' => 'CT-TEST-001',
            ]);
    }

    public function test_unauthenticated_request_is_rejected(): void
    {
        $response = $this->getJson('/realtime/dashboard-stats');
        $response->assertUnauthorized();
    }
}
