<!DOCTYPE html>
<html>
<head>
    <title>Data Orders</title>
</head>
<body style="font-family: Arial; background:#f4f4f4; padding:20px;">

<div style="background:white; padding:20px; border-radius:10px;">

    <h1>📦 Data Orders</h1>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <table border="1" cellpadding="10" width="100%">
        <tr style="background:#333; color:white;">
            <th>ID</th>
            <th>Invoice</th>
            <th>User ID</th>
            <th>Total</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>

        @forelse($orders as $order)
        <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->invoice_number }}</td>
            <td>{{ $order->user_id }}</td>
            <td>Rp {{ number_format($order->total_price) }}</td>
            <td>{{ $order->status }}</td>
            <td>{{ $order->created_at }}</td>

            <!-- 🔥 DETAIL BUTTON -->
            <td>
                <a href="{{ route('orders.show', $order->id) }}"
                   style="padding:5px 10px; background:blue; color:white; text-decoration:none; border-radius:5px;">
                   Detail
                </a>
            </td>

        </tr>
        @empty
        <tr>
            <td colspan="7">Belum ada data order</td>
        </tr>
        @endforelse

    </table>

</div>

</body>
</html>