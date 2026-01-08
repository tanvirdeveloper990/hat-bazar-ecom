@extends('layouts.app')
@section('title','Checkout')

@section('content')

<main class="container mx-auto">
    <!-- Checkout Section -->
    <section class="container mx-auto my-8 md:my-12 px-4 md:px-0 py-6 md:py-10">
        <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">
            <!-- Left Side - Checkout Info -->
            <div class="w-full lg:w-2/3">
                <div class="bg-white rounded-lg shadow-md p-6 md:p-8">
                    <!-- Checkout Info Header -->
                    <h2 class="bg-red-500 font-bold mb-6 p-3 rounded text-2xl text-gray-800 text-white">Checkout Info</h2>

                    <!-- Contact Info -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-700 mb-4">Contact Info</h3>
                        <div class="space-y-4">
                            <input id="name" type="text" placeholder="Full Name"
                                class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all" />

                            <input id="phone" type="tel" placeholder="Phone Number"
                                class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all" />

                            <input id="address" type="text" placeholder="District, Upazila, Thana, Municipality"
                                class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all" />
                        </div>
                    </div>

                    <!-- Shipping Info -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-700 mb-4">Shipping Info</h3>
                        <select id="delivery_area"
                            class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all text-gray-700">
                            <option value="" disabled selected>Select Shipping Area</option>
                            <option value="Inside Dhaka" data-value="60">Inside Dhaka City - ৳60</option>
                            <option value="Outside Dhaka" data-value="120">Outside Dhaka City - ৳120</option>
                        </select>
                    </div>

                    <!-- Payment Options -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-700 mb-4">Payment Options</h3>
                        <div class="flex flex-wrap gap-3">
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="payment_method" value="cod" class="mr-2" checked />
                                <img src="./assets/payments/cash-on-delivery.png" alt="Cash on Delivery" class="h-8" />
                                <span class="ml-2 text-red-500">Cash On Delivery</span>
                            </label>
                            <!-- <label class="flex items-center cursor-pointer">
                                <input type="radio" name="payment_method" value="sslcommerz" class="mr-2" />
                                <img src="./assets/payments/Visa_Inc.-Logo.wine.png" alt="SSL Commerz" class="h-8" />
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="payment_method" value="bkash" class="mr-2" />
                                <img src="./assets/payments/BKash-Logo.wine.png" alt="bKash" class="h-8" />
                            </label> -->
                        </div>
                    </div>

                    <!-- Coupon Code -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-700 mb-4">Got any Coupon Code?</h3>
                        <div class="flex gap-3">
                            <input id="coupon-code" type="text" placeholder="Enter Coupon Code Here"
                                class="flex-1 px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all" />
                            <button id="apply-coupon" style="background: #086ab0;color: white;"
                                class=" text-gray-800 font-semibold px-2 lg:px-6 py-3 rounded-md transition-colors">
                                Add Coupon
                            </button>
                        </div>
                        <p id="coupon-message" class="text-sm mt-2"></p>
                        <input type="hidden" id="coupon-point" value="0">
                    </div>

                    <!-- Terms & Conditions -->
                    <div class="mb-6">
                        <label class="flex items-start cursor-pointer">
                            <input type="checkbox" class="mt-1 mr-3 w-4 h-4 text-primary" checked />
                            <span class="text-sm text-gray-600">
                                I agree to
                                <a href="#" class="text-primary hover:underline">Terms & Conditions</a>,
                                <a href="#" class="text-primary hover:underline">Refund Policy</a> and
                                <a href="#" class="text-primary hover:underline">Privacy Policy</a>
                                of HatBazaar Store.
                            </span>
                        </label>
                    </div>

                    <!-- Confirm Order Button -->
                    <button id="place-order"
                        class="w-full bg-red-600 text-white font-bold py-4 rounded-md transition-colors text-lg">
                        Confirm Order
                    </button>
                </div>
            </div>

            <!-- Right Side - Cart Overview -->
            <div class="w-full lg:w-1/3">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-[90px]">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-bold text-gray-800">Cart Overview</h2>
                        <a href="#" class="text-primary hover:underline text-sm font-medium">Modify Order</a>
                    </div>
                    
                    <div id="cartItems1" class="flex-1 overflow-y-auto p-4 bg-gray-50">
                        <!-- Cart Item 1 -->
                        <div class="cart-item mb-3 p-3 bg-white rounded-lg border border-gray-200">
                
                        </div>
                
                    </div>


                    <!-- Cart Summary -->
                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Total:</span>
                            <span id="cart-total" class="font-semibold text-gray-900">৳ 0</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Shipping <span class="text-green-600">(+):</span></span>
                            <span id="delivery-charge" class="font-semibold text-green-600">৳ 0</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span>Coupon:</span>
                            <span id="coupon-charge">৳ 0</span>
                        </div>
                        <div class="border-t border-gray-200 pt-3 flex justify-between">
                            <span class="font-semibold text-gray-800">Payable:</span>
                            <span id="grand-total" class="text-xl font-bold text-green-600">৳ 0</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

