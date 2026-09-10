<!DOCTYPE html>
<html>
<head>
    <title>Detail Order</title>
</head>
<body>

<h1>📦 Detail Order</h1>

<p><b>Invoice:</b> {{ $order->invoice_number }}</p>
<p><b>Status:</b> {{ $order->status }}</p>
<p><b>Total:</b> Rp {{ number_format($order->total_price) }}</p>

<hr>

<h3>Produk yang dibeli</h3>

<table border="1" cellpadding="10">
    <tr>
        <th>Nama Produk</th>
        <th>Harga</th>
        <th>Qty</th>
        <th>Subtotal</th>
    </tr>

    @foreach($order->items as $item)
    <tr>
        <td>{{ $item->product->name }}</td>
        <td>Rp {{ number_format($item->price) }}</td>
        <td>{{ $item->quantity }}</td>
        <td>Rp {{ number_format($item->price * $item->quantity) }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>