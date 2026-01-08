@extends('layouts.app')
@section('title','Edit Profile')

@section('content')
<main class="container mx-auto">
    <div class="flex flex-col gap-8 lg:flex-row my-12">

        @include('user.sidebar')

        <div class="flex-1 p-4 lg:p-8">
            <div class="max-w-3xl bg-white rounded-lg shadow-md p-6">

                <h2 class="text-2xl font-bold text-gray-800 mb-6">
                    Edit Profile
                </h2>

                @if(session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
                @endif

                <form method="POST"
                    action="{{ route('user.profile.update') }}"
                    enctype="multipart/form-data"
                    class="space-y-6">

                    @csrf
                    @method('PUT')

                    <!-- Profile Image (Full Width) -->
                    <div>
                        <label class="block font-medium text-gray-700 mb-2">
                            Profile Image
                        </label>
                        <div class="flex items-center gap-4">
                            <img
                                src="{{ $data->image ? Storage::url($data->image) : asset('images/avatar.png') }}"
                                class="w-20 h-20 rounded-full object-cover border">
                            <input type="file" name="image" class="text-sm">
                        </div>
                    </div>

                    <!-- Two Column Grid -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

                        <!-- Name -->
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">Name *</label>
                            <input type="text" name="name" value="{{ old('name',$data->name) }}"
                                class="w-full border rounded px-4 py-2">
                        </div>

                        <!-- Username -->
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">Username</label>
                            <input type="text" name="username" value="{{ old('username',$data->username) }}"
                                class="w-full border rounded px-4 py-2">
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">Email *</label>
                            <input type="email" name="email" value="{{ old('email',$data->email) }}"
                                class="w-full border rounded px-4 py-2">
                        </div>

                        <!-- Phone -->
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone',$data->phone) }}"
                                class="w-full border rounded px-4 py-2">
                        </div>

                        <!-- DOB -->
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">Date of Birth</label>
                            <input type="date" name="dob" value="{{ old('dob',$data->dob) }}"
                                class="w-full border rounded px-4 py-2">
                        </div>

                        <!-- Gender -->
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">Gender</label>
                            <select name="gender" class="w-full border rounded px-4 py-2">
                                <option value="">Select</option>
                                <option value="male" {{ $data->gender=='male'?'selected':'' }}>Male</option>
                                <option value="female" {{ $data->gender=='female'?'selected':'' }}>Female</option>
                            </select>
                        </div>

                        <!-- Country -->
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">Country</label>
                            <input type="text" name="country" value="{{ old('country',$data->country) }}"
                                class="w-full border rounded px-4 py-2">
                        </div>

                        <!-- State -->
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">State</label>
                            <input type="text" name="state" value="{{ old('state',$data->state) }}"
                                class="w-full border rounded px-4 py-2">
                        </div>

                        <!-- City -->
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">City</label>
                            <input type="text" name="city" value="{{ old('city',$data->city) }}"
                                class="w-full border rounded px-4 py-2">
                        </div>

                        <!-- Zip -->
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">Zip Code</label>
                            <input type="text" name="zip_code" value="{{ old('zip_code',$data->zip_code) }}"
                                class="w-full border rounded px-4 py-2">
                        </div>

                    </div>

                    <!-- Full Width Fields -->
                    <div>
                        <label class="block font-medium text-gray-700 mb-1">Address</label>
                        <textarea name="address" rows="2"
                            class="w-full border rounded px-4 py-2">{{ old('address',$data->address) }}</textarea>
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 mb-1">Bio</label>
                        <textarea name="bio" rows="3"
                            class="w-full border rounded px-4 py-2">{{ old('bio',$data->bio) }}</textarea>
                    </div>

                    <!-- Submit -->
                    <div class="pt-4">
                        <button type="submit"
                            class="bg-primary text-white px-6 py-3 rounded hover:bg-red-700 transition">
                            Update Profile
                        </button>
                    </div>

                </form>


            </div>
        </div>

    </div>
</main>
@endsection