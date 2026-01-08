@extends('layouts.app')

@section('title','All Products')

@section('content')
<main class="container mx-auto">

    <h2 class="text-left mt-8 section-title text-dark rounded border-bottom">
        {{ $categoryName }}
    </h2>
    <!-- ALl products -->
    <section class="my-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8">

            @foreach ($products as $product)
            <div
                class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col group relative border border-gray-200 hover:shadow-xl transition-shadow duration-300">


                <!-- Image Container -->
                <a href="{{ route('product.single',$product->slug) }}">
                <div
                    class="relative p-4 flex items-center justify-center bg-white h-48">

                    <img
                        src="{{ Storage::url($product->featured_image_1) }}"
                        alt="{{ $product->name }}"
                        class="w-full h-full object-contain" />
                </div>
                </a>
                <!-- Product Info -->
                <div class="p-4 flex flex-col flex-grow">
                    <!-- Title -->
                    <h3
                        class="text-sm font-medium text-gray-800 text-center mb-2 line-clamp-2 min-h-[2.5rem]">
                        <a href="{{ route('product.single',$product->slug) }}">{{ $product->name }}</a>
                    </h3>

                    <!-- Price -->
                    <!-- Price -->
                    <div class="flex mb-1 justify-center">
                        <p class="text-lg font-bold text-dark text-center"><del style="font-size: 14px;">{{currency()}} {{ number_format($product->regular_price, 2) }}</del></p>
                        <p class="text-lg font-bold text-primary text-center ms-2">{{currency()}} {{ number_format($product->sale_price, 2) }}</p>
                    </div>
                    <p class="mb-3 text-center" style="color:green;font-size:14px;font-weight:500">(Point : {{$product->point}})</p>


                    <!-- Quantity -->
                    <div class="flex items-center justify-center gap-3 mb-3">
                        <button onclick="decrementQuantity(this)"
                            class="w-8 h-8 flex items-center justify-center border-2 border-gray-300 rounded">
                            -
                        </button>

                        <input type="text" value="1" readonly
                            class="product-qty w-12 h-8 text-center border-2 border-gray-300 rounded font-medium">

                        <button onclick="incrementQuantity(this)"
                            class="w-8 h-8 flex items-center justify-center border-2 border-gray-300 rounded">
                            +
                        </button>
                    </div>

                    <!-- Add to Cart Button -->
                    <button
                        class="order-now w-full bg-primary text-white font-bold py-2 px-4 rounded"
                        data-id="{{ $product->id }}"
                        data-name="{{ $product->name }} - ({{ $product->unit }})"
                        data-price="{{ $product->sale_price }}"
                        data-image="{{ Storage::url($product->featured_image_1) }}">
                        ADD TO CART
                    </button>
                </div>
            </div>
            @endforeach

        </div>
    </section>
</main>


@endsection