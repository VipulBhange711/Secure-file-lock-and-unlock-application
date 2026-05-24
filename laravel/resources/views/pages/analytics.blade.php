@extends('layouts.panel')

@section('title', 'Secure File Lock and Unlock')
@section('search-action', 'analytics.html')
@section('search-placeholder', 'Search logs, events...')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <div>
            <h3 class="text-3xl font-bold text-slate-800 tracking-tight">Security Analytics</h3>
            <p class="text-slate-500 mt-1">Monitor encryption events and system health in real-time.</p>
        </div>
        <div class="flex space-x-3">
            <button type="button" class="bg-white border border-slate-200 text-slate-700 px-4 py-2 rounded-xl font-bold text-sm hover:bg-slate-50 transition-all flex items-center">
                <i class="fas fa-calendar-alt mr-2 text-indigo-500"></i> Date Range
            </button>
            <a href="{{ route('analytics.export') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-xl font-bold text-sm hover:shadow-lg transition-all flex items-center">
                <i class="fas fa-file-export mr-2"></i> Export CSV
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 border-l-4 border-l-indigo-500">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Total Encryptions</p>
            <div class="flex items-end justify-between">
                <h3 class="text-3xl font-bold text-slate-800">{{ number_format($kpis['encryptions']) }}</h3>
                @php($delta = (int) ($kpis['encryptions_delta'] ?? 0))
                <span class="text-xs font-bold {{ $delta < 0 ? 'text-rose-500' : 'text-green-500' }}">
                    <i class="fas {{ $delta < 0 ? 'fa-arrow-down' : 'fa-arrow-up' }} mr-1"></i>
                    {{ $delta }}%
                </span>
            </div>
        </div>
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 border-l-4 border-l-green-500">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Successful Logins</p>
            <div class="flex items-end justify-between">
                <h3 class="text-3xl font-bold text-slate-800">{{ number_format($kpis['login_success']) }}</h3>
                @php($delta = (int) ($kpis['login_success_delta'] ?? 0))
                <span class="text-xs font-bold {{ $delta < 0 ? 'text-rose-500' : 'text-green-500' }}">
                    <i class="fas {{ $delta < 0 ? 'fa-arrow-down' : 'fa-arrow-up' }} mr-1"></i>
                    {{ $delta }}%
                </span>
            </div>
        </div>
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 border-l-4 border-l-rose-500">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Failed Login Attempts</p>
            <div class="flex items-end justify-between">
                <h3 class="text-3xl font-bold text-slate-800">{{ number_format($kpis['login_failed']) }}</h3>
                @php($delta = (int) ($kpis['login_failed_delta'] ?? 0))
                <span class="text-xs font-bold {{ $delta < 0 ? 'text-green-500' : 'text-rose-500' }}">
                    <i class="fas {{ $delta < 0 ? 'fa-arrow-down' : 'fa-arrow-up' }} mr-1"></i>
                    {{ $delta }}%
                </span>
            </div>
        </div>
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 border-l-4 border-l-orange-500">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Active Users</p>
            <div class="flex items-end justify-between">
                <h3 class="text-3xl font-bold text-slate-800">{{ number_format($kpis['active_users']) }}</h3>
                @php($delta = (int) ($kpis['active_users_delta'] ?? 0))
                <span class="text-xs font-bold {{ $delta < 0 ? 'text-rose-500' : 'text-green-500' }}">
                    <i class="fas {{ $delta < 0 ? 'fa-arrow-down' : 'fa-arrow-up' }} mr-1"></i>
                    {{ $delta }}%
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
            <h4 class="text-xl font-bold text-slate-800 mb-6">Monthly File Activity</h4>
            <canvas id="monthlyActivityChart" height="250"></canvas>
        </div>
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
            <h4 class="text-xl font-bold text-slate-800 mb-6">File Type Distribution</h4>
            <canvas id="fileTypeChart" height="250"></canvas>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 lg:col-span-2">
            <h4 class="text-xl font-bold text-slate-800 mb-6">Login Success vs Failure</h4>
            <canvas id="loginSuccessChart" height="250"></canvas>
        </div>
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
            <h4 class="text-xl font-bold text-slate-800 mb-6">System Health</h4>
            <div class="space-y-8">
                <div>
                    <div class="flex justify-between mb-3">
                        <span class="text-sm font-bold text-slate-600">CPU Usage</span>
                        <span class="text-sm font-bold text-indigo-600">{{ $metrics['cpu'] }}%</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2">
                        <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $metrics['cpu'] }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between mb-3">
                        <span class="text-sm font-bold text-slate-600">Memory Usage</span>
                        <span class="text-sm font-bold text-green-600">{{ $metrics['memory'] }}%</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2">
                        <div class="bg-green-500 h-2 rounded-full" style="width: {{ $metrics['memory'] }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between mb-3">
                        <span class="text-sm font-bold text-slate-600">Storage Capacity</span>
                        <span class="text-sm font-bold text-orange-600">{{ $metrics['storage'] }}%</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2">
                        <div class="bg-orange-500 h-2 rounded-full" style="width: {{ $metrics['storage'] }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between mb-3">
                        <span class="text-sm font-bold text-slate-600">Network Traffic</span>
                        <span class="text-sm font-bold text-rose-600">{{ $metrics['traffic'] }}%</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2">
                        <div class="bg-rose-500 h-2 rounded-full" style="width: {{ $metrics['traffic'] }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-scripts')
    <script>
        window.__CHART_DATA__ = {!! json_encode($chartData) !!};
    </script>
@endsection
