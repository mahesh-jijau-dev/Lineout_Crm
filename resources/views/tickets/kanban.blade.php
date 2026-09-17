@extends('layouts.app')

@section('title', 'Kanban Board')
@section('page-title', 'Ticket Kanban Board')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-slate-900">Kanban Board</h2>
    <a href="{{ route('tickets.index') }}" class="px-4 py-2 bg-slate-600 text-white rounded-xl hover:bg-slate-700 transition shadow-md">
        📋 List View
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 overflow-x-auto pb-4">
    @foreach(['assigned' => 'Assigned', 'in_progress' => 'In Progress', 'survey_running' => 'Survey Running', 'verification' => 'Verification', 'ready_for_closure' => 'Ready for Closure', 'completed' => 'Completed'] as $status => $label)
        <div class="bg-slate-100 rounded-2xl p-4 min-w-[280px]">
            <div class="bg-slate-800 text-white px-4 py-3 rounded-xl font-semibold mb-4 text-center">
                {{ $label }}
                <span class="ml-2 inline-block bg-slate-600 rounded-full px-3 text-xs py-1">{{ count($kanban[$status] ?? []) }}</span>
            </div>
            
            <div id="column-{{ $status }}" class="space-y-3 min-h-[400px]">
                @foreach($kanban[$status] ?? [] as $ticket)
                    <div class="bg-white rounded-xl shadow-lg p-4 cursor-move hover:shadow-2xl transition-all kanban-card border border-slate-200" 
                        draggable="true" 
                        data-ticket-id="{{ $ticket->id }}" 
                        data-status="{{ $status }}"
                        @dragstart="dragStart($event)"
                        @dragend="dragEnd($event)">
                        
                        <div class="flex justify-between items-start mb-3">
                            <p class="font-semibold text-slate-900 text-sm">{{ $ticket->ticket_number }}</p>
                            <span class="text-xs px-2 py-1 bg-primary-100 text-primary-800 rounded-lg">{{ $ticket->progress_percentage }}%</span>
                        </div>
                        
                        <p class="text-sm text-slate-700 mb-2">{{ $ticket->lead->name }}</p>
                        <p class="text-xs text-slate-500 mb-3">{{ $ticket->assignedEmployee->name ?? 'Unassigned' }}</p>
                        
                        <div class="w-full bg-slate-200 rounded-full h-2 mb-3">
                            <div class="bg-primary-600 h-2 rounded-full transition-all" style="width: {{ $ticket->progress_percentage }}%"></div>
                        </div>
                        
                        <div class="flex gap-2">
                            <a href="{{ route('tickets.show', $ticket) }}" class="flex-1 text-center text-xs text-primary-600 hover:text-primary-900 font-medium py-2 bg-primary-50 rounded-lg transition-all">
                                View
                            </a>
                            @if($status != 'completed' && $status != 'cancelled')
                                <a href="{{ route('tickets.edit', $ticket) }}" class="flex-1 text-center text-xs text-success-600 hover:text-success-900 font-medium py-2 bg-success-50 rounded-lg transition-all">
                                    Edit
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>

<script>
    let draggedElement = null;
    let draggedFrom = null;

    function dragStart(e) {
        draggedElement = e.target.closest('.kanban-card');
        draggedFrom = draggedElement.getAttribute('data-status');
        e.dataTransfer.effectAllowed = 'move';
        draggedElement.style.opacity = '0.5';
    }

    function dragEnd(e) {
        if (draggedElement) {
            draggedElement.style.opacity = '1';
        }
    }

    document.querySelectorAll('[id^="column-"]').forEach(column => {
        column.addEventListener('dragover', (e) => {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
            column.style.backgroundColor = '#dbeafe';
        });

        column.addEventListener('dragleave', (e) => {
            e.preventDefault();
            column.style.backgroundColor = 'transparent';
        });

        column.addEventListener('drop', async (e) => {
            e.preventDefault();
            column.style.backgroundColor = 'transparent';

            if (draggedElement) {
                const ticketId = draggedElement.getAttribute('data-ticket-id');
                const newStatus = column.id.replace('column-', '');
                
                if (draggedFrom !== newStatus) {
                    try {
                        const response = await fetch(`/tickets/${ticketId}/status`, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                            },
                            body: JSON.stringify({ status: newStatus })
                        });

                        if (response.ok) {
                            column.appendChild(draggedElement);
                            draggedElement.setAttribute('data-status', newStatus);
                            draggedFrom = newStatus;
                        } else {
                            alert('Failed to update ticket status');
                        }
                    } catch (error) {
                        alert('Error updating ticket: ' + error.message);
                    }
                }
            }
        });
    });
</script>

<style>
    .kanban-card {
        transition: all 0.2s ease;
    }

    .kanban-card:hover {
        transform: translateY(-2px);
    }
</style>
@endsection
