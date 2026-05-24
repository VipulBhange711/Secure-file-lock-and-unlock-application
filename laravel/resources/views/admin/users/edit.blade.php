@extends('layouts.panel')

@section('title', 'Secure File Lock and Unlock')
@section('search-action', 'users.html')
@section('search-placeholder', 'Search users by name or email...')

@section('content')
    <div class="flex items-center justify-between mb-8">
        <div>
            <h3 class="text-3xl font-bold text-slate-800 tracking-tight">Edit User</h3>
            <p class="text-slate-500 mt-1">Update identity, status, and permissions.</p>
        </div>
        <a href="users.html" class="bg-white border border-slate-200 text-slate-700 px-4 py-2 rounded-xl font-bold text-sm hover:bg-slate-50 transition-all">Back</a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <form method="POST" action="{{ route('admin.users.update', $userModel) }}" class="p-8 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Name</label>
                    <input type="text" name="name" value="{{ old('name', $userModel->name) }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-amber-500 outline-none transition-all font-medium text-slate-700" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email', $userModel->email) }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-amber-500 outline-none transition-all font-medium text-slate-700" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">New Password (Optional)</label>
                    <input type="password" name="password" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-amber-500 outline-none transition-all font-medium text-slate-700" autocomplete="new-password">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Permission Level</label>
                    <select name="role_id" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-amber-500 outline-none transition-all font-medium text-slate-700" required>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" @selected((string) old('role_id', $userModel->role_id) === (string) $role->id)>{{ $role->display_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Status</label>
                    <select name="status" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl focus:ring-2 focus:ring-amber-500 outline-none transition-all font-medium text-slate-700" required>
                        <option value="active" @selected(old('status', $userModel->status) === 'active')>Active</option>
                        <option value="restricted" @selected(old('status', $userModel->status) === 'restricted')>Restricted</option>
                    </select>
                </div>
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit" class="px-8 py-3 bg-amber-500 text-white rounded-xl font-bold text-sm hover:shadow-xl hover:shadow-amber-500/20 transition-all active:scale-95">Save Changes</button>
            </div>
        </form>
    </div>
@endsection
