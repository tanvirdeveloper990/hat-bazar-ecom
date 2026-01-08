@extends('layouts.app')
@section('title', $item->slug)


@section('content')

<main class="container mx-auto">
    <!-- Product Details Section -->
    <section class="px-4 py-6 md:py-12">
        <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">
            <!-- Left Side - Product Images -->
            <div class="w-full lg:w-1/2">
                <!-- Main Product Image with SALE Badge -->
                <!-- Main Product Image -->
                <div class="relative bg-white rounded-lg shadow-md overflow-hidden mb-4">
                    <div class="absolute top-4 left-4 z-10">
                        <span class="bg-primary text-white text-xs font-bold px-3 py-1.5 rounded-lg shadow-lg">SALE</span>
                    </div>

                    <div id="main-image" class="aspect-square flex items-center justify-center p-8 bg-gradient-to-br from-gray-50 to-white">
                        <img
                            src="{{ Storage::url($item->featured_image_1) }}"
                            alt="{{ $item->name }}"
                            class="w-full h-full object-contain" />
                    </div>
                </div>

                <!-- Thumbnail Images -->
                <div class="flex gap-3">
                    @foreach($item->images as $img)
                    <div class="w-1/3 bg-white rounded-lg shadow-md overflow-hidden cursor-pointer hover:ring-2 hover:ring-primary transition-all">
                        <div class="aspect-square flex items-center justify-center p-4">
                            <img
                                src="{{ Storage::url($img->image) }}"
                                alt="{{ $item->name }}"
                                class="w-full h-full object-contain thumbnail" />
                        </div>
                    </div>
                    @endforeach
                </div>

            </div>

            <!-- Right Side - Product Details -->
            <div class="w-full lg:w-1/2">
                <!-- Product Title -->
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2">
                    {{ $item->name }}
                </h1>

                <!-- Product Category Badge -->
                <div class="flex items-center gap-2 mb-4">
                    <span
                        class="inline-flex items-center gap-1 bg-cardBg text-white text-xs font-semibold px-3 py-1 rounded-full">
                        <i class="fas fa-leaf"></i> Organic Certified
                    </span>
                    <span
                        class="inline-flex items-center gap-1 bg-secondary text-gray-800 text-xs font-semibold px-3 py-1 rounded-full">
                        <i class="fas fa-star"></i> Premium Quality
                    </span>
                </div>

                <!-- Price -->

                @php
                $regularPrice = $item->regular_price;
                $salePrice = $item->sale_price;
                $discountPercentage = (($regularPrice - $salePrice) / $regularPrice) * 100;
                @endphp

                <!-- Price Section -->
                <div class="flex items-center gap-3 mb-6 price-wrapper">
                    <span class="text-gray-400 line-through text-lg regular-price">{{ currency() }} {{ $item->regular_price }}</span>
                    <span class="text-3xl font-bold text-primary sale-price">{{ currency() }} {{ $item->sale_price }}</span>
                    <span class="text-sm text-cardBg font-semibold bg-green-50 px-2 py-1 rounded discount">Save {{ number_format($discountPercentage, 0) }}%</span>
                </div>

                <!-- Select Package -->
                @if($item->variants->count() > 0)
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                        <i class="fas fa-box mr-1"></i> Select Package:
                    </label>
                    @if($item->variants->pluck('size_id')->filter()->count() > 0)
                    <!-- Package Buttons -->
                    <div class="flex flex-wrap gap-3 package-wrapper">
                        @foreach($item->variants->whereNotNull('size_id')->unique('size_id') as $variant)
                        <button type="button" value="{{ $variant->size->name }}"
                            data-price="{{ $variant->price }}"
                            data-regular="{{ $item->regular_price }}"
                            data-discount="{{ (($item->regular_price - $variant->price)/$item->regular_price)*100 }}"
                            class="px-5 py-2.5 border-2 border-gray-300 rounded-lg hover:border-cardBg hover:bg-cardBg hover:text-white transition-all font-medium text-sm package-btn">
                            {{ $variant->size->name ?? 'N/A' }}
                        </button>
                        @endforeach
                    </div>
                    @endif
                </div>
                @endif
                
                <p><span style="color:green;font-size:16px;font-weight:500;margin-left:2px;">Point : {{$item->point}}</span></p>

                <!-- Quantity & Add to Cart -->
                <div class="flex flex-wrap gap-3 mb-8">
                    <!-- Quantity Selector -->
                    <div class="flex items-center border-2 border-gray-300 rounded-lg overflow-hidden quantity-wrapper">
                        <button type="button" class="qty-decrement px-4 py-2.5 hover:bg-gray-100 transition-colors font-bold text-lg">−</button>
                        <input type="text" value="1" class="w-16 text-center border-x-2 border-gray-300 py-2.5 font-medium focus:outline-none product-qty" readonly />
                        <button type="button" class="qty-increment px-4 py-2.5 hover:bg-gray-100 transition-colors font-bold text-lg">+</button>
                    </div>

                    <!-- Add to Cart Button -->

                    <button

                        class="orderaddToCart flex-1 bg-primary hover:bg-red-700 text-white font-semibold py-3 px-6 rounded-lg transition-all flex items-center justify-center gap-2 shadow-lg hover:shadow-xl"
                        data-id="{{ $item->id }}"
                        data-name="{{ $item->name }} - ({{ $item->unit }})"
                        data-price="{{ $item->sale_price }}"
                        data-image="{{ Storage::url($item->featured_image_1) }}">
                        <i class="fas fa-shopping-cart"></i>
                        Add To Cart
                    </button>
                    <button
                      class="orderaddToCart flex-1 bg-secondary hover:bg-secondary/70 text-gray-700 font-semibold py-3 px-6 rounded-lg transition-all flex items-center justify-center gap-2 shadow-lg hover:shadow-xl"
                      data-id="{{ $item->id }}"
                        data-name="{{ $item->name }} - ({{ $item->unit }})"
                        data-price="{{ $item->sale_price }}"
                        data-image="{{ Storage::url($item->featured_image_1) }}">
                      <i class="fas fa-shopping-cart"></i>
                      Buy Now
                    </button>

                </div>

                <!-- Product Description -->
                <div class="mb-6 pb-6 border-b border-gray-200">
                    <!-- <h3
                        class="text-lg font-semibold text-gray-800 mb-3 flex items-center gap-2">
                        <i class="fas fa-info-circle text-primary"></i>
                        Product Description
                    </h3> -->
                    <p class="text-gray-700 text-sm leading-relaxed">
                        {!! $item->short_description !!}
                    </p>
                </div>

                <!-- Health Benefits -->
                <div class="mb-6 pb-6 border-b border-gray-200">
                    <p> {!! $item->description !!}</p>
                </div>

                <!-- Certifications & Quality -->
                <div class="mb-6 pb-6 border-b border-gray-200">
                    <h3
                        class="text-lg font-semibold text-gray-800 mb-3 flex items-center gap-2">
                        <i class="fas fa-certificate text-primary"></i>
                        Quality Assurance
                    </h3>
                    <div class="flex flex-wrap gap-3">
                        <span
                            class="inline-flex items-center gap-2 bg-green-50 text-cardBg text-xs font-semibold px-3 py-2 rounded-lg border border-green-200">
                            <i class="fas fa-leaf"></i> 100% Organic
                        </span>
                        <span
                            class="inline-flex items-center gap-2 bg-blue-50 text-blue-700 text-xs font-semibold px-3 py-2 rounded-lg border border-blue-200">
                            <i class="fas fa-shield-alt"></i> Pesticide Free
                        </span>
                        <span
                            class="inline-flex items-center gap-2 bg-yellow-50 text-yellow-700 text-xs font-semibold px-3 py-2 rounded-lg border border-yellow-200">
                            <i class="fas fa-check-circle"></i> Lab Tested
                        </span>
                        <span
                            class="inline-flex items-center gap-2 bg-purple-50 text-purple-700 text-xs font-semibold px-3 py-2 rounded-lg border border-purple-200">
                            <i class="fas fa-truck"></i> Fresh Delivery
                        </span>
                    </div>
                </div>

                <!-- Share Section -->
                <div class="pt-4 border-t border-gray-200">
                    <p
                        class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="fas fa-share-alt text-primary"></i>
                        Share this product:
                    </p>
                    <div class="flex gap-3">
                        <a
                            href="{{ $setting->facebook }}"
                            class="w-10 h-10 flex items-center justify-center bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-all hover:scale-110 shadow-md">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a
                            href="{{ $setting->phone_one }}"
                            class="w-10 h-10 flex items-center justify-center bg-green-500 hover:bg-green-600 text-white rounded-lg transition-all hover:scale-110 shadow-md">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a
                            href="{{ $setting->instagram }}"
                            class="w-10 h-10 flex items-center justify-center bg-pink-600 hover:bg-pink-700 text-white rounded-lg transition-all hover:scale-110 shadow-md">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a
                            href="{{ $setting->twitter }}"
                            class="w-10 h-10 flex items-center justify-center bg-blue-400 hover:bg-blue-500 text-white rounded-lg transition-all hover:scale-110 shadow-md">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    
     <!-- Fish products slider section -->
    <section class="my-12 px-4 py-12 container mx-auto">
      <div class="my-8 space-y-3">
        <h1 class="text-4xl font-semibold">Related Products</h1>
        <!--<p class="text-sm font-semibold">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Voluptate aspernatur-->
        <!--  laudantium rem atque explicabo neque.</p>-->
      </div>
      <!-- Product Cards Grid -->
      <div class="w-full grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        
        @foreach ($item->category->products as $product)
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
                <h3 class="text-sm font-medium text-gray-800 text-center mb-2 line-clamp-2 min-h-[2.5rem]">
                   <a href="{{ route('product.single',$product->slug) }}">
                        {{ $product->name }} - ({{ $product->unit }})
                    </a>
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



