@extends('layouts.marketing')

@section('title', 'Secure File Lock and Unlock')

@section('main')
        <!-- Features Section -->
        <section class="py-20">
            <div class="container mx-auto px-6">
                <h2 class="text-4xl font-bold text-center text-gray-800 mb-12">Key Features</h2>
                <div class="flex flex-wrap items-center mb-12">
                    <div class="w-full md:w-1/2 px-4">
                        <h3 class="text-2xl font-semibold text-gray-800 mb-4">Modern Dashboard</h3>
                        <p class="text-gray-600">Our dashboard provides a clean and intuitive interface for managing your files and monitoring activity. It's designed to be both powerful and easy to use.</p>
                    </div>
                    <div class="w-full md:w-1/2 px-4">
                        <img src="https://via.placeholder.com/500x300" alt="Modern Dashboard" class="rounded-lg shadow-lg">
                    </div>
                </div>
                <div class="flex flex-wrap items-center mb-12 flex-row-reverse">
                    <div class="w-full md:w-1/2 px-4">
                        <h3 class="text-2xl font-semibold text-gray-800 mb-4">User Management</h3>
                        <p class="text-gray-600">Easily manage users and their permissions with our role-based access control system. You have full control over who can access your files.</p>
                    </div>
                    <div class="w-full md:w-1/2 px-4">
                        <img src="https://via.placeholder.com/500x300" alt="User Management" class="rounded-lg shadow-lg">
                    </div>
                </div>
                <div class="flex flex-wrap items-center">
                    <div class="w-full md:w-1/2 px-4">
                        <h3 class="text-2xl font-semibold text-gray-800 mb-4">Advanced Security</h3>
                        <p class="text-gray-600">We use industry-standard AES encryption to protect your files. Your data is secure both in transit and at rest.</p>
                    </div>
                    <div class="w-full md:w-1/2 px-4">
                        <img src="https://via.placeholder.com/500x300" alt="Advanced Security" class="rounded-lg shadow-lg">
                    </div>
                </div>
            </div>
        </section>
@endsection
