@extends('layouts.app')

@section('title', 'Register')

@section('content')
<!-- Header -->
<header class="bg-black text-white py-6">
    <h1 class="text-4xl font-bold text-center">My account</h1>
</header>

<!-- Main Content -->
<main class="container mx-auto px-4 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-1 gap-8 max-w-3xl mx-auto">

        <!-- Register Section -->
        <div class="bg-white p-8 rounded-lg shadow-sm">
            <h2 class="text-2xl font-bold mb-6 text-center">REGISTER</h2>

            @if(session('success'))
            <div class="alert alert-dismissible fade show"
                role="alert"
                style="background-color:#d1e7dd; color:#0f5132; border:1px solid #badbcc;">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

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




            <form action="{{ route('register') }}" method="POST" id="registerForm">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">
                        Name <span class="text-red-600">*</span>
                    </label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror w-full px-4 py-3 border border-gray-300 rounded focus:outline-none focus:border-primary" id="name"
                        placeholder="John Doe" value="{{ old('name') }}" required>
                    @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">
                        Email address <span class="text-red-600">*</span>
                    </label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror w-full px-4 py-3 border border-gray-300 rounded focus:outline-none focus:border-primary"
                        id="email" placeholder="john@example.com" value="{{ old('email') }}" required>
                    @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">
                        Phone <span class="text-red-600">*</span>
                    </label>
                    <input type="number" name="phone" class="form-control @error('phone') is-invalid @enderror w-full px-4 py-3 border border-gray-300 rounded focus:outline-none focus:border-primary"
                        id="phone" placeholder="Enter Phone Number" value="{{ old('phone') }}" required>
                    @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 mb-2">
                        Password <span class="text-red-600">*</span>
                    </label>
                    <div class="relative">
                        <input
                            name="password"
                            type="password"
                            id="registerPassword"
                            value="{{ old('password') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded focus:outline-none focus:border-primary pr-12"
                            required>
                        @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <button
                            type="button"
                            onclick="togglePassword('registerPassword', 'registerEye')"
                            class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500">
                            <svg id="registerEye" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <button
                    type="submit"
                    class="w-full py-3 text-white font-semibold rounded transition duration-200"
                    style="background-color: #F10808;"
                    onmouseover="this.style.backgroundColor='#d00707'"
                    onmouseout="this.style.backgroundColor='#F10808'">
                    REGISTER
                </button>
            </form>
            <div class="mt-6 text-center">
                <p class="text-gray-700 text-sm">
                    Already have an account?
                    <a href="/login" class="text-primary font-semibold hover:underline">
                        Login here
                    </a>
                </p>
            </div>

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