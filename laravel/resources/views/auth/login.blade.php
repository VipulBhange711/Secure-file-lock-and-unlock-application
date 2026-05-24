@extends('layouts.auth')

@section('title', 'Secure File Lock and Unlock')

@section('main')
    <div class="flex items-center justify-center min-h-screen bg-gray-100">
        <div class="flex w-full max-w-4xl bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="w-1/2 bg-indigo-600 hidden md:flex items-center justify-center">
                <div class="text-white text-center">
                    <h2 class="text-4xl font-bold mb-2">Welcome Back</h2>
                    <p>Login to access your secure file dashboard.</p>
                </div>
            </div>
            <div class="w-full md:w-1/2 p-8">
                <h2 class="text-2xl font-semibold text-gray-700 text-center">Login</h2>
                @if(session('status'))
                    <div class="mt-6 bg-emerald-50 border border-emerald-100 text-emerald-700 px-5 py-4 rounded-lg font-medium">
                        {{ session('status') }}
                    </div>
                @endif
                <form class="mt-6" method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-4">
                        <label for="email" class="block text-gray-700 font-semibold mb-2">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600" required autofocus autocomplete="username">
                        @error('email')
                            <p class="mt-2 text-sm text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="password" class="block text-gray-700 font-semibold mb-2">Password</label>
                        <input type="password" id="password" name="password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600" required autocomplete="current-password">
                        @error('password')
                            <p class="mt-2 text-sm text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center">
                            <input type="checkbox" id="remember" name="remember" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <label for="remember" class="ml-2 block text-sm text-gray-900">Remember me</label>
                        </div>
                        <a href="{{ route('password.request') }}" class="text-sm text-indigo-600 hover:underline">Forgot password?</a>
                    </div>
                    <button type="submit" class="w-full bg-indigo-600 text-white px-4 py-2 rounded-md font-semibold hover:bg-indigo-700 transition duration-300">Login</button>
                </form>
                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600">or login with</p>
                    <div class="flex justify-center space-x-4 mt-4">
                        <a href="#" class="w-12 h-12 flex items-center justify-center border-2 border-gray-300 rounded-full hover:bg-gray-100">
                            <i class="fab fa-google text-red-600"></i>
                        </a>
                        <a href="#" class="w-12 h-12 flex items-center justify-center border-2 border-gray-300 rounded-full hover:bg-gray-100">
                            <i class="fab fa-github text-gray-800"></i>
                        </a>
                    </div>
                </div>
                <p class="mt-8 text-center text-sm text-gray-600">
                    Don't have an account? <a href="register.html" class="text-indigo-600 hover:underline">Register here</a>
                </p>
            </div>
        </div>
    </div>
@endsection
