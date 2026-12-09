@extends('layouts.app')

@section('title', 'Add User')

@section('content')
@php
    $roles = \App\Enums\UserRole::cases();
@endphp

<div class="px-4 sm:px-6 lg:px-8 py-8 max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('users.index') }}" class="hover:text-slate-900 transition">Users</a>
                <span>/</span>
                <span>Add</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Create User Account</h1>
            <p class="text-sm text-slate-500 mt-0.5">Provision an administrator, logistics operator, or customer portal account.</p>
        </div>
        <a href="{{ route('users.index') }}" class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition">
            Cancel
        </a>
    </div>

    <form method="POST" action="{{ route('users.store') }}" class="space-y-6">
        @csrf

        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-5">
            <div>
                <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">Full Name <span class="text-rose-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                    placeholder="e.g. Global Trade Imports"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                @error('name')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Email Address <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                        placeholder="user@company.com"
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
                        <option value="{{ $role->value }}" {{ old('role', 'customer') === $role->value ? 'selected' : '' }}>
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
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Password <span class="text-rose-500">*</span></label>
                    <input type="password" name="password" id="password" required minlength="8"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                    @error('password')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">Confirm Password <span class="text-rose-500">*</span></label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required minlength="8"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('users.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                Cancel
            </a>
            <button type="submit" class="rounded-lg bg-[#0F172A] px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-800 transition">
                Create User
            </button>
        </div>
    </form>
</div>
@endsection
