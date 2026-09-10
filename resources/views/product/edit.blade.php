<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
</head>
<body>

<h1>Edit Produk</h1>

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

<form action="{{ route('product.update', $product->id) }}" method="POST">
    @csrf
    @method('PUT')

    <p>
        Nama:<br>
        <input type="text" name="name" value="{{ $product->name }}">
    </p>

    <p>
        SKU:<br>
        <input type="text" name="sku" value="{{ $product->sku }}">
    </p>

    <p>
        Harga:<br>
        <input type="number" name="price" value="{{ $product->price }}">
    </p>

    <p>
        Stok:<br>
        <input type="number" name="stock" value="{{ $product->stock }}">
    </p>

    <button type="submit">Update</button>
</form>

</body>
</html>