@section('script')

<script>
    // Optional: Activate the first tab if not already active
    document.addEventListener('DOMContentLoaded', function() {
        var firstTab = new bootstrap.Tab(document.querySelector('#productTabs .nav-link.active'));
        firstTab.show();
    });
</script>



<script>
    // ✅ Product View Tracking (fires on page load)
    window.dataLayer = window.dataLayer || [];
    dataLayer.push({
        event: "view_item",
        ecommerce: {
            items: [{
                item_name: "{{ $item->name }}",
                item_id: "{{ $item->id }}",
                price: "{{ $item->sale_price ?? $item->regular_price }}",
                item_brand: "{{ $item->brand->name ?? '' }}",
                item_category: "{{ $item->category->name ?? '' }}",
                item_variant: "{{ $item->variants->count() > 0 ? 'Has Variant' : 'Single' }}",
                currency: "BDT"
            }]
        }
    });

    // ✅ Add to Cart / Order Now button tracking
    document.getElementById('add-to-cart').addEventListener('click', function() {
        const productName = this.dataset.name;
        const productId = this.dataset.productId;
        const productPrice = this.dataset.price;
        const productImage = this.dataset.image;

        dataLayer.push({
            event: "add_to_cart",
            ecommerce: {
                items: [{
                    item_name: productName,
                    item_id: productId,
                    price: productPrice,
                    item_image: productImage,
                    quantity: document.getElementById('qty').value,
                    currency: "BDT"
                }]
            }
        });
        console.log("✅ DataLayer event pushed: add_to_cart");
    });
