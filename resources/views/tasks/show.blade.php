@extends('layouts.app')

@section('title', $task->title)
@section('page-title', 'Task: ' . $task->title)

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto space-y-6">
            {{-- Page Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-sm text-slate-500 mb-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012 2h2a2 2 0 012-2M9 5a2 2 0 012-2h2a2 2 0 012-2m-6 9l2 2 4-4">
                            </path>
                        </svg>
                        <a href="{{ route('tasks.index') }}" class="hover:text-indigo-600 transition-colors">Tasks</a>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                        <span class="text-slate-700 font-medium truncate max-w-[160px] sm:max-w-none">{{ $task->title }}</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">{{ $task->title }}</h1>

                        @php
                            $statusColors = [
                                'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'in_progress' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            ];
                            $statusColor = $statusColors[$task->status] ?? 'bg-slate-50 text-slate-600 border-slate-200';

                            $priorityColors = [
                                'high' => 'bg-red-50 text-red-700 border-red-200',
                                'medium' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'low' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            ];
                            $priorityColor = $priorityColors[$task->priority] ?? 'bg-slate-50 text-slate-600 border-slate-200';
                        @endphp

                        <span
                            class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold rounded-full border {{ $statusColor }}">
                            <span
                                class="w-1.5 h-1.5 rounded-full {{ $task->status == 'completed' ? 'bg-emerald-500 animate-pulse' : ($task->status == 'in_progress' ? 'bg-blue-500' : 'bg-amber-500') }}"></span>
                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </span>

                        <span
                            class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold rounded-full border {{ $priorityColor }}">
                            {{ ucfirst($task->priority) }} Priority
                        </span>
                    </div>
                    <p class="text-slate-500 mt-1 text-sm">
                        Created {{ $task->created_at->format('d M Y') }}
                    </p>
                </div>
                <div class="flex items-center gap-2 self-start sm:self-auto">
                    @can('update', $task)
                        <a href="{{ route('tasks.edit', $task) }}"
                            class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-all text-sm font-semibold shadow-md hover:shadow-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                </path>
                            </svg>
                            Edit Task
                        </a>
                    @endcan
                    <a href="{{ route('tasks.index') }}"
                        class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 transition-all text-sm font-medium shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Back
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Left: Main Content --}}
                <div class="lg:col-span-2 space-y-6">
                    {{-- Task Details Card --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-indigo-600 to-blue-600">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-base font-semibold text-white">Task Details</h2>
                                    <p class="text-indigo-200 text-xs mt-0.5">Full information about the task</p>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                @if ($task->description)
                                    <div>
                                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Description</p>
                                        <p class="text-slate-800 leading-relaxed">{{ $task->description }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Timeline Card --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-violet-600 to-purple-600">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-base font-semibold text-white">Timeline</h2>
                                    <p class="text-violet-200 text-xs mt-0.5">Start and due dates</p>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div class="space-y-1">
                                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Start Date</p>
                                    <p class="text-lg font-medium text-slate-900">{{ $task->start_date->format('d M Y') }}</p>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Due Date</p>
                                    <p class="text-lg font-medium text-slate-900">{{ $task->due_date->format('d M Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Sidebar --}}
                <div class="space-y-6">
                    {{-- Assignment Info --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-emerald-600 to-teal-600">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-base font-semibold text-white">Assigned To</h2>
                                    <p class="text-emerald-200 text-xs mt-0.5">Task assignee information</p>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-12 h-12 bg-violet-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <span
                                        class="text-violet-700 text-lg font-bold">{{ strtoupper(substr($task->assignedEmployee->name, 0, 1)) }}</span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-lg font-semibold text-slate-900 truncate">{{ $task->assignedEmployee->name }}</p>
                                    @if ($task->assignedEmployee->designation)
                                        <p class="text-sm text-slate-500">{{ $task->assignedEmployee->designation }}</p>
                                    @endif
                                    @if ($task->assignedEmployee->mobile)
                                        <p class="text-sm text-slate-500">{{ $task->assignedEmployee->mobile }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Meta Info --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-slate-600 to-slate-700">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-base font-semibold text-white">Meta Info</h2>
                                    <p class="text-slate-300 text-xs mt-0.5">Task metadata</p>
                                </div>
                            </div>
                        </div>
                        <div class="p-6 space-y-3">
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Created At</p>
                                <p class="text-sm text-slate-800">{{ $task->created_at->format('d M Y, H:i') }}</p>
                            </div>
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Last Updated</p>
                                <p class="text-sm text-slate-800">{{ $task->updated_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

