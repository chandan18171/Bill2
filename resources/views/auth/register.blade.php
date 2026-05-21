@extends('layout') <!-- Extend the base layout -->

@section('content') <!-- Define the content section -->
<div class="flex justify-center items-center mt-10"> <!-- Center the registration card -->
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md"> <!-- White card with shadow -->
        <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Create Account</h2> <!-- Page Heading -->

        <!-- Display validation errors if any -->
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li> <!-- Show each error message -->
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Registration Form -->
        <form action="{{ route('register') }}" method="POST">
            @csrf <!-- CSRF protection token -->
            
            <div class="mb-4"> <!-- Name Field Group -->
                <label for="name" class="block text-gray-700">Full Name</label> <!-- Field Label -->
                <input type="text" name="name" id="name" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('name') }}"> <!-- Input field -->
            </div>

            <div class="mb-4"> <!-- Email Field Group -->
                <label for="email" class="block text-gray-700">Email Address</label> <!-- Field Label -->
                <input type="email" name="email" id="email" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ old('email') }}"> <!-- Input field -->
            </div>

            <div class="mb-4"> <!-- Password Field Group -->
                <label for="password" class="block text-gray-700">Password</label> <!-- Field Label -->
                <input type="password" name="password" id="password" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"> <!-- Input field -->
            </div>

            <div class="mb-6"> <!-- Password Confirmation Field Group -->
                <label for="password_confirmation" class="block text-gray-700">Confirm Password</label> <!-- Field Label -->
                <input type="password" name="password_confirmation" id="password_confirmation" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"> <!-- Input field -->
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg font-bold hover:bg-blue-700 transition">Register</button>
        </form>

        <p class="mt-4 text-center text-gray-600"> <!-- Link to Login page -->
            Already have an account? <a href="{{ route('login') }}" class="text-blue-500 hover:underline">Login here</a>
        </p>
    </div>
</div>
@endsection
