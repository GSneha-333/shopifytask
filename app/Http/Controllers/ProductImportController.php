<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Upload;
use App\Models\ProductImport;
use App\Jobs\ProcessShopifyImport;

class ProductImportController extends Controller
{
    public function upload(Request $request)
{
    $request->validate([
        'csv_file' => 'required|mimes:csv,txt'
    ]);

    $file = $request->file('csv_file');

    $fileName = time().'_'.$file->getClientOriginalName();

    $filePath = $file->storeAs(
        'imports',
        $fileName,
        'public'
    );

    $upload = Upload::create([
        'file_name' => $fileName,
        'file_path' => $filePath,
        'status' => 'pending'
    ]);

    $csvPath = storage_path(
        'app/public/'.$filePath
    );

    $rows = array_map(
        'str_getcsv',
        file($csvPath)
    );

    $header = array_shift($rows);

    foreach ($rows as $row) {

    $data = array_combine(
        $header,
        $row
    );

    $sku = $data['Variant SKU'] ?? '';

    $existingProduct = ProductImport::where(
        'sku',
        $sku
    )->first();

    if ($existingProduct) {

        $existingProduct->update([
            'upload_id' => $upload->id,
            'title' => $data['Title'] ?? '',
            'status' => 'pending',
            'payload' => $data,
            'error_message' => null
        ]);

    } else {

        ProductImport::create([
            'upload_id' => $upload->id,
            'title' => $data['Title'] ?? '',
            'sku' => $sku,
            'status' => 'pending',
            'payload' => $data
        ]);
    }
}
    ProcessShopifyImport::dispatch();

    return back()->with(
        'success',
        'CSV uploaded and products imported.'
    );
}
}