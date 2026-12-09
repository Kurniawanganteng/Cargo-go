@extends('layouts.app')

@section('title', 'Edit Carrier')

@section('content')
@php
    $types = \App\Enums\CarrierType::cases();
    $selectedType = old('type', $carrier->type?->value ?? (string) $carrier->type);
@endphp

<div class="px-4 sm:px-6 lg:px-8 py-8 max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('carriers.index') }}" class="hover:text-slate-900 transition">Carriers</a>
                <span>/</span>
                <span>Edit {{ $carrier->code }}</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit Freight Carrier</h1>
            <p class="text-sm text-slate-500 mt-0.5">Update carrier details, transport mode, contact info, or active status.</p>
        </div>
        <a href="{{ route('carriers.index') }}" class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition">
            Cancel
        </a>
    </div>

    <form method="POST" action="{{ route('carriers.update', $carrier) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">Carrier Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $carrier->name) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                    @error('name')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="code" class="block text-xs font-semibold text-slate-700 mb-1">Carrier Code / SCAC <span class="text-rose-500">*</span></label>
                    <input type="text" name="code" id="code" value="{{ old('code', $carrier->code) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 font-mono uppercase focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                    @error('code')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Transport Mode <span class="text-rose-500">*</span></label>
                <div class="grid grid-cols-3 gap-3">
                    @foreach($types as $type)
                    <label class="cursor-pointer border rounded-lg p-3.5 flex flex-col items-center justify-center text-center transition hover:border-slate-400 has-[:checked]:border-slate-900 has-[:checked]:bg-slate-50">
                        <input type="radio" name="type" value="{{ $type->value }}" {{ $selectedType === $type->value ? 'checked' : '' }} class="sr-only">
                        <x-carrier-icon :type="$type" class="h-6 w-6 text-slate-700 mb-1.5" />
                        <span class="text-xs font-semibold text-slate-900">{{ $type->label() }}</span>
                        <span class="text-[11px] font-mono text-slate-400 mt-0.5">{{ $type->value }}</span>
                    </label>
                    @endforeach
                </div>
                @error('type')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
                <div>
                    <label for="contact_email" class="block text-xs font-semibold text-slate-700 mb-1">Operations Contact Email</label>
                    <input type="email" name="contact_email" id="contact_email" value="{{ old('contact_email', $carrier->contact_email) }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                    @error('contact_email')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="contact_phone" class="block text-xs font-semibold text-slate-700 mb-1">Dispatch Phone</label>
                    <input type="text" name="contact_phone" id="contact_phone" value="{{ old('contact_phone', $carrier->contact_phone) }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 font-mono focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                    @error('contact_phone')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="pt-2 border-t border-slate-100">
                <label for="description" class="block text-xs font-semibold text-slate-700 mb-1">Fleet & Coverage Notes</label>
                <textarea name="description" id="description" rows="3"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">{{ old('description', $carrier->description) }}</textarea>
                @error('description')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2 border-t border-slate-100">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $carrier->is_active) ? 'checked' : '' }}
                        class="rounded border-slate-300 text-[#0F172A] focus:ring-[#0F172A]">
                    <span class="text-xs font-semibold text-slate-700">Carrier is active for new bookings</span>
                </label>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('carriers.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                Cancel
            </a>
            <button type="submit" class="rounded-lg bg-[#0F172A] px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-800 transition">
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection
