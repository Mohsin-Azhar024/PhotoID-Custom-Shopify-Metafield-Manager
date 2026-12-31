<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Stores one JSON value in a shop metafield (photoId.custom_key).
 */
class PhotoidController extends Controller
{
    private const NAMESPACE = 'photoId';
    private const KEY = 'custom_key';

    public function index(): View
    {
        $metafield = $this->findMetafield();

        return view('welcome', ['data' => $metafield ? json_decode($metafield['value'], true) : null]);
    }

    /** Create the metafield with example data, unless the shop already has it. */
    public function create(): JsonResponse
    {
        if ($existing = $this->findMetafield()) {
            return response()->json(['message' => 'The metafield already exists.', 'id' => $existing['id']]);
        }

        return $this->result($this->shop()->api()->rest('POST', '/admin/metafields.json', [
            'metafield' => [
                'namespace' => self::NAMESPACE,
                'key' => self::KEY,
                'type' => 'json',
                'value' => json_encode(['m_id' => 'EXAMPLE-ID', 'name' => $this->shop()->name]),
            ],
        ]));
    }

    /** Update the metafield of the current shop with the values m_id and name. */
    public function updateMetafieldData(Request $request): JsonResponse
    {
        $values = $request->validate([
            'm_id' => 'required|string|max:100',
            'name' => 'required|string|max:255',
        ]);

        if (! $metafield = $this->findMetafield()) {
            return response()->json(['message' => 'No metafield found. Create it first.'], 404);
        }

        return $this->result($this->shop()->api()->rest('PUT', "/admin/metafields/{$metafield['id']}.json", [
            'metafield' => ['id' => $metafield['id'], 'type' => 'json', 'value' => json_encode($values)],
        ]));
    }

    private function shop()
    {
        return Auth::user();
    }

    private function findMetafield(): ?array
    {
        $response = $this->shop()->api()->rest('GET', '/admin/metafields.json', [
            'namespace' => self::NAMESPACE,
            'key' => self::KEY,
        ]);

        foreach ($response['body']['metafields'] ?? [] as $metafield) {
            if ($metafield['namespace'] === self::NAMESPACE && $metafield['key'] === self::KEY) {
                return ['id' => $metafield['id'], 'value' => $metafield['value']];
            }
        }

        return null;
    }

    private function result(array $response): JsonResponse
    {
        if (! empty($response['errors'])) {
            return response()->json(['message' => 'Shopify did not accept the request.'], 502);
        }

        return response()->json(['metafield' => $response['body']['metafield'] ?? null]);
    }
}
