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
<body class="bg-slate-50 font-sans">
    <div class="flex h-screen overflow-hidden">
        <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col transition-all duration-300 ease-in-out transform lg:translate-x-0 -translate-x-full lg:static fixed z-40 h-full">
            <div class="px-6 py-8 flex items-center space-x-3">
                <div class="bg-indigo-600 p-2 rounded-lg">
                    <i class="fas fa-shield-alt text-white text-xl"></i>
                </div>
                <h2 class="text-xl font-bold text-white tracking-tight">SecureFile</h2>
            </div>

            <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">
                <p class="px-4 text-xs font-semibold text-slate-500 uppercase mb-2">Main Menu</p>
                <a href="dashboard.html" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->is('dashboard.html') ? 'text-white bg-indigo-600 shadow-lg shadow-indigo-600/20' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i class="fas fa-th-large mr-3 w-5"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
                @if(auth()->user()?->can('manage-users'))
                    <a href="users.html" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->is('users.html') ? 'text-white bg-indigo-600 shadow-lg shadow-indigo-600/20' : 'hover:bg-slate-800 hover:text-white' }}">
                        <i class="fas fa-users-cog mr-3 w-5"></i>
                        <span class="font-medium">User Access</span>
                    </a>
                @endif
                <a href="data-management.html" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->is('data-management.html') ? 'text-white bg-indigo-600 shadow-lg shadow-indigo-600/20' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i class="fas fa-folder-open mr-3 w-5"></i>
                    <span class="font-medium">File Vault</span>
                </a>

                <p class="px-4 text-xs font-semibold text-slate-500 uppercase mt-8 mb-2">Reporting</p>
                @if(auth()->user()?->can('view-analytics'))
                    <a href="analytics.html" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->is('analytics.html') ? 'text-white bg-indigo-600 shadow-lg shadow-indigo-600/20' : 'hover:bg-slate-800 hover:text-white' }}">
                        <i class="fas fa-chart-line mr-3 w-5"></i>
                        <span class="font-medium">Security Logs</span>
                    </a>
                @endif

                <p class="px-4 text-xs font-semibold text-slate-500 uppercase mt-8 mb-2">Account</p>
                <a href="profile.html" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 {{ request()->is('profile.html') ? 'text-white bg-indigo-600 shadow-lg shadow-indigo-600/20' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i class="fas fa-user-circle mr-3 w-5"></i>
                    <span class="font-medium">Profile</span>
                </a>
                <button type="button" onclick="document.getElementById('logout-form').submit();" class="w-full flex items-center px-4 py-3 hover:bg-red-500/10 hover:text-red-400 rounded-xl transition-all duration-200 text-left">
                    <i class="fas fa-sign-out-alt mr-3 w-5"></i>
                    <span class="font-medium">Logout</span>
                </button>
                <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
                    @csrf
                </form>
            </nav>

            <div class="p-4 m-4 bg-slate-800 rounded-2xl">
                <div class="flex items-center space-x-3 mb-3">
                    <div class="bg-green-500 w-2 h-2 rounded-full animate-pulse"></div>
                    <p class="text-xs font-medium text-slate-400">System Secure</p>
                </div>
                <p class="text-[10px] text-slate-500 leading-relaxed">Your data is being protected with AES-256 encryption protocol.</p>
            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden relative">
            <header class="bg-white/80 backdrop-blur-md border-b border-slate-100 z-30">
                <div class="flex justify-between items-center py-4 px-8">
                    <div class="flex items-center space-x-4">
                        <button class="text-slate-500 lg:hidden focus:outline-none p-2 hover:bg-slate-100 rounded-lg">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <form method="GET" action="@yield('search-action', '#')" class="hidden md:flex items-center bg-slate-100 px-4 py-2 rounded-xl border border-slate-200 focus-within:ring-2 focus-within:ring-indigo-500 focus-within:bg-white transition-all duration-200">
                            <i class="fas fa-search text-slate-400 mr-3"></i>
                            <input type="text" name="q" value="{{ request('q') }}" placeholder="@yield('search-placeholder', 'Search...')" class="bg-transparent border-none outline-none text-sm text-slate-700 w-64">
                        </form>
                    </div>

                    <div class="flex items-center space-x-6">
                        <a href="analytics.html" class="relative text-slate-400 hover:text-indigo-600 transition-colors duration-200 p-2 hover:bg-indigo-50 rounded-xl">
                            <i class="fas fa-bell text-lg"></i>
                            @if(($unreadAlertsCount ?? 0) > 0)
                                <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                            @endif
                        </a>

                        <div class="h-8 w-px bg-slate-200 mx-2"></div>

                        <div class="flex items-center space-x-3 group">
                            <div class="text-right hidden sm:block">
                                <p class="text-sm font-bold text-slate-800 group-hover:text-indigo-600 transition-colors">{{ auth()->user()?->name }}</p>
                                <p class="text-[10px] text-slate-400 font-medium">{{ auth()->user()?->role?->display_name ?? 'User' }}</p>
                            </div>
                            <div class="relative">
                                <img class="h-10 w-10 rounded-xl object-cover border-2 border-white shadow-md group-hover:scale-105 transition-transform duration-200" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()?->name ?? 'User') }}&background=6366f1&color=fff" alt="User">
                                <div class="absolute -bottom-1 -right-1 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-50 p-8">
                <div class="max-w-7xl mx-auto">
                    @if(session('status'))
                        <div class="mb-6 bg-emerald-50 border border-emerald-100 text-emerald-700 px-5 py-4 rounded-2xl font-medium">
                            {{ session('status') }}
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="mb-6 bg-rose-50 border border-rose-100 text-rose-700 px-5 py-4 rounded-2xl font-medium">
                            <ul class="list-disc pl-6 space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
    @yield('page-scripts')
</body>
</html>
