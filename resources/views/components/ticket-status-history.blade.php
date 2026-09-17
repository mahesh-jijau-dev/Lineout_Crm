<!-- Ticket Status History Component -->
<div class="bg-white rounded-2xl shadow-xl border border-slate-200 p-6">
    <h3 class="text-lg font-semibold text-slate-900 mb-6">Status History</h3>
    
    @if($ticket->statusLogs && count($ticket->statusLogs) > 0)
        <div class="space-y-4">
            @foreach($ticket->statusLogs()->orderBy('created_at', 'desc')->get() as $log)
                <div class="flex gap-4 pb-4 border-b border-slate-200 last:border-b-0">
                    <!-- Timeline icon -->
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-semibold
                            @if($log->new_status === 'completed') bg-success-100 text-success-800
                            @elseif($log->new_status === 'cancelled') bg-danger-100 text-danger-800
                            @elseif($log->new_status === 'ready_for_closure') bg-warning-100 text-warning-800
                            @elseif($log->new_status === 'verification') bg-info-100 text-info-800
                            @elseif($log->new_status === 'survey_running') bg-primary-100 text-primary-800
                            @elseif($log->new_status === 'in_progress') bg-secondary-100 text-secondary-800
                            @else bg-slate-100 text-slate-800
                            @endif">
                            →
                        </div>
                        @if(!$loop->last)
                            <div class="w-0.5 h-12 bg-slate-200 my-2"></div>
                        @endif
                    </div>

                    <!-- Status change content -->
                    <div class="flex-1 pt-1">
                        <div class="flex justify-between items-start gap-2">
                            <div>
                                <p class="font-semibold text-slate-900">
                                    @if($log->old_status)
                                        {{ ucfirst(str_replace('_', ' ', $log->old_status)) }}
                                    @else
                                        Initial
                                    @endif
                                    <span class="text-slate-400">→</span>
                                    <span class="
                                        @if($log->new_status === 'completed') text-success-700
                                        @elseif($log->new_status === 'cancelled') text-danger-700
                                        @elseif($log->new_status === 'ready_for_closure') text-warning-700
                                        @elseif($log->new_status === 'verification') text-info-700
                                        @elseif($log->new_status === 'survey_running') text-primary-700
                                        @elseif($log->new_status === 'in_progress') text-secondary-700
                                        @else text-slate-700
                                        @endif">
                                        {{ ucfirst(str_replace('_', ' ', $log->new_status)) }}
                                    </span>
                                </p>
                                @if($log->remarks)
                                    <p class="text-sm text-slate-600 mt-1">📝 {{ $log->remarks }}</p>
                                @endif
                            </div>
                            <span class="text-xs text-slate-500 whitespace-nowrap">
                                {{ $log->created_at->diffForHumans() }}
                            </span>
                        </div>
                        
                        @if($log->updatedBy)
                            <p class="text-xs text-slate-500 mt-2">
                                by <span class="font-medium">{{ $log->updatedBy->name }}</span>
                            </p>
                        @else
                            <p class="text-xs text-slate-500 mt-2">
                                by <span class="font-medium">System</span>
                            </p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-8">
            <p class="text-slate-500 text-sm">No status changes recorded yet</p>
        </div>
    @endif
</div>
