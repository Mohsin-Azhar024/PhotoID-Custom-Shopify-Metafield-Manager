<?php

namespace Tests\Feature;

use App\Http\Controllers\PhotoidController;
use App\Models\User;
use Gnikyt\BasicShopifyAPI\BasicShopifyAPI;
use Gnikyt\BasicShopifyAPI\ResponseAccess;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

/** Uses a simulated Shopify API, so no shop and no key are needed. */
class MetafieldTest extends TestCase
{
    private array $calls = [];

    private function shopWith(array $metafields): PhotoidController
    {
        $api = \Mockery::mock(BasicShopifyAPI::class);
        $api->shouldReceive('rest')->andReturnUsing(function (string $method, string $path, array $data = []) use ($metafields) {
            $this->calls[] = [$method, $path, $data];
            $body = $method === 'GET' ? ['metafields' => $metafields] : ['metafield' => $data['metafield']];

            return ['errors' => false, 'body' => new ResponseAccess($body)];
        });
        $shop = \Mockery::mock(User::class)->makePartial();
        $shop->shouldReceive('api')->andReturn($api);
        $shop->name = 'example.myshopify.com';
        $this->actingAs($shop);

        return new PhotoidController();
    }

    private array $saved = ['id' => 5, 'namespace' => 'photoId', 'key' => 'custom_key', 'value' => '{"m_id":"A","name":"Shop"}'];

    public function test_the_metafield_is_read(): void
    {
        $this->assertSame(['m_id' => 'A', 'name' => 'Shop'], $this->shopWith([$this->saved])->index()->getData()['data']);
        $this->assertNull($this->shopWith([])->index()->getData()['data']);
    }

    public function test_it_is_created_only_once(): void
    {
        $this->shopWith([])->create();
        $this->assertSame(['GET', 'POST'], array_column($this->calls, 0));

        $this->calls = [];
        $this->shopWith([$this->saved])->create();
        $this->assertSame(['GET'], array_column($this->calls, 0));
    }

    public function test_the_update_uses_the_metafield_of_the_current_shop(): void
    {
        $response = $this->shopWith([$this->saved])->updateMetafieldData(new Request(['m_id' => 'B', 'name' => 'New']));
        $this->assertSame(200, $response->status());
        $this->assertSame(['PUT', '/admin/metafields/5.json'], array_slice($this->calls[1], 0, 2));
        $this->assertSame('{"m_id":"B","name":"New"}', $this->calls[1][2]['metafield']['value']);

        $this->assertSame(404, $this->shopWith([])->updateMetafieldData(new Request(['m_id' => 'B', 'name' => 'New']))->status());
        $this->expectException(ValidationException::class);
        $this->shopWith([$this->saved])->updateMetafieldData(new Request());
    }
}
