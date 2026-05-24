@extends('layouts.panel')

@section('title', 'Secure File Lock and Unlock')
@section('search-action', 'users.html')
@section('search-placeholder', 'Search users by name or email...')

@section('content')
    <div class="flex items-center justify-between mb-8">
        <div>
            <h3 class="text-3xl font-bold text-slate-800 tracking-tight">User Details</h3>
            <p class="text-slate-500 mt-1">Inspect identity, permissions, and access history.</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.users.edit', $userModel) }}" class="bg-amber-500 text-white px-4 py-2 rounded-xl font-bold text-sm hover:shadow-xl hover:shadow-amber-500/20 transition-all">Edit</a>
            <a href="users.html" class="bg-white border border-slate-200 text-slate-700 px-4 py-2 rounded-xl font-bold text-sm hover:bg-slate-50 transition-all">Back</a>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden p-8">
        <div class="flex items-center space-x-5 mb-8">
            <img class="w-16 h-16 rounded-2xl border-2 border-white shadow-sm" src="https://ui-avatars.com/api/?name={{ urlencode($userModel->name) }}&background=6366f1&color=fff" alt="">
            <div>
                <p class="text-2xl font-bold text-slate-800">{{ $userModel->name }}</p>
                <p class="text-sm text-slate-500 font-medium">{{ $userModel->email }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-slate-50 rounded-2xl p-6">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Permission Level</p>
                <p class="text-sm font-bold text-slate-800">{{ $userModel->role?->display_name ?? 'User' }}</p>
            </div>
            <div class="bg-slate-50 rounded-2xl p-6">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Status</p>
                <p class="text-sm font-bold text-slate-800">{{ $userModel->status === 'restricted' ? 'Restricted' : 'Active' }}</p>
            </div>
            <div class="bg-slate-50 rounded-2xl p-6">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Last Login</p>
                <p class="text-sm font-bold text-slate-800">{{ $userModel->last_login_at ? $userModel->last_login_at->toDayDateTimeString() : 'Never' }}</p>
            </div>
            <div class="bg-slate-50 rounded-2xl p-6">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Created</p>
                <p class="text-sm font-bold text-slate-800">{{ $userModel->created_at->toDayDateTimeString() }}</p>
            </div>
        </div>
    </div>
@endsection
