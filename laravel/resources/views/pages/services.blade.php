@extends('layouts.marketing')

@section('title', 'Secure File Lock and Unlock')

@section('main')
        <!-- Services Section -->
        <section class="py-20">
            <div class="container mx-auto px-6">
                <h2 class="text-4xl font-bold text-center text-gray-800 mb-12">Our Services</h2>
                <div class="flex flex-wrap">
                    <div class="w-full md:w-1/3 px-4 mb-8">
                        <div class="bg-white rounded-lg shadow-lg p-8">
                            <div class="text-4xl text-indigo-600 mb-4"><i class="fas fa-file-shield"></i></div>
                            <h3 class="text-2xl font-semibold text-gray-800 mb-2">File Encryption</h3>
                            <p class="text-gray-600">Secure your files with AES encryption, ensuring that your data is protected from unauthorized access.</p>
                        </div>
                    </div>
                    <div class="w-full md:w-1/3 px-4 mb-8">
                        <div class="bg-white rounded-lg shadow-lg p-8">
                            <div class="text-4xl text-indigo-600 mb-4"><i class="fas fa-database"></i></div>
                            <h3 class="text-2xl font-semibold text-gray-800 mb-2">Secure Storage</h3>
                            <p class="text-gray-600">Store your encrypted files in a secure, centralized location with restricted access and regular backups.</p>
                        </div>
                    </div>
                    <div class="w-full md:w-1/3 px-4 mb-8">
                        <div class="bg-white rounded-lg shadow-lg p-8">
                            <div class="text-4xl text-indigo-600 mb-4"><i class="fas fa-chart-line"></i></div>
                            <h3 class="text-2xl font-semibold text-gray-800 mb-2">Activity Monitoring</h3>
                            <p class="text-gray-600">Track all file-related activities through a comprehensive dashboard with real-time charts and logs.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
@endsection
