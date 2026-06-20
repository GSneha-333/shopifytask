<?php

namespace App\Jobs;

use App\Models\ProductImport;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
 

class ProcessShopifyImport implements ShouldQueue
{
    use Queueable;

    public function __construct()
    {
        //
    }

    public function handle(): void
{
    $shopify = new \App\Services\ShopifyService();

    $products = ProductImport::where(
        'status',
        'pending'
    )->get();

    foreach ($products as $product) {

        try {

            $product->update([
                'status' => 'processing'
            ]);

            $sku = $product->sku;

            // Check in our database if SKU already exists
            $existingRecord = ProductImport::where('sku', $sku)
                ->whereNotNull('shopify_product_id')
                ->where('status', 'success')
                ->first();

            if ($existingRecord) {

                // Update existing Shopify product

                $shopify->updateProduct(
                    $existingRecord->shopify_product_id,
                    $product->payload
                );

                $product->update([
                    'status' => 'success',
                    'shopify_product_id' => $existingRecord->shopify_product_id,
                    'error_message' => 'Product updated successfully'
                ]);

            } else {

                // Create new Shopify product

                $response = $shopify->createProduct(
                    $product->payload
                );

                if (isset($response['product']['id'])) {

                    $productId = $response['product']['id'];

                    // Add product to collection
                    $shopify->addProductToCollection($productId);

                    $product->update([
                        'status' => 'success',
                        'shopify_product_id' => $productId,
                        'error_message' => 'Product created successfully'
                    ]);

                } else {

                    $product->update([
                        'status' => 'failed',
                        'error_message' => json_encode($response)
                    ]);
                }
            }

        } catch (\Exception $e) {

            $product->update([
                'status' => 'failed',
                'error_message' => $e->getMessage()
            ]);
        }
    }
}
}