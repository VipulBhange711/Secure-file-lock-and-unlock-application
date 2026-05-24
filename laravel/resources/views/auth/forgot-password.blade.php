@extends('layouts.auth')

@section('title', 'Secure File Lock and Unlock')

@section('main')
    <div class="flex items-center justify-center min-h-screen bg-gray-100">
        <div class="flex w-full max-w-4xl bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="w-1/2 bg-indigo-600 hidden md:flex items-center justify-center">
                <div class="text-white text-center">
                    <h2 class="text-4xl font-bold mb-2">Reset Access</h2>
                    <p>We’ll send a password reset link to your email.</p>
                </div>
            </div>
            <div class="w-full md:w-1/2 p-8">
                <h2 class="text-2xl font-semibold text-gray-700 text-center">Forgot Password</h2>

                @if(session('status'))
                    <div class="mt-6 bg-emerald-50 border border-emerald-100 text-emerald-700 px-5 py-4 rounded-lg font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                <form class="mt-6" method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <div class="mb-4">
                        <label for="email" class="block text-gray-700 font-semibold mb-2">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600" required autofocus autocomplete="username">
                        @error('email')
                            <p class="mt-2 text-sm text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="w-full bg-indigo-600 text-white px-4 py-2 rounded-md font-semibold hover:bg-indigo-700 transition duration-300">Send Reset Link</button>
                </form>

                <p class="mt-8 text-center text-sm text-gray-600">
                    Remembered your password? <a href="login.html" class="text-indigo-600 hover:underline">Back to login</a>
                </p>
            </div>
        </div>
    </div>
@endsection
