<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Secure File Lock and Unlock')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-gray-100 font-sans">
    <nav class="bg-white shadow-md">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="index.html" class="text-2xl font-bold text-gray-800">
                <i class="fas fa-shield-alt text-indigo-600"></i>
                SecureFile
            </a>
            <div class="hidden md:flex items-center space-x-6">
                <a href="index.html" class="text-gray-600 hover:text-indigo-600">Home</a>
                <a href="about.html" class="text-gray-600 hover:text-indigo-600">About</a>
                <a href="services.html" class="text-gray-600 hover:text-indigo-600">Services</a>
                <a href="features.html" class="text-gray-600 hover:text-indigo-600">Features</a>
                <a href="contact.html" class="text-gray-600 hover:text-indigo-600">Contact</a>
            </div>
            <div class="hidden md:flex items-center space-x-4">
                @guest
                    <a href="login.html" class="text-gray-600 hover:text-indigo-600">Login</a>
                    <a href="register.html" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition duration-300">Register</a>
                @endguest
                @auth
                    <a href="dashboard.html" class="text-gray-600 hover:text-indigo-600">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition duration-300">Logout</button>
                    </form>
                @endauth
            </div>
            <div class="md:hidden">
                <button class="text-gray-800 focus:outline-none">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>

    <main>
        @yield('main')
    </main>

    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-6">
            <div class="md:flex justify-between">
                <div class="mb-6 md:mb-0">
                    <h3 class="text-2xl font-bold">
                        <i class="fas fa-shield-alt text-indigo-500"></i>
                        SecureFile
                    </h3>
                    <p class="mt-2 text-gray-400">
                        &copy; 2026 SecureFile. All rights reserved.
                    </p>
                </div>
                <div class="flex space-x-6">
                    <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-github"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
    @yield('page-scripts')
</body>
</html>
