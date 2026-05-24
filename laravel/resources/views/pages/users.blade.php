@extends('layouts.panel')

@section('title', 'Secure File Lock and Unlock')
@section('search-action', 'users.html')
@section('search-placeholder', 'Search users by name or email...')

@section('content')
    @php
        $roleColorMap = [
            'admin' => 'bg-indigo-50 text-indigo-600',
            'security_analyst' => 'bg-blue-50 text-blue-600',
            'file_manager' => 'bg-amber-50 text-amber-600',
            'user' => 'bg-slate-100 text-slate-600',
        ];
    @endphp

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h3 class="text-3xl font-bold text-slate-800 tracking-tight">User Access Management</h3>
            <p class="text-slate-500 mt-1">Control who can access your encrypted file vault.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-2xl font-bold text-sm hover:shadow-xl hover:shadow-indigo-500/20 transition-all flex items-center justify-center">
            <i class="fas fa-user-plus mr-2"></i> Add New User
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-6 border-b border-slate-50 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <form method="GET" action="users.html" class="flex items-center space-x-4">
                <select name="role" class="bg-slate-50 border-none outline-none text-xs font-bold text-slate-500 px-4 py-2 rounded-xl focus:ring-2 focus:ring-indigo-500">
                    <option value="">All Roles</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}" @selected(request('role') === $role->name)>{{ $role->display_name }}</option>
                    @endforeach
                </select>
                <select name="status" class="bg-slate-50 border-none outline-none text-xs font-bold text-slate-500 px-4 py-2 rounded-xl focus:ring-2 focus:ring-indigo-500">
                    <option value="">All Status</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="restricted" @selected(request('status') === 'restricted')>Restricted</option>
                </select>
                @if(request('q'))
                    <input type="hidden" name="q" value="{{ request('q') }}">
                @endif
                <button type="submit" class="hidden"></button>
            </form>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">
                @if($users->total() > 0)
                    Showing {{ $users->firstItem() }}-{{ $users->lastItem() }} of {{ $users->total() }} users
                @else
                    Showing 0 users
                @endif
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/50 text-slate-400 uppercase text-[10px] font-bold tracking-widest">
                        <th class="py-4 px-8">Identity</th>
                        <th class="py-4 px-8">Permission Level</th>
                        <th class="py-4 px-8">Status</th>
                        <th class="py-4 px-8 text-center">Recent Access</th>
                        <th class="py-4 px-8 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($users as $user)
                        @php
                            $roleKey = $user->role?->name ?? 'user';
                            $roleDisplay = $user->role?->display_name ?? 'User';
                            $roleClasses = $roleColorMap[$roleKey] ?? 'bg-slate-100 text-slate-600';
                            $statusKey = $user->status ?? 'active';
                            $statusText = $statusKey === 'restricted' ? 'Restricted' : 'Active';
                            $statusClasses = $statusKey === 'restricted' ? 'text-rose-500' : 'text-emerald-500';
                            $dotClasses = $statusKey === 'restricted' ? 'bg-rose-500' : 'bg-emerald-500';
                        @endphp
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="py-5 px-8 whitespace-nowrap">
                                <div class="flex items-center space-x-3">
                                    <img class="w-10 h-10 rounded-xl border-2 border-white shadow-sm" src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=6366f1&color=fff" alt="">
                                    <div>
                                        <p class="text-sm font-bold text-slate-700">{{ $user->name }}</p>
                                        <p class="text-[10px] text-slate-400 font-medium">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-5 px-8">
                                <span class="{{ $roleClasses }} px-3 py-1 rounded-lg text-[10px] font-bold uppercase">{{ $roleDisplay }}</span>
                            </td>
                            <td class="py-5 px-8">
                                <span class="flex items-center {{ $statusClasses }} text-xs font-bold">
                                    <span class="w-2 h-2 {{ $dotClasses }} rounded-full mr-2"></span> {{ $statusText }}
                                </span>
                            </td>
                            <td class="py-5 px-8 text-center text-xs font-medium text-slate-500">
                                {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Never' }}
                            </td>
                            <td class="py-5 px-8 text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <a href="{{ route('admin.users.show', $user) }}" class="w-8 h-8 rounded-lg bg-slate-50 text-slate-400 hover:bg-indigo-600 hover:text-white transition-all duration-200 flex items-center justify-center">
                                        <i class="fas fa-eye text-xs"></i>
                                    </a>
                                    <a href="{{ route('admin.users.edit', $user) }}" class="w-8 h-8 rounded-lg bg-slate-50 text-slate-400 hover:bg-amber-500 hover:text-white transition-all duration-200 flex items-center justify-center">
                                        <i class="fas fa-edit text-xs"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-8 h-8 rounded-lg bg-slate-50 text-slate-400 hover:bg-rose-500 hover:text-white transition-all duration-200">
                                            <i class="fas fa-trash-alt text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 px-8 text-center text-sm font-medium text-slate-400">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-8 py-4 bg-slate-50/50 border-t border-slate-50 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center space-x-2">
                @php
                    $current = $users->currentPage();
                    $last = $users->lastPage();
                    $pages = collect([$current - 1, $current, $current + 1])->filter(fn($p) => $p >= 1 && $p <= $last)->unique()->values();
                @endphp
                <a href="{{ $users->previousPageUrl() ?? '#' }}" class="w-8 h-8 flex items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-400 hover:text-indigo-600 transition-colors {{ $users->onFirstPage() ? 'pointer-events-none opacity-50' : '' }}">
                    <i class="fas fa-chevron-left text-xs"></i>
                </a>
                @foreach($pages as $page)
                    <a href="{{ $users->url($page) }}" class="w-8 h-8 flex items-center justify-center rounded-lg font-bold text-xs {{ $page === $current ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'bg-white border border-slate-200 text-slate-600 hover:border-indigo-600 hover:text-indigo-600 transition-all' }}">
                        {{ $page }}
                    </a>
                @endforeach
                <a href="{{ $users->nextPageUrl() ?? '#' }}" class="w-8 h-8 flex items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-400 hover:text-indigo-600 transition-colors {{ $current >= $last ? 'pointer-events-none opacity-50' : '' }}">
                    <i class="fas fa-chevron-right text-xs"></i>
                </a>
            </div>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Page {{ $current }} of {{ $last }}</p>
        </div>
    </div>
@endsection
