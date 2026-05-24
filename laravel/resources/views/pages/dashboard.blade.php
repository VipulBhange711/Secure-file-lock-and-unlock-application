@extends('layouts.panel')

@section('title', 'Secure File Lock and Unlock')
@section('search-action', 'dashboard.html')
@section('search-placeholder', 'Search files, logs...')

@section('content')
                    <!-- Welcome Section -->
                    <div class="bg-gradient-to-r from-indigo-600 to-blue-600 rounded-3xl p-8 mb-8 relative overflow-hidden shadow-xl shadow-indigo-200">
                        <div class="relative z-10 md:w-2/3">
                            <h1 class="text-3xl font-bold text-white mb-2">Welcome back, {{ $firstName }}! 👋</h1>
                            <p class="text-indigo-100 text-lg mb-6">Your security dashboard is looking good. You have {{ $alertsCount }} new security alerts to review today.</p>
                            <a href="analytics.html" class="inline-flex bg-white text-indigo-600 px-6 py-2.5 rounded-xl font-bold text-sm hover:shadow-lg transition-all active:scale-95">
                                View Security Report
                            </a>
                        </div>
                        <!-- Relatable Image/Illustration -->
                        <div class="absolute right-0 bottom-0 top-0 w-1/3 hidden md:flex items-center justify-center">
                            <img src="https://cdni.iconscout.com/illustration/premium/thumb/file-security-4439167-3682912.png" alt="Security Illustration" class="h-full object-contain p-4 drop-shadow-2xl">
                        </div>
                        <div class="absolute -right-20 -top-20 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                    </div>

                    <!-- Stats Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-indigo-500/5 transition-all duration-300 group">
                            <div class="flex justify-between items-start mb-4">
                                <div class="bg-indigo-50 p-3 rounded-2xl group-hover:bg-indigo-600 transition-colors duration-300">
                                    <i class="fas fa-file-shield text-indigo-600 group-hover:text-white"></i>
                                </div>
                                <span class="text-xs font-bold text-green-500 bg-green-50 px-2 py-1 rounded-lg">+12.5%</span>
                            </div>
                            <p class="text-slate-500 text-sm font-medium mb-1">Locked Files</p>
                            <h3 class="text-2xl font-bold text-slate-800">{{ number_format($stats['locked_files']) }}</h3>
                        </div>
                        
                        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-blue-500/5 transition-all duration-300 group">
                            <div class="flex justify-between items-start mb-4">
                                <div class="bg-blue-50 p-3 rounded-2xl group-hover:bg-blue-600 transition-colors duration-300">
                                    <i class="fas fa-unlock-alt text-blue-600 group-hover:text-white"></i>
                                </div>
                                <span class="text-xs font-bold text-blue-500 bg-blue-50 px-2 py-1 rounded-lg">+4.2%</span>
                            </div>
                            <p class="text-slate-500 text-sm font-medium mb-1">Decrypted Today</p>
                            <h3 class="text-2xl font-bold text-slate-800">{{ number_format($stats['decrypted_today']) }}</h3>
                        </div>

                        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-orange-500/5 transition-all duration-300 group">
                            <div class="flex justify-between items-start mb-4">
                                <div class="bg-orange-50 p-3 rounded-2xl group-hover:bg-orange-600 transition-colors duration-300">
                                    <i class="fas fa-user-shield text-orange-600 group-hover:text-white"></i>
                                </div>
                                <span class="text-xs font-bold text-red-500 bg-red-50 px-2 py-1 rounded-lg">-2.1%</span>
                            </div>
                            <p class="text-slate-500 text-sm font-medium mb-1">Security Alerts</p>
                            <h3 class="text-2xl font-bold text-slate-800">{{ number_format($stats['security_alerts']) }}</h3>
                        </div>

                        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-emerald-500/5 transition-all duration-300 group">
                            <div class="flex justify-between items-start mb-4">
                                <div class="bg-emerald-50 p-3 rounded-2xl group-hover:bg-emerald-600 transition-colors duration-300">
                                    <i class="fas fa-hdd text-emerald-600 group-hover:text-white"></i>
                                </div>
                                <span class="text-xs font-bold text-emerald-500 bg-emerald-50 px-2 py-1 rounded-lg">Healthy</span>
                            </div>
                            <p class="text-slate-500 text-sm font-medium mb-1">Vault Storage</p>
                            <h3 class="text-2xl font-bold text-slate-800">{{ $stats['vault_storage_gb'] }} <span class="text-sm text-slate-400">GB</span></h3>
                        </div>
                    </div>

                    <!-- Charts & Recent Activity -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- Chart -->
                        <div class="lg:col-span-2 bg-white rounded-3xl p-8 border border-slate-100 shadow-sm">
                            <div class="flex justify-between items-center mb-8">
                                <h4 class="text-xl font-bold text-slate-800">Encryption Activity</h4>
                                <select class="bg-slate-50 border-none outline-none text-xs font-bold text-slate-500 px-4 py-2 rounded-xl focus:ring-2 focus:ring-indigo-500">
                                    <option>Last 7 Days</option>
                                    <option>Last 30 Days</option>
                                </select>
                            </div>
                            <canvas id="fileOpsChart" height="300"></canvas>
                        </div>

                        <!-- User Distribution -->
                        <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm">
                            <h4 class="text-xl font-bold text-slate-800 mb-8">Access Level</h4>
                            <canvas id="userActivityChart" height="300"></canvas>
                            <div class="mt-8 space-y-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-indigo-600 rounded-full mr-3"></div>
                                        <span class="text-sm font-medium text-slate-600">Admin</span>
                                    </div>
                                    <span class="text-sm font-bold text-slate-800">65%</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-blue-400 rounded-full mr-3"></div>
                                        <span class="text-sm font-medium text-slate-600">Editor</span>
                                    </div>
                                    <span class="text-sm font-bold text-slate-800">25%</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-slate-200 rounded-full mr-3"></div>
                                        <span class="text-sm font-medium text-slate-600">Viewer</span>
                                    </div>
                                    <span class="text-sm font-bold text-slate-800">10%</span>
                                </div>
                            </div>
                        </div>

                        <!-- Activity Table -->
                        <div class="lg:col-span-3 bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                            <div class="p-8 border-b border-slate-50 flex justify-between items-center">
                                <h4 class="text-xl font-bold text-slate-800">Recent Security Events</h4>
                                <a href="analytics.html" class="text-indigo-600 hover:text-indigo-800 font-bold text-sm flex items-center">
                                    Download Logs <i class="fas fa-download ml-2"></i>
                                </a>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-left">
                                    <thead>
                                        <tr class="bg-slate-50/50 text-slate-400 uppercase text-[10px] font-bold tracking-widest">
                                            <th class="py-4 px-8">Resource</th>
                                            <th class="py-4 px-8">Authorized User</th>
                                            <th class="py-4 px-8">Operation</th>
                                            <th class="py-4 px-8 text-center">Status</th>
                                            <th class="py-4 px-8 text-center">Timestamp</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-50">
                                        @forelse($recentEvents as $event)
                                            @php
                                                $operationLabel = $event->operation_label;
                                                $statusLabel = $event->success ? 'Verified' : 'Denied';
                                                $statusClass = $event->success ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600';
                                                $resourceLabel = $event->vaultRecord?->label ?? ($event->metadata['resource'] ?? 'System');
                                                $userLabel = $event->user?->name ?? 'Guest';
                                            @endphp
                                            <tr class="hover:bg-slate-50 transition-colors">
                                                <td class="py-5 px-8">
                                                    <div class="flex items-center space-x-3">
                                                        <div class="bg-slate-50 p-2 rounded-lg">
                                                            <i class="far fa-file text-slate-400"></i>
                                                        </div>
                                                        <span class="text-sm font-bold text-slate-700">{{ $resourceLabel }}</span>
                                                    </div>
                                                </td>
                                                <td class="py-5 px-8">
                                                    <div class="flex items-center space-x-3">
                                                        <img class="w-7 h-7 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode($userLabel) }}&background=6366f1&color=fff" alt="">
                                                        <span class="text-sm font-medium text-slate-600">{{ $userLabel }}</span>
                                                    </div>
                                                </td>
                                                <td class="py-5 px-8">
                                                    <span class="text-xs font-bold text-slate-500 bg-slate-100 px-3 py-1 rounded-full">{{ $operationLabel }}</span>
                                                </td>
                                                <td class="py-5 px-8 text-center">
                                                    <span class="{{ $statusClass }} py-1 px-4 rounded-full text-[10px] font-extrabold uppercase">{{ $statusLabel }}</span>
                                                </td>
                                                <td class="py-5 px-8 text-center text-xs font-medium text-slate-400">{{ $event->created_at->format('h:i A') }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="py-10 px-8 text-center text-sm font-medium text-slate-400">No recent events.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
@endsection

@section('page-scripts')
    <script>
        window.__CHART_DATA__ = {!! json_encode($chartData) !!};
    </script>
@endsection
