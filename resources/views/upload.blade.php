<!DOCTYPE html>
<html>
<head>
    <title>Shopify CSV Import</title>
</head>
<body>

<h2>Upload CSV File</h2>

@if(session('success'))
    <p style="color:green">
        {{ session('success') }}
    </p>
@endif

<form action="{{ route('upload.csv') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <input type="file"
           name="csv_file"
           accept=".csv">

    <button type="submit">
        Upload
    </button>

</form>

</body>
</html>