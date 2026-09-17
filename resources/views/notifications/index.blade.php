@extends('layouts.app')

@section('title', 'Notifications')
@section('page-title', 'Notification Center')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="max-w-5xl mx-auto mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-sm text-slate-500 mb-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span class="text-slate-700 font-medium">Notification Center</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Notifications</h1>
                    <p class="text-slate-500 mt-1 text-sm sm:text-base">Stay updated with your latest alerts and messages.
                    </p>
                </div>
                @if ($unreadCount > 0)
                    <form method="POST" action="{{ route('notifications.mark-all') }}" class="self-start sm:self-auto">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 active:bg-indigo-800 transition-all text-sm font-semibold shadow-md hover:shadow-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Mark all as read
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="max-w-5xl mx-auto space-y-4">

            {{-- Unread Banner --}}
            @if ($unreadCount > 0)
                <div class="flex items-center gap-3 px-5 py-4 bg-indigo-50 border border-indigo-200 rounded-2xl">
                    <div class="w-8 h-8 bg-indigo-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zm0 16a2 2 0 01-2-2h4a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <p class="text-indigo-800 text-sm font-medium">
                        You have <span class="font-bold">{{ $unreadCount }}</span> unread
                        notification{{ $unreadCount != 1 ? 's' : '' }}
                    </p>
                </div>
            @endif

            {{-- Notification Cards --}}
            @forelse($notifications as $notification)
                <div
                    class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden
                {{ !$notification->read_at ? 'border-l-4 border-l-indigo-500' : '' }}">

                    {{-- Card Header stripe for unread --}}
                    @if (!$notification->read_at)
                        <div
                            class="px-6 py-3 border-b border-slate-100 bg-gradient-to-r from-indigo-600 to-blue-600 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 bg-white/20 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zm0 16a2 2 0 01-2-2h4a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <span class="text-xs font-semibold text-white tracking-wide uppercase">New</span>
                            </div>
                            <span class="text-indigo-200 text-xs">{{ $notification->created_at->diffForHumans() }}</span>
                        </div>
                    @endif

                    <div class="p-6 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 min-w-0">
                        <div class="flex-1 min-w-0">
                            <h3 class="text-base font-semibold text-slate-900 truncate">{{ $notification->title }}</h3>
                            <p class="text-slate-600 mt-1.5 text-sm leading-relaxed">{{ $notification->message }}</p>
                            @if ($notification->read_at)
                                <p class="text-xs text-slate-400 mt-3">{{ $notification->created_at->diffForHumans() }}</p>
                            @endif
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center gap-2 flex-shrink-0 min-w-0">
                            @if ($notification->action_url)
                                <a href="{{ $notification->action_url }}"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-xs font-semibold rounded-xl hover:bg-indigo-700 active:bg-indigo-800 transition-all shadow-sm hover:shadow-md">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    View
                                </a>
                            @endif

                            @if (!$notification->read_at)
                                <form method="POST" action="{{ route('notifications.mark', $notification) }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-slate-100 text-slate-600 text-xs font-semibold rounded-xl hover:bg-slate-200 transition-all">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                        Mark read
                                    </button>
                                </form>
                            @endif

                            <form method="POST" action="{{ route('notifications.destroy', $notification) }}"
                                onsubmit="return confirm('Delete this notification?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-red-50 text-red-600 text-xs font-semibold rounded-xl hover:bg-red-100 transition-all border border-red-100">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2" />
                                    </svg>
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            @empty
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-16 text-center">
                    <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    </div>
                    <p class="text-slate-500 font-medium">No notifications yet</p>
                    <p class="text-slate-400 text-sm mt-1">You're all caught up!</p>
                </div>
            @endforelse

            {{-- Pagination --}}
            <div class="pb-8">
                {{ $notifications->links() }}
            </div>

        </div>
    </div>
@endsection
