<div class="space-y-2">
    <p><strong>Order ID:</strong> {{ $order->order_id }}</p>
    <p><strong>Total:</strong> ৳ {{ number_format($order->total, 2) }}</p>
    <p><strong>Paid:</strong> ৳ {{ number_format($order->paid ?? 0, 2) }}</p>
    <p><strong>Payment Date:</strong> {{ $order->payment_date ? \Carbon\Carbon::parse($order->payment_date)->format('d/m/Y') : '-' }}</p>
    <p><strong>Status:</strong> {{ $order->status }}</p>

    <h4 class="mt-4 font-semibold">Order Items</h4>
    <table class="w-full text-sm border border-gray-200">
        <thead>
            <tr class="bg-gray-100">
                <th class="px-2 py-1 border">Product</th>
                <th class="px-2 py-1 border">Quantity</th>
                <th class="px-2 py-1 border">Price</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->orderItems as $item)
            <tr>
                <td class="px-2 py-1 border">{{ $item->product->name ?? 'N/A' }} @if($item->product_variant_id) ({{$item->product_variant_id}}) @endif</td>
                <td class="px-2 py-1 border">{{ $item->quantity }}</td>
                <td class="px-2 py-1 border">৳ {{ number_format($item->price, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>