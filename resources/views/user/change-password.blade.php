@extends('layouts.app')
@section('title','Password Update')

@section('content')
<main class="container mx-auto">
    <div class="flex flex-col gap-8 lg:flex-row my-12">

        @include('user.sidebar')

        <div class="flex-1 p-4 lg:p-8 flex items-center justify-center">
            <div class="w-full max-w-md">
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
                        Update Password
                    </h2>

                    {{-- success message --}}
                    @if(session('success'))
                        <div class="mb-4 text-green-600 text-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- error message --}}
                    @if($errors->any())
                        <div class="mb-4 text-red-600 text-sm">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('user.password.update') }}" class="space-y-5">
                        @csrf

                        <!-- Current Password -->
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">
                                Current Password <span class="text-red-600">*</span>
                            </label>
                            <input
                                type="password"
                                name="current_password"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none"
                                required>
                        </div>

                        <!-- New Password -->
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">
                                New Password <span class="text-red-600">*</span>
                            </label>
                            <input
                                type="password"
                                name="new_password"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none"
                                required>
                        </div>

                        <!-- Confirm New Password -->
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">
                                Confirm New Password <span class="text-red-600">*</span>
                            </label>
                            <input
                                type="password"
                                name="new_password_confirmation"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none"
                                required>
                        </div>

                        <!-- Update Button -->
                        <div class="pt-4">
                            <button
                                type="submit"
                                class="w-full py-3 text-white font-semibold rounded-lg transition"
                                style="background-color:#f10808">
                                Update Password
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

    </div>
</main>
@endsection
