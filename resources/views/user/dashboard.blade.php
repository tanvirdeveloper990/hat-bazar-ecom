@extends('layouts.app')

@section('title','Dashboard')

@section('content')
<main class="container mx-auto">
    <div class="flex flex-col gap-8 lg:flex-row my-12">


        @include('user.sidebar')

        <div class="flex-1 p-4 lg:p-8">
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
                <p class="text-gray-600 mt-2">
                    Welcome back! Here's your data overview.
                </p>
            </div>

            <!-- Table Container -->
            <div class="bg-white rounded-lg shadow-lg overflow-x-auto">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="text-white" style="background-color: #f10808">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold">
                                    Order ID
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-semibold">
                                    Total
                                </th>

                                <th class="px-6 py-4 text-left text-sm font-semibold">
                                    Paid
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-semibold">
                                    Due
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-semibold">
                                    Date
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-semibold">
                                    Payment Method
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

                            @foreach($orders as $item)


                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $item->order_id }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $item->total }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $item->paid ?? '0.00'  }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ number_format($item->total - $item->paid,2) }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $item->payment_date ? \Carbon\Carbon::parse($item->payment_date)->format('d/m/Y') : '-' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    @if($item->payment_method=='cod')
                                    <span>Cash On Delivery</span>
                                    @else
                                    <span>{{ $item->payment_method }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $item->status }}</td>
                                <td class="px-6 py-4">
                                    <button class="text-blue-600 hover:text-blue-800 font-medium text-sm view-order-btn" data-id="{{ $item->id }}">
                                        View
                                    </button>
                                </td>
                            </tr>

                            @endforeach


                        </tbody>
                    </table>
                </div>
            </div>
        </div>



    </div>
</main>

<!-- Order Details Modal -->
<div id="orderModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white w-11/12 md:w-2/3 lg:w-1/2 rounded-lg p-6 relative">
        <button id="closeModal" class="absolute top-2 right-2 text-gray-500 hover:text-gray-800">
            &times;
        </button>
        <h3 class="text-xl font-bold mb-4">Order Details</h3>
        <div id="modalContent">
            <!-- AJAX content will appear here -->
        </div>
    </div>
</div>

@endsection


@section('script')
<script>
    $(document).ready(function() {

        // Open modal
        $('.view-order-btn').click(function() {
           
            let id = $(this).data('id');

            $.get("{{ url('/order') }}/" + id + "/details", function(res) {
                $('#modalContent').html(res);
                $('#orderModal').removeClass('hidden').addClass('flex');
            });
        });

        // Close modal
        $('#closeModal').click(function() {
            $('#orderModal').removeClass('flex').addClass('hidden');
        });

        // Close modal on clicking outside
        $('#orderModal').click(function(e) {
            if (e.target == this) {
                $(this).removeClass('flex').addClass('hidden');
            }
        });

    });
</script>
@endsection