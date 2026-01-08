@extends('layouts.app')

@section('title','Coupon')

@section('content')
<main class="container mx-auto">
    <div class="flex flex-col gap-8 lg:flex-row my-12">


        @include('user.sidebar')

      <div class="flex-1 p-4 lg:p-8">
            <div class="bg-white rounded-lg shadow-lg overflow-x-auto">
                <table class="w-full">
                    <thead class="text-white" style="background-color: #f10808">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold">
                                Coupon Code
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">
                                Discount(%)
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">
                                Point
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">
                                Status
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">
                                Action
                            </th>
                        </tr>
                    </thead>
        
                    <tbody class="divide-y divide-gray-200">
                        @forelse($coupons as $coupon)
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $coupon->coupon_code }}
                                </td>
        
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $coupon->amount }}%
                                </td>
        
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $coupon->point }} Point
                                </td>
        
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                        Available
                                    </span>
                                </td>
        
                                <td class="px-6 py-4">
                                    <button
                                        onclick="copyCoupon('{{ $coupon->coupon_code }}')"
                                        class="px-4 py-1 text-sm text-white bg-primary rounded hover:bg-primary/80">
                                        Copy Coupon
                                    </button>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-6 text-center text-gray-500">
                                    No coupons available for your points 😔
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>



    </div>
</main>

<script>
    function copyCoupon(code) {
        navigator.clipboard.writeText(code).then(function () {
            alert('Coupon code copied: ' + code);
        }).catch(function () {
            alert('Failed to copy coupon code');
        });
    }
</script>

@endsection
