<!-- Employee Sidebar -->
<ul class="space-y-1 px-3 pb-6">
    <li>
        <a href="{{ route('dashboard') }}" @click="mobileSidebarOpen = false"
            class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all group {{ request()->routeIs('dashboard') ? 'bg-primary-600/10 text-primary-400 border border-primary-500/30' : 'text-slate-300 hover:bg-slate-800' }}">
            <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('dashboard') ? 'text-primary-400' : 'text-slate-400 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 16l9-5V7L9 2"></path>
            </svg>
            <span class="{{ request()->routeIs('dashboard') ? 'font-medium' : '' }}">Dashboard</span>
        </a>
    </li>

    <li class="pt-4">
        <p class="px-4 text-xs uppercase text-slate-500 font-semibold tracking-wider mb-2">My Work</p>
        <ul class="space-y-1">
            <li>
                <a href="{{ route('tickets.index') }}" @click="mobileSidebarOpen = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all group {{ request()->routeIs('tickets.*') ? 'bg-primary-600/10 text-primary-400 border border-primary-500/30' : 'text-slate-300 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('tickets.*') ? 'text-primary-400' : 'text-slate-400 group-hover:text-white' }}" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012-2M9 5a2 2 0 002-2h2a2 2 0 012-2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                        </path>
                    </svg>
                    <span class="{{ request()->routeIs('tickets.*') ? 'font-medium' : '' }}">My Tickets</span>
                </a>
            </li>
            <li>
                <a href="{{ route('tasks.index') }}" @click="mobileSidebarOpen = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all group {{ request()->routeIs('tasks.*') ? 'bg-primary-600/10 text-primary-400 border border-primary-500/30' : 'text-slate-300 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('tasks.*') ? 'text-primary-400' : 'text-slate-400 group-hover:text-white' }}" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012-2M9 5a2 2 0 012-2h2a2 2 0 012-2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                        </path>
                    </svg>
                    <span class="{{ request()->routeIs('tasks.*') ? 'font-medium' : '' }}">My Tasks</span>
                </a>
            </li>
        </ul>
    </li>

    <li class="pt-4">
        <p class="px-4 text-xs uppercase text-slate-500 font-semibold tracking-wider mb-2">Attendance</p>
        <ul class="space-y-1">
            <li>
                <a href="{{ route('attendance.dashboard') }}" @click="mobileSidebarOpen = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all group {{ request()->routeIs('attendance.dashboard') || request()->routeIs('attendances.*') ? 'bg-primary-600/10 text-primary-400 border border-primary-500/30' : 'text-slate-300 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('attendance.dashboard') || request()->routeIs('attendances.*') ? 'text-primary-400' : 'text-slate-400 group-hover:text-white' }}" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span class="{{ request()->routeIs('attendances.*') ? 'font-medium' : '' }}">My Attendance</span>
                </a>
            </li>
            <li>
                <a href="{{ route('leaves.index') }}" @click="mobileSidebarOpen = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all group {{ request()->routeIs('leaves.*') ? 'bg-primary-600/10 text-primary-400 border border-primary-500/30' : 'text-slate-300 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('leaves.*') ? 'text-primary-400' : 'text-slate-400 group-hover:text-white' }}" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                    </svg>
                    <span class="{{ request()->routeIs('leaves.*') ? 'font-medium' : '' }}">My Leaves</span>
                </a>
            </li>
        </ul>
    </li>
    <li class="pt-4">
        <p class="px-4 text-xs uppercase text-slate-500 font-semibold tracking-wider mb-2">Performance</p>
        <ul class="space-y-1">
            <li>
                <a href="{{ route('targets.index') }}" @click="mobileSidebarOpen = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all group {{ request()->routeIs('targets.*') ? 'bg-primary-600/10 text-primary-400 border border-primary-500/30' : 'text-slate-300 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('targets.*') ? 'text-primary-400' : 'text-slate-400 group-hover:text-white' }}" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    <span class="{{ request()->routeIs('targets.*') ? 'font-medium' : '' }}">My Targets</span>
                </a>
            </li>
        </ul>
    </li>

    <li class="pt-4">
        <p class="px-4 text-xs uppercase text-slate-500 font-semibold tracking-wider mb-2">Finance</p>
        <ul class="space-y-1">
            <li>
                <a href="{{ route('invoices.index') }}" @click="mobileSidebarOpen = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all group {{ request()->routeIs('invoices.*') ? 'bg-primary-600/10 text-primary-400 border border-primary-500/30' : 'text-slate-300 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('invoices.*') ? 'text-primary-400' : 'text-slate-400 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2a2 2 0 012-2h6m2 0V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2h6"></path>
                    </svg>
                    <span class="{{ request()->routeIs('invoices.*') ? 'font-medium' : '' }}">Invoices</span>
                </a>
            </li>
            <li>
                <a href="{{ route('expenses.index') }}" @click="mobileSidebarOpen = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all group {{ request()->routeIs('expenses.*') ? 'bg-primary-600/10 text-primary-400 border border-primary-500/30' : 'text-slate-300 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('expenses.*') ? 'text-primary-400' : 'text-slate-400 group-hover:text-white' }}" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                        </path>
                    </svg>
                    <span class="{{ request()->routeIs('expenses.*') ? 'font-medium' : '' }}">My Expenses</span>
                </a>
            </li>
        </ul>
    </li>

    <li class="pt-4">
        <p class="px-4 text-xs uppercase text-slate-500 font-semibold tracking-wider mb-2">Notifications</p>
        <ul class="space-y-1">
            <li>
                <a href="{{ route('notifications.index') }}" @click="mobileSidebarOpen = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all group {{ request()->routeIs('notifications.*') ? 'bg-primary-600/10 text-primary-400 border border-primary-500/30' : 'text-slate-300 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('notifications.*') ? 'text-primary-400' : 'text-slate-400 group-hover:text-white' }}" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                        </path>
                    </svg>
                    <span class="{{ request()->routeIs('notifications.*') ? 'font-medium' : '' }}">Notifications</span>
                </a>
            </li>
        </ul>
    </li>
</ul>