@endsection

@section('script')
<script>
    $(document).ready(function() {

        let currency = "৳ ";
        let cart = JSON.parse(localStorage.getItem('cart')) || [];

        let deliveryCharge = 0;
        let couponPercent = 0;
        let couponCode = '';
        let couponAmount = 0;

        // UPDATE TOTALS
        function updateTotals() {
            let total = cart.reduce((sum, item) => {
                return sum + (item.price * item.quantity);
            }, 0);

            couponAmount = (couponPercent / 100) * total;
            let payable = total + deliveryCharge - couponAmount;
            if (payable < 0) payable = 0;

            $('#cart-total').text(currency + total.toFixed(2));
            $('#delivery-charge').text(currency + deliveryCharge.toFixed(2));
            $('#coupon-charge').text(
                couponPercent > 0 ?
                `${couponPercent}% (-${currency}${couponAmount.toFixed(2)})` :
                currency + '0'
            );
            $('#grand-total').text(currency + payable.toFixed(2));
        }

        // SHIPPING
        $('#delivery_area').change(function() {
            deliveryCharge = parseFloat($(this).find(':selected').data('value')) || 0;
            updateTotals();
        });

        // APPLY COUPON
        $('#apply-coupon').click(function(e) {
            e.preventDefault();

            let code = $('#coupon-code').val().trim();
            let msg = $('#coupon-message');

            if (!code) {
                msg.text('Enter coupon code').css('color', 'red');
                return;
            }

            $.post("{{ route('coupon.validate') }}", {
                _token: '{{ csrf_token() }}',
                coupon_code: code
            }, function(res) {

                if (res.valid) {
                    couponPercent = parseFloat(res.amount);
                    couponCode = code;
                    $('#coupon-point').val(res.point); // ✅ coupon point save
                    msg.text(`Coupon Applied (${couponPercent}%)`).css('color', 'green');
                } else {
                    couponPercent = 0;
                    couponCode = '';
                    $('#coupon-point').val(0);
                    msg.text('Invalid Coupon').css('color', 'red');
                }
                updateTotals();
            });
        });

        // CART WATCH
        setInterval(function() {
            let updated = JSON.parse(localStorage.getItem('cart')) || [];
            if (JSON.stringify(updated) !== JSON.stringify(cart)) {
                cart = updated;
                updateTotals();
            }
        }, 1000);

        updateTotals();

        // PLACE ORDER
        $('#place-order').click(function() {

            if (cart.length === 0) {
                alert('Cart is empty');
                return;
            }

            let name = $('#name').val().trim();
            let phone = $('#phone').val().trim();
            let address = $('#address').val().trim();
            let area = $('#delivery_area').val();
            let payment = $('input[name="payment_method"]:checked').val();

            if (!name || !phone || !address || !area) {
                alert('Fill all required fields');
                return;
            }

            let total = cart.reduce((s, i) => s + (i.price * i.quantity), 0);
            let payable = total + deliveryCharge - couponAmount;

            let orderData = {
                _token: '{{ csrf_token() }}',
                customer_name: name,
                phone: phone,
                address: address,
                delivery_area: area,
                delivery_charge: deliveryCharge,
                coupon_code: couponCode,
                coupon_amount: couponAmount.toFixed(2),
                coupon_point: $('#coupon-point').val(), // ✅ important
                payment_method: payment,
                items: cart,
                total: payable.toFixed(2)
            };

            if (payment === 'cod' || payment === 'bkash') {
                $.post("{{ route('order.store') }}", orderData, function(res) {
                    if (res.success) {
                        localStorage.removeItem('cart');
                        window.location.href = `/success/${res.id}`;
                    }
                });
            }

            if (payment === 'sslcommerz') {
                let form = $('<form>', {
                    method: 'POST',
                    action: '{{ route("pay") }}'
                });
                form.append(`<input type="hidden" name="_token" value="{{ csrf_token() }}">`);
                Object.keys(orderData).forEach(k => {
                    let v = k === 'items' ? JSON.stringify(orderData[k]) : orderData[k];
                    form.append(`<input type="hidden" name="${k}" value='${v}'>`);
                });
                $('body').append(form);
                form.submit();
            }
        });

    });
</script>
@endsection