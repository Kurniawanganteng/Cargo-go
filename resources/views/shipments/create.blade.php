@extends('layouts.app')

@section('title', 'New Shipment')

@section('content')
<div class="px-4 sm:px-6 lg:px-8 py-8 max-w-5xl mx-auto space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('shipments.index') }}" class="hover:text-slate-900 transition">Shipments</a>
                <span>/</span>
                <span>Create</span>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Create New Shipment</h1>
            <p class="text-sm text-slate-500 mt-0.5">Initialize cargo tracking, assign route nodes, and record manifest specifications.</p>
        </div>
        <a href="{{ route('shipments.index') }}" class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition">
            Cancel
        </a>
    </div>

    {{-- Form Card --}}
    <form method="POST" action="{{ route('shipments.store') }}" class="space-y-6">
        @csrf

        {{-- Section 1: Customer & Logistics Operator --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
            <h2 class="text-base font-semibold text-slate-900 border-b border-slate-100 pb-3">Party & Carrier Assignment</h2>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Customer --}}
                <div>
                    <label for="customer_id" class="block text-xs font-semibold text-slate-700 mb-1">Customer <span class="text-rose-500">*</span></label>
                    <select name="customer_id" id="customer_id" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition bg-white">
                        <option value="">Select Customer</option>
                        @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                            {{ $customer->name }} ({{ $customer->email }})
                        </option>
                        @endforeach
                    </select>
                    @error('customer_id')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Carrier --}}
                <div>
                    <label for="carrier_id" class="block text-xs font-semibold text-slate-700 mb-1">Carrier <span class="text-rose-500">*</span></label>
                    <select name="carrier_id" id="carrier_id" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition bg-white">
                        <option value="">Select Carrier</option>
                        @foreach($carriers as $carrier)
                        <option value="{{ $carrier->id }}" {{ old('carrier_id') == $carrier->id ? 'selected' : '' }}>
                            [{{ $carrier->type?->value ?? 'CARRIER' }}] {{ $carrier->name }} ({{ $carrier->code }})
                        </option>
                        @endforeach
                    </select>
                    @error('carrier_id')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Section 2: Origin & Destination Routing --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
            <h2 class="text-base font-semibold text-slate-900 border-b border-slate-100 pb-3">Route Nodes</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Origin --}}
                <div>
                    <label for="origin_id" class="block text-xs font-semibold text-slate-700 mb-1">Origin Location <span class="text-rose-500">*</span></label>
                    <select name="origin_id" id="origin_id" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition bg-white">
                        <option value="">Select Origin Node</option>
                        @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ old('origin_id') == $loc->id ? 'selected' : '' }}>
                            {{ $loc->name }} ({{ $loc->code }}), {{ $loc->city }}, {{ $loc->country }}
                        </option>
                        @endforeach
                    </select>
                    @error('origin_id')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Destination --}}
                <div>
                    <label for="destination_id" class="block text-xs font-semibold text-slate-700 mb-1">Destination Location <span class="text-rose-500">*</span></label>
                    <select name="destination_id" id="destination_id" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition bg-white">
                        <option value="">Select Destination Node</option>
                        @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ old('destination_id') == $loc->id ? 'selected' : '' }}>
                            {{ $loc->name }} ({{ $loc->code }}), {{ $loc->city }}, {{ $loc->country }}
                        </option>
                        @endforeach
                    </select>
                    @error('destination_id')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Section 3: Cargo Details & Specs --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
            <h2 class="text-base font-semibold text-slate-900 border-b border-slate-100 pb-3">Cargo Specifications</h2>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                {{-- Cargo Type --}}
                <div>
                    <label for="cargo_type" class="block text-xs font-semibold text-slate-700 mb-1">Cargo Type</label>
                    <select name="cargo_type" id="cargo_type"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition bg-white">
                        <option value="General Cargo" {{ old('cargo_type') === 'General Cargo' ? 'selected' : '' }}>General Cargo</option>
                        <option value="Electronics" {{ old('cargo_type') === 'Electronics' ? 'selected' : '' }}>Electronics</option>
                        <option value="Perishables" {{ old('cargo_type') === 'Perishables' ? 'selected' : '' }}>Perishables</option>
                        <option value="Heavy Machinery" {{ old('cargo_type') === 'Heavy Machinery' ? 'selected' : '' }}>Heavy Machinery</option>
                        <option value="Textiles & Apparel" {{ old('cargo_type') === 'Textiles & Apparel' ? 'selected' : '' }}>Textiles & Apparel</option>
                        <option value="Hazardous / DG" {{ old('cargo_type') === 'Hazardous / DG' ? 'selected' : '' }}>Hazardous / DG</option>
                        <option value="Pharmaceuticals" {{ old('cargo_type') === 'Pharmaceuticals' ? 'selected' : '' }}>Pharmaceuticals</option>
                    </select>
                    @error('cargo_type')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Total Weight --}}
                <div>
                    <label for="weight_kg" class="block text-xs font-semibold text-slate-700 mb-1">Total Weight (kg)</label>
                    <input type="number" step="0.01" min="0" name="weight_kg" id="weight_kg" value="{{ old('weight_kg') }}"
                        placeholder="e.g. 12500.50"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 font-mono focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                    @error('weight_kg')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Total Volume --}}
                <div>
                    <label for="volume_cbm" class="block text-xs font-semibold text-slate-700 mb-1">Total Volume (m³)</label>
                    <input type="number" step="0.001" min="0" name="volume_cbm" id="volume_cbm" value="{{ old('volume_cbm') }}"
                        placeholder="e.g. 34.250"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 font-mono focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                    @error('volume_cbm')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Section 4: Schedule Milestones --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
            <h2 class="text-base font-semibold text-slate-900 border-b border-slate-100 pb-3">Schedule & ETA</h2>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                {{-- Expected Departure --}}
                <div>
                    <label for="expected_departure" class="block text-xs font-semibold text-slate-700 mb-1">Expected Departure</label>
                    <input type="datetime-local" name="expected_departure" id="expected_departure" value="{{ old('expected_departure') }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 font-mono focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                    @error('expected_departure')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Expected Arrival --}}
                <div>
                    <label for="expected_arrival" class="block text-xs font-semibold text-slate-700 mb-1">Expected Arrival</label>
                    <input type="datetime-local" name="expected_arrival" id="expected_arrival" value="{{ old('expected_arrival') }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 font-mono focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                    @error('expected_arrival')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Estimated Arrival (Initial) --}}
                <div>
                    <label for="estimated_arrival" class="block text-xs font-semibold text-slate-700 mb-1">Estimated Arrival (ETA)</label>
                    <input type="datetime-local" name="estimated_arrival" id="estimated_arrival" value="{{ old('estimated_arrival') }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 font-mono focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">
                    @error('estimated_arrival')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Notes --}}
            <div class="pt-2">
                <label for="notes" class="block text-xs font-semibold text-slate-700 mb-1">Handling & Dispatch Notes</label>
                <textarea name="notes" id="notes" rows="3"
                    placeholder="Temperature control instructions, container seal numbers, or port clearance remarks..."
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0F172A] focus:ring-1 focus:ring-[#0F172A] outline-none transition">{{ old('notes') }}</textarea>
                @error('notes')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Section 5: Itemized Cargo Manifest (Dynamic JS) --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Itemized Manifest Items</h2>
                    <p class="text-xs text-slate-500">Breakdown of goods, parcels, or pallet quantities</p>
                </div>
                <button type="button" id="addItemBtn" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Add Item
                </button>
            </div>

            <div id="itemsContainer" class="space-y-3">
                {{-- Initial row --}}
                <div class="item-row grid grid-cols-1 sm:grid-cols-12 gap-3 items-end p-3 rounded-lg border border-slate-200 bg-slate-50/50">
                    <div class="sm:col-span-5">
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Item Description</label>
                        <input type="text" name="items[0][description]" placeholder="e.g. Standard Pallet of Microchips"
                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-900 focus:border-[#0F172A] outline-none bg-white">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Qty</label>
                        <input type="number" min="1" name="items[0][quantity]" value="1"
                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-900 font-mono focus:border-[#0F172A] outline-none bg-white">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Unit</label>
                        <input type="text" name="items[0][unit]" placeholder="cartons / pallets" value="pallets"
                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-900 focus:border-[#0F172A] outline-none bg-white">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Weight (kg)</label>
                        <input type="number" step="0.01" min="0" name="items[0][weight_kg]" placeholder="500"
                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-900 font-mono focus:border-[#0F172A] outline-none bg-white">
                    </div>
                    <div class="sm:col-span-1 text-center">
                        <button type="button" class="remove-item-btn p-2 text-slate-400 hover:text-rose-600 transition" title="Remove Item">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('shipments.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                Cancel
            </a>
            <button type="submit" class="rounded-lg bg-[#0F172A] px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-800 transition">
                Create Shipment
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let itemIndex = 1;
    const container = document.getElementById('itemsContainer');
    const addBtn = document.getElementById('addItemBtn');

    if (addBtn && container) {
        addBtn.addEventListener('click', function() {
            const row = document.createElement('div');
            row.className = 'item-row grid grid-cols-1 sm:grid-cols-12 gap-3 items-end p-3 rounded-lg border border-slate-200 bg-slate-50/50';
            row.innerHTML = `
                <div class="sm:col-span-5">
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Item Description</label>
                    <input type="text" name="items[${itemIndex}][description]" placeholder="e.g. Standard Pallet of Goods"
                        class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-900 focus:border-[#0F172A] outline-none bg-white" required>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Qty</label>
                    <input type="number" min="1" name="items[${itemIndex}][quantity]" value="1"
                        class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-900 font-mono focus:border-[#0F172A] outline-none bg-white" required>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Unit</label>
                    <input type="text" name="items[${itemIndex}][unit]" placeholder="cartons / pallets" value="cartons"
                        class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-900 focus:border-[#0F172A] outline-none bg-white">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Weight (kg)</label>
                    <input type="number" step="0.01" min="0" name="items[${itemIndex}][weight_kg]" placeholder="100"
                        class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-900 font-mono focus:border-[#0F172A] outline-none bg-white">
                </div>
                <div class="sm:col-span-1 text-center">
                    <button type="button" class="remove-item-btn p-2 text-slate-400 hover:text-rose-600 transition" title="Remove Item">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            `;
            container.appendChild(row);
            itemIndex++;
        });

        container.addEventListener('click', function(e) {
            const removeBtn = e.target.closest('.remove-item-btn');
            if (removeBtn) {
                const rows = container.querySelectorAll('.item-row');
                if (rows.length > 1) {
                    removeBtn.closest('.item-row').remove();
                } else {
                    alert('At least one item must remain in the manifest.');
                }
            }
        });
    }
});
</script>
@endpush
