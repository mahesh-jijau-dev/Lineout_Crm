@extends('layouts.app')

@section('title', 'Leave Request Details')
@section('page-title', 'Leave Request Details')

@section('content')
    <div class="min-h-screen bg-linear-to-br from-slate-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">
        {{-- Header --}}
        <div class="max-w-5xl mx-auto mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-sm text-slate-500 mb-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                        <a href="{{ route('leaves.index') }}" class="hover:text-indigo-600 transition-colors">Leave Requests</a>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                        <span class="text-slate-700 font-medium">Details</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Leave Request Details</h1>
                    <p class="text-slate-500 mt-1 text-sm">View leave request information</p>
                </div>
                <div class="flex gap-2">
                    @can('update', $leave)
                        <a href="{{ route('leaves.edit', $leave) }}"
                            class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 active:bg-emerald-800 transition-all text-sm font-semibold shadow-md">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                </path>
                            </svg>
                            Edit
                        </a>
                    @endcan
                    <a href="{{ route('leaves.index') }}"
                        class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all text-sm font-medium shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Back
                    </a>
                </div>
            </div>
        </div>

        <div class="max-w-5xl mx-auto space-y-6 pb-8">
            {{-- Leave Details Card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-linear-to-r from-indigo-600 to-blue-600">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-white">Leave Request Information</h2>
                            <p class="text-indigo-200 text-xs mt-0.5">Details about the leave request</p>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="space-y-1">
                            <p class="text-sm font-medium text-slate-500">Employee</p>
                            <p class="text-slate-900 font-semibold">{{ $leave->user?->name ?? '-' }}</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-sm font-medium text-slate-500">Branch</p>
                            <p class="text-slate-900 font-semibold">{{ $leave->branch?->name ?? '-' }}</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-sm font-medium text-slate-500">Leave Type</p>
                            <p class="text-slate-900 font-semibold">{{ ucfirst($leave->type) }}</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-sm font-medium text-slate-500">Status</p>
                            <p class="text-slate-900">
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold leading-none {{ $leave->status == 'approved' ? 'bg-emerald-100 text-emerald-700' : ($leave->status == 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                                    {{ ucfirst($leave->status) }}
                                </span>
                            </p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-sm font-medium text-slate-500">Start Date</p>
                            <p class="text-slate-900 font-semibold">{{ optional($leave->start_date)->format('d M Y') ?? '-' }}</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-sm font-medium text-slate-500">End Date</p>
                            <p class="text-slate-900 font-semibold">{{ optional($leave->end_date)->format('d M Y') ?? '-' }}</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-sm font-medium text-slate-500">Approved By</p>
                            <p class="text-slate-900">{{ $leave->approvedBy?->name ?? '-' }}</p>
                        </div>
                        <div class="sm:col-span-2 space-y-1">
                            <p class="text-sm font-medium text-slate-500">Reason</p>
                            <p class="text-slate-900">{{ $leave->reason ?? '-' }}</p>
                        </div>
                        <div class="sm:col-span-2 space-y-1">
                            <p class="text-sm font-medium text-slate-500">Admin Notes</p>
                            <p class="text-slate-900">{{ $leave->admin_notes ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            @php
                $currentUser = Auth::user();
                $canReview = $currentUser->isSuperAdmin() || ($currentUser->isBranchAdmin() && $currentUser->branch_id === $leave->branch_id);
            @endphp

            @if($leave->status === 'pending' && $canReview)
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-slate-50">
                    <h2 class="text-base font-semibold text-slate-900">Leave Request Review</h2>
                    <p class="text-slate-500 text-sm mt-1">Approve or reject this leave request.</p>
                </div>
                <div class="p-6 space-y-5">
                    <form action="{{ route('leaves.approve', $leave) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Approval Notes (optional)</label>
                            <textarea name="admin_notes" rows="3" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent" placeholder="Add any comments..."></textarea>
                        </div>
                        <button type="submit" class="inline-flex items-center justify-center gap-2 h-11 px-5 bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 transition-all text-sm font-semibold shadow-sm">
                            Approve Request
                        </button>
                    </form>
                    <form action="{{ route('leaves.reject', $leave) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Rejection Reason <span class="text-red-600">*</span></label>
                            <textarea name="admin_notes" rows="3" required class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-transparent" placeholder="Provide reason for rejection"></textarea>
                        </div>
                        <button type="submit" class="inline-flex items-center justify-center gap-2 h-11 px-5 bg-rose-600 text-white rounded-xl hover:bg-rose-700 transition-all text-sm font-semibold shadow-sm">
                            Reject Request
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
@endsection
