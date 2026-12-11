<?php

declare(strict_types=1);

namespace RobMellett\BigcommerceHttp\Tests\Requests;

use RobMellett\BigcommerceHttp\Connectors\ManagementApiConnector;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\CreateAbsoluteInventoryAdjustmentRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\CreateLocationMetafieldRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\CreateRelativeInventoryAdjustmentRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\DeleteLocationsMetafieldsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\DeleteLocationsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\GetInventoryItemsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\GetLocationInventoryItemsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\UpdateLocationInventoryItemsRequest;
use RobMellett\BigcommerceHttp\Requests\Management\Inventory\UpdateLocationMetafieldRequest;
use RobMellett\BigcommerceHttp\Tests\TestCase;
use Saloon\Enums\Method;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;

/**
 * Behavioural tests for the Inventory API requests: the structural sweep in
 * RequestClassesTest already covers that every class resolves an endpoint,
 * so these focus on the URLs, query strings and payloads actually sent.
 */
class InventoryRequestsTest extends TestCase
{
    private ManagementApiConnector $connector;

    private MockClient $mockClient;

    protected function setUp(): void
    {
        parent::setUp();

        $this->mockClient = new MockClient([
            '*' => MockResponse::make(['data' => []], 200),
        ]);

        $this->connector = new ManagementApiConnector(storeHash: 'abc123', accessToken: 'token');
        $this->connector->withMockClient($this->mockClient);
    }

    public function test_it_lists_inventory_items_across_locations(): void
    {
        $this->connector->send(new GetInventoryItemsRequest(
            queryParams: ['sku' => 'RE-130,RE-131', 'location_id' => '1'],
        ));

        $pending = $this->lastPendingRequest();

        $this->assertSame(Method::GET, $pending->getMethod());
        $this->assertSame('https://api.bigcommerce.com/stores/abc123/v3/inventory/items', $pending->getUrl());
        $this->assertSame(['sku' => 'RE-130,RE-131', 'location_id' => '1'], $pending->query()->all());
    }

    public function test_it_lists_inventory_items_at_a_location(): void
    {
        $this->connector->send(new GetLocationInventoryItemsRequest(
            locationId: 2,
            queryParams: ['sku:in' => 'RE-130'],
        ));

        $pending = $this->lastPendingRequest();

        $this->assertSame('https://api.bigcommerce.com/stores/abc123/v3/inventory/locations/2/items', $pending->getUrl());
        $this->assertSame(['sku:in' => 'RE-130'], $pending->query()->all());
    }

    public function test_it_wraps_location_inventory_settings_in_a_settings_key(): void
    {
        $settings = [['identity' => ['sku' => 'RE-130'], 'safety_stock' => 1]];

        $this->connector->send(new UpdateLocationInventoryItemsRequest(locationId: 2, settings: $settings));

        $pending = $this->lastPendingRequest();

        $this->assertSame(Method::PUT, $pending->getMethod());
        $this->assertSame(['settings' => $settings], $pending->body()?->all());
    }

    public function test_it_sends_an_absolute_adjustment_with_a_reason(): void
    {
        $items = [['location_id' => 1, 'sku' => 'RE-130', 'quantity' => 10]];

        $this->connector->send(new CreateAbsoluteInventoryAdjustmentRequest(items: $items, reason: 'Stocktake'));

        $pending = $this->lastPendingRequest();

        $this->assertSame(Method::PUT, $pending->getMethod());
        $this->assertSame('https://api.bigcommerce.com/stores/abc123/v3/inventory/adjustments/absolute', $pending->getUrl());
        $this->assertSame(['items' => $items, 'reason' => 'Stocktake'], $pending->body()?->all());
    }

    public function test_it_omits_the_reason_from_a_relative_adjustment_when_not_given(): void
    {
        $items = [['location_id' => 1, 'sku' => 'RE-130', 'quantity' => -2]];

        $this->connector->send(new CreateRelativeInventoryAdjustmentRequest(items: $items));

        $pending = $this->lastPendingRequest();

        $this->assertSame(Method::POST, $pending->getMethod());
        $this->assertSame('https://api.bigcommerce.com/stores/abc123/v3/inventory/adjustments/relative', $pending->getUrl());
        $this->assertSame(['items' => $items], $pending->body()?->all());
    }

    public function test_it_deletes_locations_by_id(): void
    {
        $this->connector->send(new DeleteLocationsRequest(locationIds: [2, 3]));

        $pending = $this->lastPendingRequest();

        $this->assertSame(Method::DELETE, $pending->getMethod());
        $this->assertSame(['location_id:in' => '2,3'], $pending->query()->all());
    }

    public function test_it_creates_a_location_metafield(): void
    {
        $this->connector->send(new CreateLocationMetafieldRequest(
            locationId: 2,
            namespace: 'Warehouse',
            key: 'Dock',
            value: 'B2',
            permissionSet: 'write',
        ));

        $pending = $this->lastPendingRequest();

        $this->assertSame('https://api.bigcommerce.com/stores/abc123/v3/inventory/locations/2/metafields', $pending->getUrl());
        $this->assertSame([
            'namespace' => 'Warehouse',
            'key' => 'Dock',
            'value' => 'B2',
            'permission_set' => 'write',
        ], $pending->body()?->all());
    }

    public function test_it_only_sends_the_given_fields_when_updating_a_location_metafield(): void
    {
        $this->connector->send(new UpdateLocationMetafieldRequest(locationId: 2, metafieldId: 42, value: 'B3'));

        $pending = $this->lastPendingRequest();

        $this->assertSame('https://api.bigcommerce.com/stores/abc123/v3/inventory/locations/2/metafields/42', $pending->getUrl());
        $this->assertSame(['value' => 'B3'], $pending->body()?->all());
    }

    public function test_it_deletes_location_metafields_in_batch(): void
    {
        $this->connector->send(new DeleteLocationsMetafieldsRequest(ids: [42, 43]));

        $pending = $this->lastPendingRequest();

        $this->assertSame('https://api.bigcommerce.com/stores/abc123/v3/inventory/locations/metafields', $pending->getUrl());
        $this->assertSame([42, 43], $pending->body()?->all());
    }

    private function lastPendingRequest(): PendingRequest
    {
        $pending = $this->mockClient->getLastPendingRequest();

        $this->assertInstanceOf(PendingRequest::class, $pending);

        return $pending;
    }
}
