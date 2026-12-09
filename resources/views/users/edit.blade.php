@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
@php
    $roles = \App\Enums\UserRole::cases();
    $currentRole = old('role', $user->role->value ?? (string) $user->role);
@endphp

<div class="px-4 sm:px-6 lg:px-8 py-8 max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('users.index') }}" class="hover:text-slate-900 transition">Users</a>
                <span>/</span>
                <span>Edit #{{ $user->id }}</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit User Account</h1>
            <p class="text-sm text-slate-500 mt-0.5">Update user details, role access, or reset password.</p>
        </div>
        <a href="{{ route('users.index') }}" class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition">
            Cancel
        </a>
    </div>

    <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-5">
            <div>
                <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">Full Name <span class="text-rose-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                @error('name')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Email Address <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                    @error('email')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="role" class="block text-xs font-semibold text-slate-700 mb-1">Access Role <span class="text-rose-500">*</span></label>
                    <select name="role" id="role" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 bg-white focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                        @foreach($roles as $role)
                        <option value="{{ $role->value }}" {{ $currentRole === $role->value ? 'selected' : '' }}>
                            {{ ucfirst($role->value) }}
                        </option>
                        @endforeach
                    </select>
                    @error('role')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">New Password <span class="text-slate-400 font-normal">(optional)</span></label>
                    <input type="password" name="password" id="password" minlength="8" placeholder="Leave blank to keep current"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                    @error('password')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">Confirm New Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" minlength="8"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('users.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                Cancel
            </a>
            <button type="submit" class="rounded-lg bg-[#0F172A] px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-800 transition">
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection
