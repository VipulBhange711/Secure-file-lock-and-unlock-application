@extends('layouts.marketing')

@section('title', 'Secure File Lock and Unlock')

@section('main')
        <!-- Contact Section -->
        <section class="py-20">
            <div class="container mx-auto px-6">
                <h2 class="text-4xl font-bold text-center text-gray-800 mb-12">Contact Us</h2>
                <div class="flex flex-wrap">
                    <div class="w-full md:w-1/2 px-4 mb-8">
                        <h3 class="text-2xl font-semibold text-gray-800 mb-4">Get in Touch</h3>
                        @if(session('status'))
                            <div class="mb-6 bg-emerald-50 border border-emerald-100 text-emerald-700 px-5 py-4 rounded-lg font-medium">
                                {{ session('status') }}
                            </div>
                        @endif
                        <form method="POST" action="{{ route('contact.send') }}">
                            @csrf
                            <div class="mb-4">
                                <label for="name" class="block text-gray-700 font-semibold mb-2">Name</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600" required>
                                @error('name')
                                    <p class="mt-2 text-sm text-rose-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label for="email" class="block text-gray-700 font-semibold mb-2">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600" required>
                                @error('email')
                                    <p class="mt-2 text-sm text-rose-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label for="message" class="block text-gray-700 font-semibold mb-2">Message</label>
                                <textarea id="message" name="message" rows="5" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600" required>{{ old('message') }}</textarea>
                                @error('message')
                                    <p class="mt-2 text-sm text-rose-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                            <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-md font-semibold hover:bg-indigo-700 transition duration-300">Send Message</button>
                        </form>
                    </div>
                    <div class="w-full md:w-1/2 px-4">
                        <h3 class="text-2xl font-semibold text-gray-800 mb-4">Contact Information</h3>
                        <p class="text-gray-600 mb-4">Feel free to reach out to us through any of the following methods:</p>
                        <ul class="text-gray-600">
                            <li class="mb-2"><i class="fas fa-map-marker-alt mr-2"></i>123 Security Lane, Suite 100, Tech City, 12345</li>
                            <li class="mb-2"><i class="fas fa-phone-alt mr-2"></i>(123) 456-7890</li>
                            <li class="mb-2"><i class="fas fa-envelope mr-2"></i>contact@securefile.com</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
@endsection
