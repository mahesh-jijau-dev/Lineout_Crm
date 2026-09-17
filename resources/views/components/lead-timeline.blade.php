<!-- Lead Timeline Component -->
<div class="bg-white rounded-2xl shadow-xl border border-slate-200 p-6">
    <h3 class="text-lg font-semibold text-slate-900 mb-6">Lead Timeline</h3>
    
    @if($lead->timelines && count($lead->timelines) > 0)
        <div class="space-y-4">
            @foreach($lead->timelines()->orderBy('created_at', 'desc')->get() as $timeline)
                <div class="flex gap-4 pb-4 border-b border-slate-200 last:border-b-0">
                    <!-- Timeline icon -->
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-semibold
                            @if($timeline->action === 'created') bg-primary-100 text-primary-800
                            @elseif($timeline->action === 'updated') bg-info-100 text-info-800
                            @elseif($timeline->action === 'followup_added') bg-warning-100 text-warning-800
                            @elseif($timeline->action === 'followup_completed') bg-success-100 text-success-800
                            @elseif($timeline->action === 'finalized') bg-success-100 text-success-800
                            @elseif($timeline->action === 'confirmation_added') bg-secondary-100 text-secondary-800
                            @elseif($timeline->action === 'ticket_created') bg-purple-100 text-purple-800
                            @elseif($timeline->action === 'ticket_updated') bg-indigo-100 text-indigo-800
                            @elseif($timeline->action === 'ticket_status_changed') bg-blue-100 text-blue-800
                            @else bg-slate-100 text-slate-800
                            @endif">
                            @if($timeline->action === 'created')
                                ✓
                            @elseif($timeline->action === 'updated')
                                ✎
                            @elseif($timeline->action === 'followup_added')
                                📞
                            @elseif($timeline->action === 'followup_completed')
                                ✓
                            @elseif($timeline->action === 'finalized')
                                ★
                            @elseif($timeline->action === 'confirmation_added')
                                ✓
                            @elseif($timeline->action === 'ticket_created')
                                🎫
                            @elseif($timeline->action === 'ticket_updated')
                                ✎
                            @elseif($timeline->action === 'ticket_status_changed')
                                →
                            @else
                                •
                            @endif
                        </div>
                        @if(!$loop->last)
                            <div class="w-0.5 h-12 bg-slate-200 my-2"></div>
                        @endif
                    </div>

                    <!-- Timeline content -->
                    <div class="flex-1 pt-1">
                        <div class="flex justify-between items-start gap-2">
                            <div>
                                <p class="font-semibold text-slate-900">
                                    @if($timeline->action === 'created')
                                        Lead Created
                                    @elseif($timeline->action === 'updated')
                                        Lead Updated
                                    @elseif($timeline->action === 'followup_added')
                                        Followup Added
                                    @elseif($timeline->action === 'followup_completed')
                                        Followup Completed
                                    @elseif($timeline->action === 'finalized')
                                        Lead Finalized
                                    @elseif($timeline->action === 'confirmation_added')
                                        Confirmation Completed
                                    @elseif($timeline->action === 'ticket_created')
                                        Ticket Created
                                    @elseif($timeline->action === 'ticket_updated')
                                        Ticket Updated
                                    @elseif($timeline->action === 'ticket_status_changed')
                                        Ticket Status Changed
                                    @else
                                        {{ ucfirst(str_replace('_', ' ', $timeline->action)) }}
                                    @endif
                                </p>
                                @if($timeline->description)
                                    <p class="text-sm text-slate-600 mt-1">{{ $timeline->description }}</p>
                                @endif
                            </div>
                            <span class="text-xs text-slate-500 whitespace-nowrap">
                                {{ $timeline->created_at->diffForHumans() }}
                            </span>
                        </div>
                        
                        @if($timeline->user)
                            <p class="text-xs text-slate-500 mt-2">
                                by <span class="font-medium">{{ $timeline->user->name }}</span>
                            </p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-8">
            <p class="text-slate-500 text-sm">No timeline events yet</p>
        </div>
    @endif
</div>
