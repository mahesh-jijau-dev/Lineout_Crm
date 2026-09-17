@extends('layouts.app')

@section('title', 'Dashboard - Employee')
@section('page-title', 'Employee Dashboard')

@section('content')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <div class="space-y-5 sm:space-y-6">

        {{-- Welcome Bar --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-lg sm:text-xl font-bold text-slate-800">Good morning, {{ auth()->user()->name }} 👋</h2>
                <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Here's your work summary for today.</p>
            </div>
            <div
                class="flex items-center gap-2 text-xs text-slate-500 bg-white border border-slate-200 rounded-xl px-3.5 py-2 sm:px-4 sm:py-2.5 w-fit">
                <i class="fa-regular fa-calendar text-slate-400"></i>
                <span>{{ now()->format('l, d M Y') }}</span>
            </div>
        </div>

        {{-- Ticket KPI Cards --}}
        <div class="grid grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-4">

            <div
                class="relative bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 overflow-hidden group hover:border-blue-300 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 col-span-2 xl:col-span-1">
                <div
                    class="absolute top-0 right-0 w-20 h-20 sm:w-24 sm:h-24 bg-blue-50 rounded-full -mr-8 -mt-8 group-hover:bg-blue-100 transition-colors">
                </div>
                <div class="relative">
                    <div
                        class="w-9 h-9 sm:w-10 sm:h-10 bg-blue-100 rounded-xl flex items-center justify-center mb-3 sm:mb-4">
                        <i class="fa-solid fa-ticket text-blue-600 text-sm sm:text-base"></i>
                    </div>
                    <p class="text-[10px] sm:text-xs font-semibold text-slate-400 uppercase tracking-widest">Assigned
                        Tickets</p>
                    <p class="text-2xl sm:text-4xl font-black text-slate-800 mt-1">{{ $assigned_tickets }}</p>
                    <div class="mt-2 sm:mt-3 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 bg-blue-500 rounded-full flex-shrink-0"></span>
                        <span class="text-[11px] sm:text-xs text-slate-400 truncate">Total assigned</span>
                    </div>
                </div>
            </div>

            <div
                class="relative bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 overflow-hidden group hover:border-amber-300 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">
                <div
                    class="absolute top-0 right-0 w-20 h-20 sm:w-24 sm:h-24 bg-amber-50 rounded-full -mr-8 -mt-8 group-hover:bg-amber-100 transition-colors">
                </div>
                <div class="relative">
                    <div
                        class="w-9 h-9 sm:w-10 sm:h-10 bg-amber-100 rounded-xl flex items-center justify-center mb-3 sm:mb-4">
                        <i class="fa-solid fa-spinner text-amber-600 text-sm sm:text-base"></i>
                    </div>
                    <p class="text-[10px] sm:text-xs font-semibold text-slate-400 uppercase tracking-widest">Active Tickets
                    </p>
                    <p class="text-2xl sm:text-4xl font-black text-slate-800 mt-1">{{ $active_tickets }}</p>
                    <div class="mt-2 sm:mt-3 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 bg-amber-500 rounded-full flex-shrink-0"></span>
                        <span class="text-[11px] sm:text-xs text-slate-400 truncate">In progress</span>
                    </div>
                </div>
            </div>

            <div
                class="relative bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 overflow-hidden group hover:border-emerald-300 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">
                <div
                    class="absolute top-0 right-0 w-20 h-20 sm:w-24 sm:h-24 bg-emerald-50 rounded-full -mr-8 -mt-8 group-hover:bg-emerald-100 transition-colors">
                </div>
                <div class="relative">
                    <div
                        class="w-9 h-9 sm:w-10 sm:h-10 bg-emerald-100 rounded-xl flex items-center justify-center mb-3 sm:mb-4">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-sm sm:text-base"></i>
                    </div>
                    <p class="text-[10px] sm:text-xs font-semibold text-slate-400 uppercase tracking-widest">Completed
                        Tickets</p>
                    <p class="text-2xl sm:text-4xl font-black text-slate-800 mt-1">{{ $completed_tickets }}</p>
                    <div class="mt-2 sm:mt-3 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full flex-shrink-0"></span>
                        <span class="text-[11px] sm:text-xs text-slate-400 truncate">Done</span>
                    </div>
                </div>
            </div>

        </div>

        {{-- Task Stats --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">

            <div
                class="bg-white rounded-2xl border border-slate-200 p-3.5 sm:p-4 flex flex-col gap-2 hover:shadow-md transition-all">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] sm:text-xs font-semibold text-slate-400 uppercase tracking-widest">Assigned
                        Tasks</span>
                    <i class="fa-solid fa-list-check text-sky-400 text-sm flex-shrink-0"></i>
                </div>
                <p class="text-2xl sm:text-3xl font-black text-sky-600">{{ $assigned_tasks }}</p>
                <div class="h-1 rounded-full bg-sky-100">
                    <div class="h-1 rounded-full bg-sky-500" style="width: 100%"></div>
                </div>
            </div>

            <div
                class="bg-white rounded-2xl border border-slate-200 p-3.5 sm:p-4 flex flex-col gap-2 hover:shadow-md transition-all">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] sm:text-xs font-semibold text-slate-400 uppercase tracking-widest">Pending
                        Tasks</span>
                    <i class="fa-solid fa-hourglass-half text-amber-400 text-sm flex-shrink-0"></i>
                </div>
                <p class="text-2xl sm:text-3xl font-black text-amber-600">{{ $pending_tasks }}</p>
                <div class="h-1 rounded-full bg-amber-100">
                    <div class="h-1 rounded-full bg-amber-500" style="width: 60%"></div>
                </div>
            </div>

            <div
                class="bg-white rounded-2xl border border-slate-200 p-3.5 sm:p-4 flex flex-col gap-2 hover:shadow-md transition-all">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] sm:text-xs font-semibold text-slate-400 uppercase tracking-widest">Completed
                        Tasks</span>
                    <i class="fa-solid fa-clipboard-check text-emerald-400 text-sm flex-shrink-0"></i>
                </div>
                <p class="text-2xl sm:text-3xl font-black text-emerald-600">{{ $completed_tasks }}</p>
                <div class="h-1 rounded-full bg-emerald-100">
                    <div class="h-1 rounded-full bg-emerald-500" style="width: 80%"></div>
                </div>
            </div>

        </div>

        {{-- Target + Incentive --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 sm:gap-4">

            {{-- Target Card --}}
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                <div class="px-4 sm:px-5 py-3.5 sm:py-4 border-b border-slate-100 bg-slate-50 flex items-center gap-2.5">
                    <div class="w-7 h-7 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-bullseye text-blue-600 text-xs"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-700">Target &amp; Achievement</h3>
                </div>
                <div class="p-4 sm:p-5">
                    <div class="grid grid-cols-2 gap-3 sm:gap-4 mb-5">
                        <div class="bg-slate-50 rounded-xl p-3 sm:p-4">
                            <p class="text-[10px] sm:text-xs font-semibold text-slate-400 uppercase tracking-widest mb-1">
                                Monthly Target
                            </p>
                            <p class="text-lg sm:text-2xl font-black text-blue-600 truncate">
                                ₹{{ number_format($monthly_target, 0) }}</p>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-3 sm:p-4">
                            <p class="text-[10px] sm:text-xs font-semibold text-slate-400 uppercase tracking-widest mb-1">
                                Achieved</p>
                            <p class="text-lg sm:text-2xl font-black text-emerald-600 truncate">
                                ₹{{ number_format($achievement, 0) }}</p>
                            <p class="text-xs text-slate-400 mt-0.5">{{ $achievement_percentage }}% of target</p>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-semibold text-slate-500">Progress</span>
                            <span class="text-xs font-bold text-blue-600">{{ $achievement_percentage }}%</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-3">
                            <div class="bg-blue-500 h-3 rounded-full transition-all duration-500"
                                style="width: {{ min($achievement_percentage, 100) }}%"></div>
                        </div>
                    </div>
                    <div class="mt-5">
                        <canvas id="targetChart" height="180"></canvas>
                    </div>
                </div>
            </div>

            {{-- Incentive Card --}}
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                <div class="px-4 sm:px-5 py-3.5 sm:py-4 border-b border-slate-100 bg-slate-50 flex items-center gap-2.5">
                    <div class="w-7 h-7 bg-emerald-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-sack-dollar text-emerald-600 text-xs"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-700">Incentive Earned</h3>
                </div>
                <div class="p-5 flex flex-col items-center justify-center min-h-56 sm:h-64">
                    <div
                        class="w-20 h-20 sm:w-24 sm:h-24 bg-emerald-50 border-4 border-emerald-100 rounded-full flex items-center justify-center mb-4 sm:mb-5">
                        <i class="fa-solid fa-indian-rupee-sign text-emerald-600 text-2xl sm:text-3xl"></i>
                    </div>
                    <p class="text-3xl sm:text-5xl font-black text-emerald-600 truncate max-w-full px-2">
                        ₹{{ number_format($incentive_earned, 0) }}</p>
                    <p class="text-sm text-slate-400 mt-2 flex items-center gap-1.5">
                        <i class="fa-regular fa-calendar text-xs"></i> This month
                    </p>
                    <div class="mt-4 px-4 py-2 bg-emerald-50 border border-emerald-100 rounded-xl">
                        <p class="text-xs text-emerald-700 font-semibold text-center">
                            <i class="fa-solid fa-arrow-trend-up mr-1"></i>
                            Keep going — you're on track!
                        </p>
                    </div>
                </div>
            </div>

        </div>

        {{-- Today Tasks + Notifications --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 sm:gap-4">

            {{-- Today's Tasks --}}
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                <div
                    class="px-4 sm:px-5 py-3.5 sm:py-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
                    <div class="flex items-center gap-2 sm:gap-2.5 min-w-0">
                        <div class="w-7 h-7 bg-violet-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-calendar-day text-violet-600 text-xs"></i>
                        </div>
                        <h3 class="text-sm font-bold text-slate-700 truncate">Today's Tasks</h3>
                    </div>
                    <span
                        class="text-xs bg-violet-600 text-white font-bold px-2.5 py-1 rounded-full flex-shrink-0 ml-2">{{ $todays_tasks->count() }}</span>
                </div>
                <div class="divide-y divide-slate-100 max-h-72 overflow-y-auto">
                    @forelse($todays_tasks as $task)
                        <div
                            class="px-4 sm:px-5 py-3.5 flex items-center justify-between gap-2 hover:bg-slate-50 transition-colors">
                            <div class="flex items-center gap-3 min-w-0">
                                <div
                                    class="w-8 h-8 rounded-xl flex items-center justify-center flex-shrink-0
                            {{ $task->status === 'completed' ? 'bg-emerald-100' : ($task->status === 'in_progress' ? 'bg-amber-100' : 'bg-slate-100') }}">
                                    <i
                                        class="fa-solid {{ $task->status === 'completed' ? 'fa-check text-emerald-600' : ($task->status === 'in_progress' ? 'fa-spinner text-amber-600' : 'fa-minus text-slate-400') }} text-xs"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-800 truncate">{{ $task->title }}</p>
                                    <p class="text-xs text-slate-400 flex items-center gap-1">
                                        <i class="fa-regular fa-clock text-[10px]"></i> Due:
                                        {{ $task->due_date->format('d M Y') }}
                                    </p>
                                </div>
                            </div>
                            <span
                                class="text-xs font-semibold px-2.5 py-1 rounded-lg border whitespace-nowrap flex-shrink-0
                        {{ $task->status === 'completed' ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : ($task->status === 'in_progress' ? 'bg-amber-50 text-amber-700 border-amber-100' : 'bg-slate-50 text-slate-600 border-slate-200') }}">
                                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                            </span>
                        </div>
                    @empty
                        <div class="px-5 py-12 text-center">
                            <i class="fa-regular fa-calendar-check text-slate-200 text-4xl mb-3"></i>
                            <p class="text-sm text-slate-400 font-medium">No tasks today</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Notifications --}}
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                <div
                    class="px-4 sm:px-5 py-3.5 sm:py-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
                    <div class="flex items-center gap-2 sm:gap-2.5 min-w-0">
                        <div class="w-7 h-7 bg-sky-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-bell text-sky-600 text-xs"></i>
                        </div>
                        <h3 class="text-sm font-bold text-slate-700 truncate">Recent Notifications</h3>
                    </div>
                    <span
                        class="text-xs bg-sky-600 text-white font-bold px-2.5 py-1 rounded-full flex-shrink-0 ml-2">{{ $notifications->count() }}</span>
                </div>
                <div class="divide-y divide-slate-100 max-h-72 overflow-y-auto">
                    @forelse($notifications as $notification)
                        <div
                            class="px-4 sm:px-5 py-3.5 flex items-start gap-3 hover:bg-slate-50 transition-colors {{ $notification->read_at ? 'opacity-60' : '' }}">
                            <div
                                class="w-8 h-8 rounded-xl bg-sky-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i class="fa-solid fa-bell text-sky-600 text-xs"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-slate-800 truncate">{{ $notification->title }}</p>
                                <p class="text-xs text-slate-500 mt-0.5 truncate">{{ $notification->message }}</p>
                                <p class="text-xs text-slate-400 mt-1 flex items-center gap-1">
                                    <i class="fa-regular fa-clock text-[10px]"></i>
                                    {{ $notification->created_at->diffForHumans() }}
                                </p>
                            </div>
                            @if (!$notification->read_at)
                                <span class="w-2 h-2 bg-sky-500 rounded-full flex-shrink-0 mt-1.5"></span>
                            @endif
                        </div>
                    @empty
                        <div class="px-5 py-12 text-center">
                            <i class="fa-regular fa-bell text-slate-200 text-4xl mb-3"></i>
                            <p class="text-sm text-slate-400 font-medium">No notifications</p>
                        </div>
                    @endforelse
                </div>
            </div>`

        </div>

    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const targetCtx = document.getElementById('targetChart').getContext('2d');
            new Chart(targetCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Achieved', 'Remaining'],
                    datasets: [{
                        data: [{{ $achievement }}, {{ max(0, $monthly_target - $achievement) }}],
                        backgroundColor: ['#10b981', '#e2e8f0'],
                        borderWidth: 0,
                        cutout: '72%'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'bottom',
                            labels: {
                                font: {
                                    size: 12
                                },
                                padding: 16
                            }
                        }
                    }
                }
            });
        </script>   
    @endpush

@endsection
