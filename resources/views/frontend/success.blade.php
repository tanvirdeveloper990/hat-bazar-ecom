@extends('layouts.app')


@section('title','Order Success')

@section('content')

<main class="container mx-auto">
    <!-- Success Section -->
    <section class="min-h-screen flex items-center justify-center px-4 py-12">
        <div class="container mx-auto">
            <!-- Success Card -->
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden animate__animated animate__fadeInUp">
                <!-- Success Header with Icon -->
                <div class="bg-gradient-to-r from-green-400 to-green-600 px-6 py-12 text-center relative overflow-hidden">
                    <!-- Decorative circles -->
                    <div
                        class="absolute top-0 left-0 w-32 h-32 bg-white opacity-10 rounded-full -translate-x-16 -translate-y-16">
                    </div>
                    <div
                        class="absolute bottom-0 right-0 w-40 h-40 bg-white opacity-10 rounded-full translate-x-20 translate-y-20">
                    </div>

                    <!-- Success Icon -->
                    <div class="relative inline-block pulse-success">
                        <div
                            class="w-24 h-24 md:w-32 md:h-32 bg-white rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg">
                            <svg class="w-16 h-16 md:w-20 md:h-20" viewBox="0 0 52 52">
                                <circle cx="26" cy="26" r="25" fill="none" stroke="#22c55e" stroke-width="2" />
                                <path class="checkmark" fill="none" stroke="#22c55e" stroke-width="3" stroke-linecap="round"
                                    d="M14 27l8 8 16-16" />
                            </svg>
                        </div>
                    </div>

                    <!-- Success Message -->
                    <h1 class="text-3xl md:text-4xl font-bold text-white mb-3 animate__animated animate__fadeInDown">
                        🎉 অর্ডার সফল হয়েছে!
                    </h1>
                    <p class="text-white text-lg md:text-xl opacity-90 animate__animated animate__fadeInUp animate__delay-1s">
                        Order Placed Successfully!
                    </p>
                </div>

                <!-- Order Details Content -->
                <div class="px-6 md:px-10 py-8">
                    <!-- Thank You Message -->
                    <div class="text-center mb-8">
                        <p class="text-gray-700 text-base md:text-lg">
                            আপনার অর্ডারের জন্য ধন্যবাদ! আমরা শীঘ্রই আপনার পণ্য প্রসেস করব।
                        </p>
                        <p class="text-gray-600 text-sm md:text-base mt-2">
                            Thank you for your order! We'll process it shortly.
                        </p>
                    </div>

                    <!-- Order Information -->
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 mb-6 border border-blue-100">
                        <div class="flex items-center justify-between flex-wrap gap-4 mb-4">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">
                                    অর্ডার নম্বর / Order Number
                                </p>
                                <p class="text-xl md:text-2xl font-bold text-gray-800">
                                    #{{ $data->order_id }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-600 mb-1">তারিখ / Date</p>
                                <p class="text-base font-semibold text-gray-800">
                                    {{ \Carbon\Carbon::parse($data->payment_date)->format('F d, Y') }}

                                </p>
                            </div>
                        </div>

                        <!-- Estimated Delivery -->
                        <div class="flex items-center gap-3 bg-white rounded-lg p-4 shadow-sm">
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-truck text-green-600 text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">
                                    আনুমানিক ডেলিভারি / Estimated Delivery
                                </p>
                                <p class="text-base md:text-lg font-bold text-green-600">
                                    2-3 দিনের মধ্যে / Within 2-3 Days
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Customer Details -->
                    <div class="grid md:grid-cols-2 gap-6 mb-6">
                        <!-- Shipping Address -->
                        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-map-marker-alt text-blue-600"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-800">
                                    শিপিং ঠিকানা / Shipping Address
                                </h3>
                            </div>
                            <div class="space-y-2 text-sm md:text-base text-gray-700">
                                <p class="font-semibold text-gray-900">{{ $data->user->name }}</p>
                                <p>{{ $data->user->address }}</p>
                                <p class="flex items-center gap-2 mt-3">
                                    <i class="fas fa-phone text-gray-500"></i>
                                    <span>{{ $data->user->phone }}</span>
                                </p>
                                <!-- @if($data->user->email)
                                <p class="flex items-center gap-2">
                                    <i class="fas fa-envelope text-gray-500"></i>
                                    <span>{{ $data->user->email }}</span>
                                </p>
                                @endif -->
                            </div>
                        </div>

                        <!-- Payment Details -->
                        <!-- Payment Details -->
                        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-credit-card text-green-600"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-800">
                                    পেমেন্ট তথ্য / Payment Info
                                </h3>
                            </div>
                            <div class="space-y-3">
                                <div class="flex justify-between text-sm md:text-base">
                                    <span class="text-gray-600">পেমেন্ট পদ্ধতি / Method:</span>
                                    <span class="font-semibold text-gray-800">{{ ucfirst($data->payment_method) }}</span>
                                </div>
                                @php
                                $subtotal = $data->orderItems->sum(function($item) {
                                return $item->price * $item->quantity;
                                });
                                @endphp
                                <div class="flex justify-between text-sm md:text-base">
                                    <span class="text-gray-600">মোট পণ্য / Subtotal:</span>
                                    <span class="text-gray-800">{{ currency() }}{{ number_format($subtotal, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-sm md:text-base">
                                    <span class="text-gray-600">শিপিং চার্জ / Shipping:</span>
                                    <span class="text-green-600 font-medium">{{ currency() }}{{ number_format($data->delivery_charge, 2) }}</span>
                                </div>
                                @if($data->coupon && $data->coupon > 0)
                                <div class="flex justify-between text-sm md:text-base">
                                    <span class="text-gray-600">কুপন ডিসকাউন্ট / Coupon:</span>
                                    <span class="text-red-600 font-medium">- {{ currency() }}{{ number_format($data->coupon, 2) }}</span>
                                </div>
                                @endif
                                <div class="border-t border-gray-300 pt-3 flex justify-between">
                                    <span class="font-semibold text-gray-800 text-base md:text-lg">মোট / Total:</span>
                                    <span class="font-bold text-green-600 text-xl md:text-2xl">{{ currency() }}{{ number_format($data->total, 2) }}</span>
                                </div>
                                <div class="text-sm text-gray-500 mt-2">
                                    Payment Date: {{ \Carbon\Carbon::parse($data->payment_date)->format('F j, Y') }}
                                </div>
                            </div>
                        </div>


                    </div>

                    <!-- Order Items -->
                    <!-- Order Items -->
                    <div class="bg-gray-50 rounded-xl p-6 border border-gray-200 mb-6">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-shopping-bag text-purple-600"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-800">
                                অর্ডার করা পণ্য / Order Items
                            </h3>
                        </div>

                        @foreach($data->orderItems as $item)
                        <!-- Product Item -->
                        <div class="flex flex-col md:flex-row gap-4 bg-white rounded-lg p-4 shadow-sm mb-3">
                            <div class="w-20 h-20 md:w-24 md:h-24 flex-shrink-0 bg-gray-100 rounded-lg overflow-hidden">
                                <img src="{{ Storage::url($item->product->featured_image_1) }}" alt="{{ $item->product->name ?? 'Product' }}" class="w-full h-full object-cover" />
                            </div>
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-800 text-sm md:text-base mb-2">
                                    {{ $item->product->name ?? 'Product Name' }}
                                </h4>
                                <div class="flex flex-wrap gap-2 mb-2">
                                    @if($item->product_variant_id)
                                    <span class="bg-gray-100 px-2 py-1 rounded text-xs">
                                        <i class="fas fa-ruler-combined text-gray-600"></i> Size: {{ $item->product_variant_id ?? '-' }}
                                    </span>
                                    <!-- <span class="bg-gray-100 px-2 py-1 rounded text-xs">
                                        <i class="fas fa-palette text-gray-600"></i> Color: {{ $item->variant->color ?? '-' }}
                                    </span> -->
                                    @endif
                                    <span class="bg-gray-100 px-2 py-1 rounded text-xs">
                                        Qty: {{ $item->quantity }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-2">
                                    @if($item->product->original_price)
                                    <span class="text-sm line-through text-gray-400">{{ currency() }}{{ number_format($item->product->original_price, 2) }}</span>
                                    @endif
                                    <span class="text-base md:text-lg font-bold text-gray-900">{{ currency() }}{{ number_format($item->price, 2) }}</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>



                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 mt-8">
                        <a href="{{ route('track.order') }}"
                            class="flex-1 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-semibold py-4 rounded-lg transition-all text-center shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                            <i class="fas fa-box mr-2"></i>
                            ট্র্যাক অর্ডার / Track Order
                        </a>
                        <a href="/"
                            class="flex-1 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold py-4 rounded-lg transition-all text-center shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                            <i class="fas fa-shopping-cart mr-2"></i>
                            আরও কিনুন / Continue Shopping
                        </a>
                    </div>

                    <!-- Support Section -->
                    <div
                        class="mt-8 text-center p-6 bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl border border-gray-200">
                        <p class="text-gray-700 mb-3">
                            <i class="fas fa-headset text-blue-600 text-xl mr-2"></i>
                            কোন সাহায্যের প্রয়োজন? / Need Help?
                        </p>
                        <div class="flex flex-wrap justify-center gap-4 text-sm">
                            <a href="tel:{{ $setting->phone_one }}" class="text-blue-600 hover:text-blue-800 font-medium flex items-center gap-1">
                                <i class="fas fa-phone"></i> কল করুন / Call: {{ $setting->phone_one }}
                            </a>
                            <a href="mailto:{{ $setting->email_one }}" class="text-blue-600 hover:text-blue-800 font-medium flex items-center gap-1">
                                <i class="fas fa-envelope"></i> Email: {{ $setting->email_one }}
                            </a>
                            <a href="https://wa.me/{{ $setting->phone_one }}" target="_blank"
                                class="text-green-600 hover:text-green-800 font-medium flex items-center gap-1">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Social Share (Optional) -->
            <div class="text-center mt-8 animate__animated animate__fadeInUp animate__delay-2s">
                <p class="text-gray-600 mb-3">Share your happiness!</p>
                <div class="flex justify-center gap-3">
                    <a href="{{ $setting->facebook }}"
                        class="w-12 h-12 bg-blue-500 hover:bg-blue-600 text-white rounded-full flex items-center justify-center transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="{{ $setting->twitter }}"
                        class="w-12 h-12 bg-blue-400 hover:bg-blue-500 text-white rounded-full flex items-center justify-center transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="{{ $setting->instagram }}"
                        class="w-12 h-12 bg-pink-600 hover:bg-pink-700 text-white rounded-full flex items-center justify-center transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

</main>


@endsection