@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
@php
    $markAllUrl = route('notifications.readAll');
@endphp

<div class="px-4 sm:px-6 lg:px-8 py-8 max-w-4xl mx-auto space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Notifications</h1>
            <p class="text-sm text-slate-500 mt-1">Operational alerts, delay notifications, and exception status updates.</p>
        </div>

        @if(auth()->user()->unreadNotifications->count() > 0)
        <div>
            <form method="POST" action="{{ $markAllUrl }}">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                    <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                    Mark All as Read
                </button>
            </form>
        </div>
        @endif
    </div>

    {{-- Notifications List Card --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="divide-y divide-slate-100">
            @forelse($notifications as $notification)
                @php
                    $isUnread = is_null($notification->read_at);
                    $rawData = $notification->data ?? [];
                    if (is_string($rawData)) {
                        $decoded = json_decode($rawData, true);
                        $data = is_array($decoded) ? $decoded : ['message' => $rawData];
                    } else {
                        $data = is_array($rawData) ? $rawData : [];
                    }
                    $title = $data['title'] ?? $data['subject'] ?? 'System Notification';
                    $message = $data['message'] ?? $data['body'] ?? 'No description provided.';
                    $shipmentId = $data['shipment_id'] ?? null;
                    $shipmentNumber = $data['shipment_number'] ?? null;
                    $severity = $data['severity'] ?? null;

                    $singleReadUrl = route('notifications.read', $notification->id);
                @endphp

                <div class="p-5 flex items-start gap-4 transition {{ $isUnread ? 'bg-slate-50/70' : 'bg-white hover:bg-slate-50/40' }}">
                    {{-- Unread Dot / Icon --}}
                    <div class="flex-shrink-0 pt-0.5">
                        @if($isUnread)
                            <span class="inline-block h-2.5 w-2.5 rounded-full bg-rose-500 ring-4 ring-rose-100"></span>
                        @else
                            <span class="inline-block h-2.5 w-2.5 rounded-full bg-slate-300"></span>
                        @endif
                    </div>

                    {{-- Content --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-baseline justify-between gap-2">
                            <h2 class="text-sm font-semibold {{ $isUnread ? 'text-slate-900' : 'text-slate-700' }}">
                                {{ $title }}
                            </h2>
                            <span class="text-xs font-mono text-slate-400 whitespace-nowrap">
                                {{ $notification->created_at ? $notification->created_at->diffForHumans() : '' }}
                            </span>
                        </div>

                        <p class="text-sm text-slate-600 mt-1">
                            {{ $message }}
                        </p>

                        <div class="mt-2.5 flex items-center gap-3">
                            @if($shipmentNumber && $shipmentId)
                                <a href="{{ route('shipments.show', $shipmentId) }}" class="font-mono text-xs font-semibold text-[#0F172A] hover:underline">
                                    View Shipment {{ $shipmentNumber }} &rarr;
                                </a>
                            @endif

                            @if($isUnread)
                                <form method="POST" action="{{ $singleReadUrl }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-xs font-medium text-slate-500 hover:text-slate-800 hover:underline">
                                        Mark as read
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-16 text-center">
                    <div class="inline-flex items-center justify-center h-12 w-12 rounded-xl bg-slate-100 text-slate-400 mb-3">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                        </svg>
                    </div>
                    <p class="font-semibold text-slate-900">No notifications</p>
                    <p class="text-xs text-slate-500 mt-1">You're all caught up with cargo and exception alerts.</p>
                </div>
            @endforelse
        </div>

        @if(method_exists($notifications, 'hasPages') && $notifications->hasPages())
        <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/50">
            {{ $notifications->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
