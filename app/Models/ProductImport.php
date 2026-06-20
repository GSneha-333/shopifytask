<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImport extends Model
{
   protected $fillable = [
    'upload_id',
    'title',
    'sku',
    'shopify_product_id',
    'status',
    'error_message',
    'payload'
];

protected $casts = [
    'payload' => 'array'
];

    public function upload()
    {
        return $this->belongsTo(Upload::class);
    }
}