<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ShopifyService
{
    protected string $store;
    protected string $token;

    public function __construct()
    {
        $this->store = env('SHOPIFY_STORE');
        $this->token = env('SHOPIFY_ACCESS_TOKEN');
    }

    public function createProduct(array $data)
    {
        $response = Http::withHeaders([
            'X-Shopify-Access-Token' => $this->token,
            'Content-Type' => 'application/json',
        ])->post(
            "https://{$this->store}/admin/api/2025-01/products.json",
            [
                'product' => [
                    'title' => $data['Title'] ?? '',
                    'body_html' => $data['Body (HTML)'] ?? '',
                    'vendor' => $data['Vendor'] ?? '',
                    'product_type' => $data['Type'] ?? '',
                    'tags' => $data['Tags'] ?? '',
                    'variants' => [
                        [
                            'sku' => $data['Variant SKU'] ?? '',
                            'price' => $data['Variant Price'] ?? 0,
                        ]
                    ]
                ]
            ]
        );

        return $response->json();
    }

   public function addProductToCollection($productId)
{
    $response = Http::withHeaders([
        'X-Shopify-Access-Token' => env('SHOPIFY_ACCESS_TOKEN'),
        'Content-Type' => 'application/json',
    ])->post(
        'https://' . env('SHOPIFY_STORE') . '/admin/api/2025-01/collects.json',
        [
            'collect' => [
                'product_id' => $productId,
                'collection_id' => env('SHOPIFY_COLLECTION_ID'),
            ]
        ]
    );

    return [
        'status' => $response->status(),
        'response' => $response->json()
    ];
}


public function getProductBySku($sku)
{
    $response = Http::withHeaders([
        'X-Shopify-Access-Token' => env('SHOPIFY_ACCESS_TOKEN'),
        'Content-Type' => 'application/json',
    ])->get(
        'https://' . env('SHOPIFY_STORE') .
        '/admin/api/2025-01/products.json'
    );

    $products = $response->json()['products'] ?? [];

    foreach ($products as $product) {

        foreach ($product['variants'] as $variant) {

            if (($variant['sku'] ?? '') == $sku) {

                return $product;
            }
        }
    }

    return null;
}

public function updateProduct($productId, $data)
{
    $response = Http::withHeaders([
        'X-Shopify-Access-Token' => env('SHOPIFY_ACCESS_TOKEN'),
        'Content-Type' => 'application/json',
    ])->put(
        'https://' . env('SHOPIFY_STORE') .
        '/admin/api/2025-01/products/' .
        $productId . '.json',
        [
            'product' => [
                'id' => $productId,
                'title' => $data['Title'] ?? '',
                'body_html' => $data['Body HTML'] ?? '',
                'vendor' => $data['Vendor'] ?? '',
                'product_type' => $data['Product Type'] ?? '',
                'tags' => $data['Tags'] ?? '',
            ]
        ]
    );

    return $response->json();
}
}