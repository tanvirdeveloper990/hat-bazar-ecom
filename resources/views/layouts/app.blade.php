@php
$setting = \App\Models\Setting::first();
$categories = \App\Models\Category::where('status',1)->get();
@endphp

<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title')</title>
    <link rel="icon" href="{{ Storage::url($setting->favicon) }}" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- daisy Ui cdn -->
    <link
        href="https://cdn.jsdelivr.net/npm/daisyui@4.7.2/dist/full.min.css"
        rel="stylesheet" />

    <!-- Font Awesome (for arrow icons) -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <!-- Slick Carousel CSS -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css" />
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />

    <link rel="stylesheet" href="{{ asset('assets') }}/css/main.css" />

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#F10808",
                        secondary: "#FFD942",
                        cardBg: "#097536",
                    },
                },
            },
        };
    </script>
    <style>
     html, body {
        height: 100%;
        overflow-x: hidden;
      }
        @media (max-width:767px)
        {
            .rightCart{
                display:none;
            }
            #coupon-code{
                width:100%;
            }
        }
    </style>
</head>

<body class="">

    @include('layouts.header')

    @yield('content')

    @include('layouts.footer')
    
    
    
  <!-- Fixed Cart Button -->
  <div href="javascript::void(0)" class="fixed right-0 top-1/2 transform -translate-y-1/2 z-40 rightCart">
    <button id="cartButton" onclick="toggleCart()"
      class="bg-primary hover:bg-red-700 text-white p-4 rounded-l-lg shadow-lg transition-all duration-300 hover:pr-5 relative group">
      <div class="flex flex-col items-center gap-1">
        <i class="fas fa-shopping-cart text-2xl"></i>
        <span id="sidebarcartTotalAmount" class="text-xs font-semibold whitespace-nowrap"></span>
      </div>
      <span
        class="absolute -top-2 -left-2 bg-white text-primary rounded-full w-6 h-6 flex items-center justify-center text-xs font-bold border-2 border-primary" id="sidebarcartTotal"></span>
    </button>
  </div>
  
  <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-lg z-40 lg:hidden">
    <div class="max-w-screen-xl mx-auto px-2">
      <div class="flex justify-around items-center h-16">

        <!-- Home Tab -->
        <a href="/"
          class="flex flex-col items-center justify-center flex-1 group transition-all duration-200 hover:bg-gray-50 h-full">
          <i class="fas fa-home text-xl text-gray-400 group-hover:text-teal-500 transition-colors duration-200"></i>
          <span
            class="text-xs text-gray-600 group-hover:text-teal-500 mt-1 font-medium transition-colors duration-200">Home</span>
        </a>



        <!-- Cart Tab (Center with Badge) -->
        <a href="javascript::void(0)" onclick="toggleCart()"
          class="flex flex-col items-center justify-center flex-1 relative group transition-all duration-200 h-full -mt-8">
          <div
            class="flex items-center justify-center bg-primary rounded-full p-4 w-16 h-16 shadow-lg  transition-all duration-200 transform group-hover:scale-110">
            <i class="fas fa-shopping-bag text-2xl text-white"></i>
            <!-- Cart Badge - Shows item count -->
            <span
              class="absolute top-2 right-1/2 translate-x-5 bg-red-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center" id="footerCartTotal">0</span>
          </div>
          <span class="text-xs text-primary mt-2 font-medium">Cart</span>
        </a>



        <!-- Account Tab -->
        @auth
        <a href="{{ route('dashboard') }}"
          class="flex flex-col items-center justify-center flex-1 group transition-all duration-200 hover:bg-gray-50 h-full">
          <i class="fas fa-user text-xl text-gray-400 group-hover:text-teal-500 transition-colors duration-200"></i>
          <span
            class="text-xs text-gray-600 group-hover:text-teal-500 mt-1 font-medium transition-colors duration-200">Account</span>
        </a>
        @else
        <a href="{{ route('login') }}"
          class="flex flex-col items-center justify-center flex-1 group transition-all duration-200 hover:bg-gray-50 h-full">
          <i class="fas fa-user text-xl text-gray-400 group-hover:text-teal-500 transition-colors duration-200"></i>
          <span
            class="text-xs text-gray-600 group-hover:text-teal-500 mt-1 font-medium transition-colors duration-200">Account</span>
        </a>
        @endauth

      </div>
    </div>
  </nav>



    <!-- jQuery (Load ONLY ONCE!) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- Slick Carousel JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <!-- Js connection -->

    <script src="{{ asset('assets') }}/js/script.js"></script>


    <script>
        let currency = "{{ currency() }}";

        // ================= PRODUCT QTY =================
        function incrementQuantity(btn) {
            let input = btn.parentElement.querySelector('.product-qty');
            input.value = parseInt(input.value) + 1;
        }

        function decrementQuantity(btn) {
            let input = btn.parentElement.querySelector('.product-qty');
            let val = parseInt(input.value);
            if (val > 1) input.value = val - 1;
        }

        // ================= ADD TO CART =================
        $(document).on('click', '.order-now', function() {

            let btn = $(this);
            let qty = parseInt(btn.closest('.p-4').find('.product-qty').val());

            let item = {
                id: btn.data('id'),
                name: btn.data('name'),
                price: parseFloat(btn.data('price')),
                image: btn.data('image'),
                quantity: qty
            };

            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            let exist = cart.find(p => p.id === item.id);

            if (exist) {
                exist.quantity += qty;
            } else {
                cart.push(item);
            }

            localStorage.setItem('cart', JSON.stringify(cart));
            renderCart();
            toggleCart();
        });

        // ================= RENDER CART =================
        function renderCart() {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            let html = '';
            let total = 0;
            let count = 0;

            cart.forEach((item, index) => {
                total += item.price * item.quantity;
                count += item.quantity;

                html += `
        <div class="cart-item mb-3 p-3 bg-white rounded-lg border border-gray-200">
            <div class="flex gap-3">

                <div class="relative">
                    <img src="${item.image}" class="w-16 h-16 object-cover rounded">
                    <button onclick="removeItem(${index})"
                        class="absolute -top-2 -right-2 w-5 h-5 bg-gray-800 text-white rounded-full">×</button>
                </div>

                <div class="flex-1">
                    <h3 class="font-medium text-gray-800 text-sm mb-1">
                        ${item.name}
                    </h3>

                    <div class="flex items-center gap-2 mt-2">
                        <button onclick="changeCartQty(${index},-1)"
                            class="w-6 h-6 rounded border border-gray-300">-</button>

                        <span class="font-medium w-8 text-center text-sm">
                            ${item.quantity}
                        </span>

                        <button onclick="changeCartQty(${index},1)"
                            class="w-6 h-6 rounded border border-gray-300">+</button>
                    </div>

                    <p class="text-red-600 font-bold mt-2 text-sm">
                        ${item.quantity} × ${currency} ${item.price}
                    </p>
                </div>
            </div>
        </div>`;
            });

            $('#cartItems').html(html);
            $('#cartItems1').html(html);
            $('#subtotal').text(currency + ' ' + total.toFixed(2));
            $('#cartTotal').text(currency + ' ' + total.toFixed(2));
            $('#cartItemCount').text(count);
            $('#sidebarcartTotal').text(count);
            $('#footerCartTotal').text(count);
            $('#sidebarcartTotalAmount').text(currency + ' ' + total.toFixed(2));

            count === 0 ?
                $('#emptyCartMessage').removeClass('hidden') :
                $('#emptyCartMessage').addClass('hidden');
        }

        // ================= CART QTY =================
        function changeCartQty(index, change) {
            let cart = JSON.parse(localStorage.getItem('cart'));
            cart[index].quantity += change;

            if (cart[index].quantity <= 0) {
                cart.splice(index, 1);
            }

            localStorage.setItem('cart', JSON.stringify(cart));
            renderCart();
        }

        // ================= REMOVE =================
        function removeItem(index) {
            let cart = JSON.parse(localStorage.getItem('cart'));
            cart.splice(index, 1);
            localStorage.setItem('cart', JSON.stringify(cart));
            renderCart();
        }

        // ================= TOGGLE =================
        function toggleCart() {
            document.getElementById('cartSidebar')
                .classList.toggle('translate-x-full');
        }

        // ================= INIT =================
        renderCart();
    </script>


    <script>
        $(document).ready(function() {
            let $searchInput = $('#searchInput');
            let $searchResults = $('#searchResults');
            let typingTimer;
            let doneTypingInterval = 300; // typing delay (ms)

            // Typing detection
            $searchInput.on('keyup', function() {
                clearTimeout(typingTimer);
                let query = $(this).val().trim();

                if (query.length > 1) {
                    typingTimer = setTimeout(function() {
                        performSearch(query);
                    }, doneTypingInterval);
                } else {
                    $searchResults.addClass('d-none').empty();
                }
            });

            // AJAX Search
            function performSearch(query) {
                $.ajax({
                    url: "{{ route('product.liveSearch') }}",
                    method: "GET",
                    data: {
                        q: query
                    },
                    success: function(res) {
                        renderResults(res);
                    },
                    error: function() {
                        $searchResults.addClass('d-none').empty();
                    }
                });
            }

            // Render search results
            function renderResults(products) {
                $searchResults.empty();

                if (!products.length) {
                    $searchResults.removeClass('d-none').html('<p class="p-2 text-gray-500">No products found.</p>');
                    return;
                }

                products.forEach(function(product) {
                    let salePrice = parseFloat(product.sale_price).toFixed(2);
                    let regularPrice = parseFloat(product.regular_price).toFixed(2);
                    let url = "{{ url('product') }}/" + product.slug;

                    let html = `
                <a href="${url}" class="flex justify-between items-center p-2 border-b text-gray-800 hover:bg-gray-100">
                    <div>
                        <div class="font-semibold">${product.name}</div>
                        <div class="text-sm">
                            ${product.sale_price < product.regular_price ? `<del class="text-gray-400 mr-2">৳${regularPrice}</del>` : ''}
                            <span class="font-bold text-primary">৳${salePrice}</span>
                        </div>
                    </div>
                </a>
            `;
                    $searchResults.append(html);
                });

                $searchResults.removeClass('d-none').addClass('show');
            }

            // Hide results if clicked outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.search-container').length) {
                    $searchResults.addClass('d-none');
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            let $searchInputMobile = $('#searchInputMobile');
            let $searchResultsMobile = $('#searchResultsMobile');
            let typingTimer;
            let doneTypingInterval = 300;

            $searchInputMobile.on('keyup', function() {
                clearTimeout(typingTimer);
                let query = $(this).val().trim();

                if (query.length > 1) {
                    typingTimer = setTimeout(function() {
                        performSearchMobile(query);
                    }, doneTypingInterval);
                } else {
                    $searchResultsMobile.addClass('d-none').empty();
                }
            });

            function performSearchMobile(query) {
                $.ajax({
                    url: "{{ route('product.liveSearch') }}",
                    method: "GET",
                    data: {
                        q: query
                    },
                    success: function(res) {
                        renderResultsMobile(res);
                    },
                    error: function() {
                        $searchResultsMobile.addClass('d-none').empty();
                    }
                });
            }

            function renderResultsMobile(products) {
                $searchResultsMobile.empty();

                if (!products.length) {
                    $searchResultsMobile.removeClass('d-none').html('<p class="p-2 text-gray-500">No products found.</p>');
                    return;
                }

                products.forEach(function(product) {
                    let salePrice = parseFloat(product.sale_price).toFixed(2);
                    let regularPrice = parseFloat(product.regular_price).toFixed(2);
                    let url = "{{ url('product') }}/" + product.slug;

                    let html = `
                <a href="${url}" class="flex justify-between items-center p-2 border-b text-gray-800 hover:bg-gray-100">
                    <div>
                        <div class="font-semibold">${product.name}</div>
                        <div class="text-sm">
                            ${product.sale_price < product.regular_price ? `<del class="text-gray-400 mr-2">৳${regularPrice}</del>` : ''}
                            <span class="font-bold text-primary">৳${salePrice}</span>
                        </div>
                    </div>
                </a>
            `;
                    $searchResultsMobile.append(html);
                });

                $searchResultsMobile.removeClass('d-none').addClass('show');
            }

            // Hide results if clicked outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.search-container').length) {
                    $searchResultsMobile.addClass('d-none');
                }
            });
        });
    </script>
    <script>
function toggleCategory(id) {
    const el = document.getElementById(id);
    const icon = document.getElementById(id + '-icon');

    el.classList.toggle('hidden');
    icon.classList.toggle('rotate-90');
}
</script>






    @yield('script')
</body>

</html>