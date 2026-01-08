@extends('layouts.app')

@section('title','Track Order')

@section('content')
<main class="container mx-auto px-4 py-12">

    <!-- Track Order Form -->
    <div class="flex justify-center mb-10">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-6">
            <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">
                Track Your Order
            </h2>

            <form action="{{ route('track.order') }}" method="GET" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Invoice ID
                    </label>
                    <input
                        type="text"
                        name="invoice_id"
                        value="{{ request('invoice_id') }}"
                        required
                        placeholder="Enter your invoice ID"
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-primary focus:outline-none">
                </div>

                <button
                    type="submit"
                    class="w-full bg-primary hover:bg-red-700 text-white font-semibold py-3 rounded-lg transition">
                    Track Order
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-4">
                Enter your invoice ID to track your order.
            </p>
        </div>
    </div>

    @if(isset($order))
    <!-- Order Details -->
    <div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-xl p-6 md:p-8">

        <!-- Customer & Status -->
        <div class="grid md:grid-cols-2 gap-6 mb-6">
            <div class="text-sm text-gray-700 space-y-1">
                <p><strong>Customer:</strong> {{ $order->user->name ?? 'Guest' }}</p>
                <p><strong>Phone:</strong> {{ $order->user->phone ?? 'N/A' }}</p>
                <p><strong>Address:</strong> {{ $order->user->address ?? 'N/A' }}</p>
            </div>

            <div class="text-sm text-gray-700 space-y-1 md:text-right">
                <p><strong>Delivery Area:</strong> {{ $order->delivery_area ?? 'N/A' }}</p>
                <p>
                    <strong>Status:</strong>
                    <span class="inline-block px-3 py-1 rounded-full bg-blue-100 text-blue-700 capitalize">
                        {{ $order->status }}
                    </span>
                </p>
                <p>
                    <strong>Payment:</strong>
                    <span class="inline-block px-3 py-1 rounded-full bg-green-100 text-green-700 capitalize">
                        {{ $order->payment_status }}
                    </span>
                </p>
            </div>
        </div>

        <!-- Order Items -->
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            Ordered Products
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full border border-gray-200 rounded-lg text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left">#</th>
                        <th class="px-4 py-2 text-left">Product</th>
                        <th class="px-4 py-2 text-center">Qty</th>
                        <th class="px-4 py-2 text-right">Price</th>
                        <th class="px-4 py-2 text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->orderItems as $item)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $loop->iteration }}</td>
                        <td class="px-4 py-2">{{ $item->product->name ?? 'Product' }}</td>
                        <td class="px-4 py-2 text-center">{{ $item->quantity }}</td>
                        <td class="px-4 py-2 text-right">{{ number_format($item->price,2) }}</td>
                        <td class="px-4 py-2 text-right">
                            {{ number_format($item->price * $item->quantity,2) }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Summary -->
        <div class="mt-6 flex justify-end">
            <div class="w-full md:w-1/2 bg-gray-50 rounded-xl p-4 text-sm">
                <div class="flex justify-between py-1">
                    <span>Total</span>
                    <span>{{ number_format($order->total,2) }}</span>
                </div>
                <div class="flex justify-between py-1">
                    <span>Paid</span>
                    <span>{{ number_format($order->paid ?? 0,2) }}</span>
                </div>
                <div class="flex justify-between py-1">
                    <span>Due</span>
                    <span>{{ number_format($order->total - ($order->paid ?? 0),2) }}</span>
                </div>
                <div class="flex justify-between py-1">
                    <span>Delivery</span>
                    <span>{{ number_format($order->delivery_charge,2) }}</span>
                </div>
                <div class="flex justify-between py-1">
                    <span>Coupon</span>
                    <span>{{ number_format($order->coupon ?? 0,2) }}</span>
                </div>
            </div>
        </div>

    </div>
    @else
    <p class="text-center text-red-600 font-semibold mt-8">
        ❌ Order not found
    </p>
    @endif

</main>

@endsection