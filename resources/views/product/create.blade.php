<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
</head>
<body>

<h1>Tambah Produk</h1>

<a href="{{ route('product.index') }}">← Kembali</a>

@if($errors->any())
    <div style="color:red">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('product.store') }}" method="POST">
    @csrf

    <p>
        Nama:<br>
        <input type="text" name="name">
    </p>

    <p>
        SKU:<br>
        <input type="text" name="sku">
    </p>

    <p>
        Harga:<br>
        <input type="number" name="price">
    </p>

    <p>
        Stok:<br>
        <input type="number" name="stock">
    </p>

    <button type="submit">Simpan</button>
</form>

</body>
</html>