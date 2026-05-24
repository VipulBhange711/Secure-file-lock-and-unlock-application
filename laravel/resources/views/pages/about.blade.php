@extends('layouts.marketing')

@section('title', 'Secure File Lock and Unlock')

@section('main')
        <!-- About Section -->
        <section class="py-20">
            <div class="container mx-auto px-6">
                <h2 class="text-4xl font-bold text-center text-gray-800 mb-12">About SecureFile</h2>
                <div class="flex flex-wrap">
                    <div class="w-full md:w-1/2 px-4">
                        <h3 class="text-2xl font-semibold text-gray-800 mb-4">Our Mission</h3>
                        <p class="text-gray-600 mb-6">
                            Our mission is to provide a robust and user-friendly security system for protecting confidential files. We leverage advanced encryption and controlled access mechanisms to ensure data confidentiality, integrity, and secure storage.
                        </p>
                        <p class="text-gray-600">
                            The Secure File Lock and Unlock Application is designed to meet the highest security standards, offering peace of mind to individuals and businesses alike.
                        </p>
                    </div>
                    <div class="w-full md:w-1/2 px-4">
                        <img src="https://via.placeholder.com/500x300" alt="Our Mission" class="rounded-lg shadow-lg">
                    </div>
                </div>
            </div>
        <section class="bg-gray-100 py-20">
            <div class="container mx-auto px-6">
                <h2 class="text-4xl font-bold text-center text-gray-800 mb-12">Meet the Team</h2>
                <div class="flex flex-wrap justify-center">
                    <div class="w-full md:w-1/3 px-4 mb-8">
                        <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                            <img src="https://via.placeholder.com/150" alt="Team Member" class="w-32 h-32 rounded-full mx-auto mb-4">
                            <h4 class="text-xl font-semibold text-gray-800">Pallavi Chandrashekhar Bhange</h4>
                            <p class="text-gray-600">Lead Developer</p>
                        </div>
                    </div>
                    <div class="w-full md:w-1/3 px-4 mb-8">
                        <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                            <img src="https://via.placeholder.com/150" alt="Team Member" class="w-32 h-32 rounded-full mx-auto mb-4">
                            <h4 class="text-xl font-semibold text-gray-800">Mamta Daph</h4>
                            <p class="text-gray-600">Project Guide</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
@endsection
