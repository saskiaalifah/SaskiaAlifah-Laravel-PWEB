<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>
</head>
<body>
    <h1>Daftar Produk</h1>
    <ul>
        @foreach ($products as $product)
            <li>{{ $product->name }} - Rp{{ number_format($product->price) }} - {{ $product->description }}</li>
        @endforeach
    </ul>
</body>
</html>