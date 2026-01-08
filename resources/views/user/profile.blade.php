@extends('layouts.app')
@section('title','My Profile')

@section('content')
<main class="container mx-auto">
    <div class="flex flex-col gap-8 lg:flex-row my-12">

        @include('user.sidebar')

        <div class="flex-1 p-4 lg:p-8">
            <div class="max-w-2xl bg-white rounded-lg shadow-md p-6">

                <h2 class="text-2xl font-bold text-gray-800 mb-6">
                    My Profile
                </h2>

                <!-- Profile Info -->
                <div class="space-y-4 text-sm text-gray-700">

                    <div class="flex justify-between border-b pb-2">
                        <span class="font-medium">Name</span>
                        <span>{{ $user->name ?? '-' }}</span>
                    </div>

                    <div class="flex justify-between border-b pb-2">
                        <span class="font-medium">Username</span>
                        <span>{{ $user->username ?? '-' }}</span>
                    </div>

                    <div class="flex justify-between border-b pb-2">
                        <span class="font-medium">Email</span>
                        <span>{{ $user->email ?? '-' }}</span>
                    </div>

                    <div class="flex justify-between border-b pb-2">
                        <span class="font-medium">Phone</span>
                        <span>{{ $user->phone ?? '-' }}</span>
                    </div>

                    <div class="flex justify-between border-b pb-2">
                        <span class="font-medium">Date of Birth</span>
                        <span>
                            {{ $user->dob ? \Carbon\Carbon::parse($user->dob)->format('d M Y') : '-' }}
                        </span>
                    </div>

                    <div class="flex justify-between border-b pb-2">
                        <span class="font-medium">Gender</span>
                        <span class="capitalize">{{ $user->gender ?? '-' }}</span>
                    </div>

                    <div class="flex justify-between border-b pb-2">
                        <span class="font-medium">Address</span>
                        <span class="text-right max-w-[60%]">
                            {{ $user->address ?? '-' }}
                        </span>
                    </div>

                    <div class="flex justify-between border-b pb-2">
                        <span class="font-medium">City</span>
                        <span>{{ $user->city ?? '-' }}</span>
                    </div>

                    <div class="flex justify-between border-b pb-2">
                        <span class="font-medium">State</span>
                        <span>{{ $user->state ?? '-' }}</span>
                    </div>

                    <div class="flex justify-between border-b pb-2">
                        <span class="font-medium">Country</span>
                        <span>{{ $user->country ?? '-' }}</span>
                    </div>

                    <div class="flex justify-between border-b pb-2">
                        <span class="font-medium">Zip Code</span>
                        <span>{{ $user->zip_code ?? '-' }}</span>
                    </div>

                    <div class="flex justify-between border-b pb-2">
                        <span class="font-medium">Bio</span>
                        <span class="text-right max-w-[60%]">
                            {{ $user->bio ?? '-' }}
                        </span>
                    </div>

                    <div class="flex justify-between border-b pb-2">
                        <span class="font-medium">Joined</span>
                        <span>{{ $user->created_at->format('d M Y') }}</span>
                    </div>

                    <div class="flex justify-between pt-4">
                        <span class="font-semibold text-gray-800">Total Orders</span>
                        <span class="text-primary font-bold">{{ $totalOrders }}</span>
                    </div>

                </div>

            </div>
        </div>

    </div>
</main>
@endsection