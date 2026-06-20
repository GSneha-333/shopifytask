# Laravel 12 - CSV to Shopify Product Import System

## Overview

This application allows users to upload CSV files containing product data, process the records asynchronously using Laravel Queues, import products into Shopify, assign products to a Shopify collection, track import statuses, and update existing products based on SKU.

## Features

* CSV File Upload
* CSV Validation
* Laravel Queue Processing
* Shopify REST API Integration
* Product Creation in Shopify
* Product Update Based on SKU
* Shopify Collection Assignment
* Import Status Tracking
* Dashboard for Monitoring Imports
* Error Handling and Status Messages

---

## Setup Instructions

### 1. Clone the Repository

```bash
git clone <repository-url>
cd shopify
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Create Environment File

```bash
cp .env.example .env
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Configure Database

Update the following values in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=shopify_import
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Configure Shopify Credentials

Add Shopify credentials in `.env`:

```env
SHOPIFY_STORE=laravel-import-test.myshopify.com
SHOPIFY_ACCESS_TOKEN=YOUR_ACCESS_TOKEN
SHOPIFY_COLLECTION_ID=464337174767
```

### 7. Run Database Migrations

```bash
php artisan migrate
```

### 8. Create Storage Link

```bash
php artisan storage:link
```

### 9. Start Laravel Application

```bash
php artisan serve
```

Application URL:

```text
http://127.0.0.1:8000
```

### 10. Start Queue Worker

Open a new terminal and run:

```bash
php artisan queue:work
```

This worker processes product imports asynchronously.

---

## Database Structure

### uploads

Stores uploaded CSV file information.

| Column     |
| ---------- |
| id         |
| file_name  |
| file_path  |
| status     |
| created_at |
| updated_at |

### product_imports

Stores imported product information and import status.

| Column             |
| ------------------ |
| id                 |
| upload_id          |
| title              |
| sku                |
| shopify_product_id |
| status             |
| error_message      |
| payload            |
| created_at         |
| updated_at         |

---

## Implementation Overview

### CSV Upload Process

1. User uploads a CSV file.
2. CSV file is stored in the storage folder.
3. CSV data is parsed row by row.
4. Product records are saved in the database.
5. Queue job is dispatched for background processing.

### Queue Processing

The `ProcessShopifyImport` job:

* Reads pending records
* Checks if SKU already exists
* Updates existing Shopify products
* Creates new Shopify products when SKU does not exist
* Assigns products to the configured Shopify collection
* Updates import status and Shopify Product ID

### Shopify Integration

Implemented using Shopify REST APIs.

#### Create Product

```http
POST /admin/api/2025-01/products.json
```

#### Update Product

```http
PUT /admin/api/2025-01/products/{id}.json
```

#### Add Product to Collection

```http
POST /admin/api/2025-01/collects.json
```

---

## Dashboard Features

The dashboard displays:

* Total Records
* Success Count
* Failed Count
* Pending Count
* Product Information
* Shopify Product ID
* Import Status
* Error Messages
* Raw Payload Data

---

## Assumptions and Design Decisions

1. SKU is treated as the unique identifier for products.
2. Products with existing SKUs are updated instead of creating duplicates.
3. Product payload data is stored as JSON for auditing and debugging.
4. Shopify Collection ID is configured through environment variables.
5. Queue processing is used to avoid request timeouts during large imports.
6. Shopify Product ID is stored locally for future updates.

---

## Testing Instructions

### Test Product Creation

1. Start the queue worker:

```bash
php artisan queue:work
```

2. Upload a CSV containing new SKUs.
3. Verify:

   * Status changes from Pending to Success.
   * Shopify Product ID is saved.
   * Product is created in Shopify.

### Test Product Update

1. Upload a CSV with an existing SKU.
2. Modify product title or price.
3. Upload the CSV again.
4. Verify:

   * Existing Shopify product is updated.
   * No duplicate product is created.
   * Status displays "Product updated successfully".

### Test Failure Scenario

1. Use invalid Shopify credentials.
2. Upload a CSV file.
3. Verify:

   * Status changes to Failed.
   * Error message is stored in the database.

---

## Technologies Used

* Laravel 12
* PHP 8.x
* MySQL
* Shopify REST API
* Laravel Queues
* Blade Templates
* HTML/CSS

---

