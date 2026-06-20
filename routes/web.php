<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductImportController;
use App\Models\ProductImport;
use Illuminate\Support\Facades\Http;

Route::get('/', function () {
    return view('upload');
});

Route::post('/upload', [
    ProductImportController::class,
    'upload'
])->name('upload.csv');

Route::get('/dashboard', function () {

    $products = ProductImport::latest()->get();

    $totalRecords = ProductImport::count();

    $successCount = ProductImport::where(
        'status',
        'success'
    )->count();

    $failedCount = ProductImport::where(
        'status',
        'failed'
    )->count();

    $pendingCount = ProductImport::where(
        'status',
        'pending'
    )->count();

    return view('dashboard', compact(
        'products',
        'totalRecords',
        'successCount',
        'failedCount',
        'pendingCount'
    ));
});