<!DOCTYPE html>
<html>
<head>
    <title>Shopify Product Import Dashboard</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>

        body{
            font-family: Arial, sans-serif;
            background:#f5f5f5;
            padding:20px;
            margin:0;
        }

        .container{
            max-width:1400px;
            margin:auto;
        }

        h2{
            margin-bottom:20px;
        }

        .stats{
            display:flex;
            gap:20px;
            margin-bottom:20px;
            flex-wrap:wrap;
        }

        .card{
            background:#fff;
            padding:20px;
            border-radius:8px;
            box-shadow:0 2px 8px rgba(0,0,0,.1);
            min-width:200px;
        }

        .card h3{
            margin:0;
            font-size:16px;
            color:#666;
        }

        .card p{
            font-size:28px;
            font-weight:bold;
            margin:10px 0 0;
        }

        .upload-btn{
            background:#007bff;
            color:white;
            border:none;
            padding:12px 20px;
            border-radius:5px;
            cursor:pointer;
            font-size:14px;
        }

        .upload-btn:hover{
            background:#0056b3;
        }

        .submit-btn{
            background:green;
            color:white;
            border:none;
            padding:10px 18px;
            border-radius:5px;
            cursor:pointer;
        }

        .upload-card{
            background:white;
            padding:20px;
            border-radius:8px;
            margin-bottom:20px;
            box-shadow:0 2px 8px rgba(0,0,0,.1);
        }

        .table-wrapper{
            overflow-x:auto;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:#fff;
        }

        th{
            background:#343a40;
            color:#fff;
            padding:12px;
            text-align:left;
        }

        td{
            padding:10px;
            border:1px solid #ddd;
            vertical-align:top;
        }

        tr:nth-child(even){
            background:#f8f9fa;
        }

        .success{
            color:green;
            font-weight:bold;
        }

        .failed{
            color:red;
            font-weight:bold;
        }

        .pending{
            color:orange;
            font-weight:bold;
        }

        .processing{
            color:blue;
            font-weight:bold;
        }

        .payload-box{
            max-width:350px;
            max-height:180px;
            overflow:auto;
            background:#f4f4f4;
            padding:10px;
            border-radius:5px;
            font-size:12px;
        }

        .alert-success{
            background:#d4edda;
            color:#155724;
            padding:12px;
            border-radius:5px;
            margin-bottom:15px;
        }

        .alert-error{
            background:#f8d7da;
            color:#721c24;
            padding:12px;
            border-radius:5px;
            margin-bottom:15px;
        }

    </style>
</head>

<body>

<div class="container">

    <h2>Shopify Product Import Dashboard</h2>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    <div style="margin-bottom:20px;">

        <button onclick="toggleUploadForm()" class="upload-btn">
            Upload CSV
        </button>

    </div>

    <div id="uploadForm" style="display:none;" class="upload-card">

        <form action="{{ route('upload.csv') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div style="margin-bottom:15px;">
                <input type="file"
                       name="csv_file"
                       accept=".csv"
                       required>
            </div>

            <button type="submit" class="submit-btn">
                Upload File
            </button>

        </form>

    </div>

    <div class="stats">

        <div class="card">
            <h3>Total Records</h3>
            <p>{{ $totalRecords }}</p>
        </div>

        <div class="card">
            <h3>Success</h3>
            <p>{{ $successCount }}</p>
        </div>

        <div class="card">
            <h3>Failed</h3>
            <p>{{ $failedCount }}</p>
        </div>

        <div class="card">
            <h3>Pending</h3>
            <p>{{ $pendingCount }}</p>
        </div>

    </div>

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    
                    <th>Title</th>
                    <th>Vendor</th>
                    <th>Product Type</th>
                    <th>Price</th>
                    <th>SKU</th>
                    <th>Shopify Product ID</th>
                    <th>Status</th>
                    <!-- <th>Error Message</th> -->
                    <th>Payload</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>

            @forelse($products as $product)

                <tr>

                    <td>{{ $product->id }}</td>

                    

                    <td>{{ $product->payload['Title'] ?? '-' }}</td>

                    <td>{{ $product->payload['Vendor'] ?? '-' }}</td>

                    <td>{{ $product->payload['Product Type'] ?? '-' }}</td>

                    <td>{{ $product->payload['Variant Price'] ?? '-' }}</td>

                    <td>{{ $product->sku }}</td>

                    <td>{{ $product->shopify_product_id }}</td>

                    <td class="{{ $product->status }}">
                        {{ ucfirst($product->status) }}
                    </td>

                    <!-- <td>{{ $product->error_msg }}</td> -->

                    <td>
                        <div class="payload-box">
                            <pre>{{ json_encode($product->payload, JSON_PRETTY_PRINT) }}</pre>
                        </div>
                    </td>

                    <td>{{ $product->created_at }}</td>

                </tr>

            @empty

                <tr>
                    <td colspan="12" style="text-align:center;">
                        No Records Found
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

<script>

function toggleUploadForm()
{
    let form = document.getElementById('uploadForm');

    if(form.style.display === 'none')
    {
        form.style.display = 'block';
    }
    else
    {
        form.style.display = 'none';
    }
}

</script>

</body>
</html>