<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>
</head>
<body>

<h1>Data Produk</h1>

<a href="{{ route('product.create') }}">+ Tambah Produk</a>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@if(session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif

<table border="1" cellpadding="10">
    <tr>
        <th>Nama</th>
        <th>SKU</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
        <th>Beli</th>
    </tr>

    @foreach($products as $product)
    <tr>
        <td>{{ $product->name }}</td>
        <td>{{ $product->sku }}</td>
        <td>Rp {{ number_format($product->price) }}</td>
        <td>{{ $product->stock }}</td>

        <!-- EDIT & DELETE -->
        <td>
            <a href="{{ route('product.edit', $product->id) }}">Edit</a>

            <form action="{{ route('product.destroy', $product->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td>

        <!-- 🛒 CHECKOUT -->
        <td>
            <form action="{{ route('checkout') }}" method="POST">
                @csrf

                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <input type="number" name="quantity" value="1" min="1" style="width:60px;">

                <button type="submit">🛒 Beli</button>
            </form>
        </td>

    </tr>
    @endforeach

</table>

</body>
</html>