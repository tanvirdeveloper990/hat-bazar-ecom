@extends('layouts.app')

@section('title', 'Login')

@section('content')

<!-- Main Content -->
<main class="container mx-auto px-4 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-1 gap-8 max-w-2xl mx-auto">

        <!-- Login Section -->
        <div class="bg-white p-8 rounded-lg shadow-sm">
            <h2 class="text-2xl font-bold mb-6 text-center">LOGIN</h2>

            {{-- Login Success (optional) --}}
            @if(session('success'))
            <div class="alert alert-dismissible fade show"
                role="alert"
                style="background-color:#d1e7dd; color:#0f5132; border:1px solid #badbcc;">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            {{-- Login Error --}}
            @if(session('error'))
            <div class="alert alert-dismissible fade show"
                role="alert"
                style="background-color:#f8d7da; color:#842029; border:1px solid #f5c2c7;">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            {{-- Validation Errors --}}
            @if($errors->any())
            <div class="alert alert-dismissible fade show"
                role="alert"
                style="background-color:#f8d7da; color:#842029; border:1px solid #f5c2c7;">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">
                        Email address <span class="text-red-600">*</span>
                    </label>
                    <input
                        name="email"
                        type="text"
                        class="w-full px-4 py-3 border border-gray-300 rounded focus:outline-none focus:border-primary"
                        required>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 mb-2">
                        Password <span class="text-red-600">*</span>
                    </label>
                    <div class="relative">
                        <input
                            name="password"
                            type="password"
                            id="loginPassword"
                            class="w-full px-4 py-3 border border-gray-300 rounded focus:outline-none focus:border-primary pr-12"
                            required>
                        <button
                            type="button"
                            onclick="togglePassword('loginPassword', 'loginEye')"
                            class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500">
                            <svg id="loginEye" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <button
                    type="submit"
                    class="w-full py-3 text-white font-semibold rounded transition duration-200 mb-4"
                    style="background-color: #F10808;"
                    onmouseover="this.style.backgroundColor='#d00707'"
                    onmouseout="this.style.backgroundColor='#F10808'">
                    LOG IN
                </button>

                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input type="checkbox" class="mr-2">
                        <span class="text-gray-700">Remember me</span>
                    </label>
                    <a href="#" class="text-primary hover:underline">Lost your password?</a>
                </div>

                <!-- New Message for account creation -->
                <p class="mt-4 text-sm text-gray-600">
                    Don't have an account yet? 
                    <a href="{{ route('register') }}" class="text-primary hover:underline font-medium">
                        Create one here
                    </a>.
                </p>

            </form>
        </div>

    </div>
</main>

@endsection


@section('script')

<script>
    function togglePassword(inputId, eyeId) {
        const input = document.getElementById(inputId);
        const eye = document.getElementById(eyeId);

        if (input.type === "password") {
            input.type = "text";
            eye.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3.98 8.223C5.963 5.135 8.918 3 12 3c3.082 0 6.037 2.135 8.02 5.223a1.957 1.957 0 010 2.554C18.037 13.865 15.082 16 12 16c-3.082 0-6.037-2.135-8.02-5.223a1.957 1.957 0 010-2.554z"/>
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>`;
        } else {
            input.type = "password";
            eye.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3.98 8.223C5.963 5.135 8.918 3 12 3c3.082 0 6.037 2.135 8.02 5.223a1.957 1.957 0 010 2.554C18.037 13.865 15.082 16 12 16c-3.082 0-6.037-2.135-8.02-5.223a1.957 1.957 0 010-2.554z"/>
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M9.75 9.75l4.5 4.5"/>`;
        }
    }
</script>

@endsection