</script>


<script>
$(document).ready(function(){

    // Thumbnail Click
    $('.thumbnail').click(function(){
        let src = $(this).attr('src');
        $('#main-image img').attr('src', src);
    });

    // Quantity Increment/Decrement
    $('.qty-increment').click(function(){
        let input = $(this).siblings('.product-qty');
        input.val(parseInt(input.val()) + 1);
    });
    $('.qty-decrement').click(function(){
        let input = $(this).siblings('.product-qty');
        let val = parseInt(input.val());
        if(val > 1) input.val(val - 1);
    });

    // Package/Variant Select
    $('.package-btn').click(function(){
        let price = parseFloat($(this).data('price'));
        let regular = parseFloat($(this).data('regular'));
        let discount = parseFloat($(this).data('discount'));
        let variantId = $(this).val();
        let sizeName = $(this).text().trim(); // selected size name

        // Update price section
        $('.price-wrapper .sale-price').text('{{ currency() }} ' + price.toFixed(2));
        $('.price-wrapper .regular-price').text('{{ currency() }} ' + regular.toFixed(2));
        $('.price-wrapper .discount').text('Save ' + Math.round(discount) + '%');

        // Highlight selected
        $(this).siblings().removeClass('border-cardBg bg-cardBg text-white');
        $(this).addClass('border-cardBg bg-cardBg text-white');

        // Store selected data on package-wrapper
        $(this).closest('.package-wrapper').data('selected-price', price);
        $(this).closest('.package-wrapper').data('selected-id', variantId);
        $(this).closest('.package-wrapper').data('selected-name', sizeName); // NEW: store size name
    });

    // Add to Cart
    $('.orderaddToCart').click(function(){
        let qty = parseInt($('.product-qty').val());
        let packageWrapper = $('.package-wrapper');

        let price = packageWrapper.data('selected-price') || parseFloat($(this).data('price'));
        let variantId = packageWrapper.data('selected-id') || null;
        let sizeName = packageWrapper.data('selected-name') || ''; // NEW

        // Append size name to product name
        let itemName = $(this).data('name');
        if(sizeName) {
            itemName += ' - ' + sizeName;
        }

        let item = {
            id: $(this).data('id'),
            name: itemName,
            price: price,
            quantity: qty,
            image: $(this).data('image'),
            variant_id: variantId 
        };

        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        let exist = cart.find(p => p.id === item.id && p.variant_id === item.variant_id);

        if(exist){
            exist.quantity += qty;
        } else {
            cart.push(item);
        }

        localStorage.setItem('cart', JSON.stringify(cart));
        alert('Item added to cart!');
        renderCart();
    });
    

    // Render Cart
    function renderCart(){
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        let total = 0;
        let html = '';

        cart.forEach((item,index)=>{
            total += item.price * item.quantity;
            html += `
            <div class="cart-item mb-3 p-3 bg-white rounded-lg border border-gray-200">
                <div class="flex gap-3">
                    <div class="relative">
                        <img src="${item.image}" class="w-16 h-16 object-cover rounded">
                        <button onclick="removeItem(${index})" class="absolute -top-2 -right-2 w-5 h-5 bg-gray-800 text-white rounded-full">×</button>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-medium text-gray-800 text-sm mb-1">${item.name}</h3>
                        <div class="flex items-center gap-2 mt-2">
                            <button onclick="changeCartQty(${index},-1)" class="w-6 h-6 rounded border border-gray-300">-</button>
                            <span class="font-medium w-8 text-center text-sm">${item.quantity}</span>
                            <button onclick="changeCartQty(${index},1)" class="w-6 h-6 rounded border border-gray-300">+</button>
                        </div>
                        <p class="text-red-600 font-bold mt-2 text-sm">${item.quantity} × {{ currency() }} ${item.price.toFixed(2)}</p>
                    </div>
                </div>
            </div>`;
        });

        $('#cartItems').html(html);
        $('#cartItems1').html(html);
        $('#subtotal').text('{{ currency() }} ' + total.toFixed(2));
        $('#cartTotal').text('{{ currency() }} ' + total.toFixed(2));
        $('#cartItemCount').text(cart.length);
        $('#sidebarcartTotal').text(cart.length);
        $('#footerCartTotal').text(cart.length);
        $('#sidebarcartTotalAmount').text(currency + ' ' + total.toFixed(2));
    }

    // Cart Qty Change
    window.changeCartQty = function(index, change){
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        cart[index].quantity += change;
        if(cart[index].quantity <= 0) cart.splice(index,1);
        localStorage.setItem('cart', JSON.stringify(cart));
        renderCart();
    }

    // Remove Cart Item
    window.removeItem = function(index){
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        cart.splice(index,1);
        localStorage.setItem('cart', JSON.stringify(cart));
        renderCart();
    }

    // Initialize Cart
    renderCart();

});
</script>


@endsection