@extends('layouts.panel')

@section('title', 'Secure File Lock and Unlock')
@section('search-action', 'profile.html')
@section('search-placeholder', 'Search...')

@section('content')
    <div class="mb-8">
        <h3 class="text-3xl font-bold text-slate-800 tracking-tight">Account Settings</h3>
        <p class="text-slate-500 mt-1">Manage your identity and security credentials.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden h-fit">
            <div class="h-32 bg-gradient-to-r from-indigo-600 to-blue-600 relative">
                <img src="https://images.unsplash.com/photo-1557683316-973673baf926?auto=format&fit=crop&w=400&q=80" alt="Pattern" class="w-full h-full object-cover mix-blend-overlay opacity-50">
            </div>
            <div class="px-6 pb-8 text-center">
                <div class="relative -mt-16 mb-4">
                    <img class="w-32 h-32 rounded-3xl border-4 border-white mx-auto shadow-xl object-cover" src="https://ui-avatars.com/api/?name={{ urlencode($userModel->name) }}&background=6366f1&color=fff" alt="Profile">
                    <button type="button" class="absolute bottom-0 right-1/2 translate-x-12 bg-white p-2.5 rounded-xl shadow-lg text-indigo-600 hover:text-indigo-800 transition-all active:scale-95 border border-slate-50">
                        <i class="fas fa-camera text-sm"></i>
                    </button>
                </div>
                <h4 class="text-2xl font-bold text-slate-800">{{ $userModel->name }}</h4>
                <p class="text-indigo-600 font-bold text-xs uppercase tracking-widest mt-1">{{ $userModel->role?->display_name ?? 'User' }}</p>

                <div class="mt-8 grid grid-cols-3 gap-4 border-y border-slate-50 py-6">
                    <div>
                        <p class="text-xl font-bold text-slate-800">{{ number_format($stats['vaulted']) }}</p>
                        <p class="text-[10px] text-slate-400 uppercase font-bold">Vaulted</p>
                    </div>
                    <div>
                        <p class="text-xl font-bold text-slate-800">{{ number_format($stats['access']) }}</p>
                        <p class="text-[10px] text-slate-400 uppercase font-bold">Access</p>
                    </div>
                    <div>
                        <p class="text-xl font-bold text-slate-800">{{ number_format($stats['events']) }}</p>
                        <p class="text-[10px] text-slate-400 uppercase font-bold">Events</p>
                    </div>
                </div>

                <div class="mt-8 space-y-4 text-left">
                    <div class="flex items-center text-slate-600 group">
                        <div class="bg-slate-50 p-2 rounded-lg mr-3 group-hover:bg-indigo-50 transition-colors">
                            <i class="fas fa-envelope text-indigo-500 text-xs"></i>
                        </div>
                        <span class="text-sm font-medium">{{ $userModel->email }}</span>
                    </div>
                    <div class="flex items-center text-slate-600 group">
                        <div class="bg-slate-50 p-2 rounded-lg mr-3 group-hover:bg-indigo-50 transition-colors">
                            <i class="fas fa-shield-alt text-indigo-500 text-xs"></i>
                        </div>
                        <span class="text-sm font-medium">AES-256 Protocol Enabled</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-50 bg-slate-50/50">
                    <h4 class="text-lg font-bold text-slate-800">Identity Details</h4>
                </div>
                <form class="p-8" method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', $userModel->name) }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-indigo-600 outline-none transition-all font-medium text-slate-700" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Email Address</label>
                            <input type="email" name="email" value="{{ old('email', $userModel->email) }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-indigo-600 outline-none transition-all font-medium text-slate-700" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Phone Reference</label>
                            <input type="text" name="phone" value="{{ old('phone', $userModel->profile?->phone) }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-indigo-600 outline-none transition-all font-medium text-slate-700">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">System Role</label>
                            <input type="text" value="{{ $userModel->role?->display_name ?? 'User' }}" readonly class="w-full px-4 py-3 bg-slate-100 border border-slate-100 rounded-xl outline-none font-bold text-slate-500 cursor-not-allowed">
                        </div>
                    </div>
                    <div class="mt-6">
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Access Bio</label>
                        <textarea name="bio" rows="4" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-indigo-600 outline-none transition-all font-medium text-slate-700">{{ old('bio', $userModel->profile?->bio) }}</textarea>
                    </div>
                    <div class="mt-8 flex justify-end">
                        <button type="submit" class="bg-indigo-600 text-white px-10 py-3 rounded-2xl font-bold text-sm hover:shadow-xl hover:shadow-indigo-500/20 transition-all active:scale-95">
                            Update Identity
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between">
                    <h4 class="text-lg font-bold text-slate-800">Security Credentials</h4>
                    <span class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-lg text-[10px] font-bold uppercase tracking-widest">Highly Secure</span>
                </div>
                <form class="p-8" method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="space-y-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Current Authorization Key</label>
                            <input type="password" name="current_password" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-indigo-600 outline-none transition-all font-medium text-slate-700" required autocomplete="current-password">
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">New Security Key</label>
                                <input type="password" name="password" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-indigo-600 outline-none transition-all font-medium text-slate-700" required autocomplete="new-password">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Confirm Key</label>
                                <input type="password" name="password_confirmation" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-indigo-600 outline-none transition-all font-medium text-slate-700" required autocomplete="new-password">
                            </div>
                        </div>
                    </div>
                    <div class="mt-8 flex justify-end">
                        <button type="submit" class="bg-amber-500 text-white px-10 py-3 rounded-2xl font-bold text-sm hover:shadow-xl hover:shadow-amber-500/20 transition-all active:scale-95">
                            Update Security Key
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
