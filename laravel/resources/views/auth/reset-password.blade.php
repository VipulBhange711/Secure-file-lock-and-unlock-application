@extends('layouts.auth')

@section('title', 'Secure File Lock and Unlock')

@section('main')
    <div class="flex items-center justify-center min-h-screen bg-gray-100">
        <div class="flex w-full max-w-4xl bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="w-1/2 bg-indigo-600 hidden md:flex items-center justify-center">
                <div class="text-white text-center">
                    <h2 class="text-4xl font-bold mb-2">Secure Reset</h2>
                    <p>Choose a new password for your account.</p>
                </div>
            </div>
            <div class="w-full md:w-1/2 p-8">
                <h2 class="text-2xl font-semibold text-gray-700 text-center">Reset Password</h2>

                <form class="mt-6" method="POST" action="{{ route('password.store') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <div class="mb-4">
                        <label for="email" class="block text-gray-700 font-semibold mb-2">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $request->email) }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600" required autofocus autocomplete="username">
                        @error('email')
                            <p class="mt-2 text-sm text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="block text-gray-700 font-semibold mb-2">New Password</label>
                        <input type="password" id="password" name="password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600" required autocomplete="new-password">
                        @error('password')
                            <p class="mt-2 text-sm text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="password_confirmation" class="block text-gray-700 font-semibold mb-2">Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600" required autocomplete="new-password">
                        @error('password_confirmation')
                            <p class="mt-2 text-sm text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 text-white px-4 py-2 rounded-md font-semibold hover:bg-indigo-700 transition duration-300">Reset Password</button>
                </form>
            </div>
        </div>
    </div>
@endsection
