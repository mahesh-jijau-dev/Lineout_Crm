<!-- Super Admin Sidebar -->
<ul class="space-y-1 px-3 pb-6">
    <!-- Dashboard -->
    <li>
        <a href="{{ route('dashboard') }}" @click="mobileSidebarOpen = false"
            class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all group {{ request()->routeIs('dashboard') ? 'bg-primary-600/10 text-primary-400 border border-primary-500/30' : 'text-slate-300 hover:bg-slate-800' }}">
            <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('dashboard') ? 'text-primary-400' : 'text-slate-400 group-hover:text-white' }}"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 16l9-5V7L9 2"></path>
            </svg>
            <span class="{{ request()->routeIs('dashboard') ? 'font-medium' : '' }}">Dashboard</span>
        </a>
    </li>

    <!-- Section: Branch Management -->
    <li class="pt-4">
        <p class="px-4 text-xs uppercase text-slate-500 font-semibold tracking-wider mb-2 px-4">Branch Management</p>
        <ul class="space-y-1">
            <li>
                <a href="{{ route('branches.index') }}" @click="mobileSidebarOpen = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all group {{ request()->routeIs('branches.*') ? 'bg-primary-600/10 text-primary-400 border border-primary-500/30' : 'text-slate-300 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('branches.*') ? 'text-primary-400' : 'text-slate-400 group-hover:text-white' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"></path>
                    </svg>
                    <span class="{{ request()->routeIs('branches.*') ? 'font-medium' : '' }}">Branches</span>
                </a>
            </li>
        </ul>
    </li>

    <!-- Section: Leads -->
    <li class="pt-4">
        <p class="px-4 text-xs uppercase text-slate-500 font-semibold tracking-wider mb-2 px-4">Leads</p>
        <ul class="space-y-1">
            <li>
                <a href="{{ route('leads.index') }}" @click="mobileSidebarOpen = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all group {{ request()->routeIs('leads.*') ? 'bg-primary-600/10 text-primary-400 border border-primary-500/30' : 'text-slate-300 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('leads.*') ? 'text-primary-400' : 'text-slate-400 group-hover:text-white' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 6a3 3 0 11-6 0 3 3 0 016 0zM16 12a4 4 0 11-8 0 4 4 0 018 0z">
                        </path>
                    </svg>
                    <span class="{{ request()->routeIs('leads.*') ? 'font-medium' : '' }}">All Leads</span>
                </a>
            </li>
            <li>
                <a href="{{ route('followups.index') }}" @click="mobileSidebarOpen = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all group {{ request()->routeIs('followups.*') ? 'bg-primary-600/10 text-primary-400 border border-primary-500/30' : 'text-slate-300 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('followups.*') ? 'text-primary-400' : 'text-slate-400 group-hover:text-white' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                        </path>
                    </svg>
                    <span class="{{ request()->routeIs('followups.*') ? 'font-medium' : '' }}">Follow-ups</span>
                </a>
            </li>
            <li>
                <a href="{{ route('confirmations.index') }}" @click="mobileSidebarOpen = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all group {{ request()->routeIs('confirmations.*') ? 'bg-primary-600/10 text-primary-400 border border-primary-500/30' : 'text-slate-300 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('confirmations.*') ? 'text-primary-400' : 'text-slate-400 group-hover:text-white' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m7 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="{{ request()->routeIs('confirmations.*') ? 'font-medium' : '' }}">Confirmations</span>
                </a>
            </li>
        </ul>
    </li>

    <!-- Section: Operations -->
    <li class="pt-4">
        <p class="px-4 text-xs uppercase text-slate-500 font-semibold tracking-wider mb-2 px-4">Operations</p>
        <ul class="space-y-1">
            <li>
                <a href="{{ route('tickets.index') }}" @click="mobileSidebarOpen = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all group {{ request()->routeIs('tickets.*') ? 'bg-primary-600/10 text-primary-400 border border-primary-500/30' : 'text-slate-300 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('tickets.*') ? 'text-primary-400' : 'text-slate-400 group-hover:text-white' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012-2M9 5a2 2 0 002-2h2a2 2 0 012 2">
                        </path>
                    </svg>
                    <span class="{{ request()->routeIs('tickets.*') ? 'font-medium' : '' }}">Tickets</span>
                </a>
            </li>
            <li>
                <a href="{{ route('employees.index') }}" @click="mobileSidebarOpen = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all group {{ request()->routeIs('employees.*') ? 'bg-primary-600/10 text-primary-400 border border-primary-500/30' : 'text-slate-300 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('employees.*') ? 'text-primary-400' : 'text-slate-400 group-hover:text-white' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-2a6 6 0 0112 0v2zm0 0h6v-2a6 6 0 00-9-5.656v5.656z">
                        </path>
                    </svg>
                    <span class="{{ request()->routeIs('employees.*') ? 'font-medium' : '' }}">Employees</span>
                </a>
            </li>
        </ul>
    </li>

    <!-- Section: Finance -->
    <li class="pt-4">
        <p class="px-4 text-xs uppercase text-slate-500 font-semibold tracking-wider mb-2 px-4">Finance</p>
        <ul class="space-y-1">
            <li>
                <a href="{{ route('accounts.index') }}" @click="mobileSidebarOpen = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all group {{ request()->routeIs('accounts.*') ? 'bg-primary-600/10 text-primary-400 border border-primary-500/30' : 'text-slate-300 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('accounts.*') ? 'text-primary-400' : 'text-slate-400 group-hover:text-white' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                    <span class="{{ request()->routeIs('accounts.*') ? 'font-medium' : '' }}">Accounts</span>
                </a>
            </li>
            <li>
                <a href="{{ route('invoices.index') }}" @click="mobileSidebarOpen = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all group {{ request()->routeIs('invoices.*') ? 'bg-primary-600/10 text-primary-400 border border-primary-500/30' : 'text-slate-300 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('invoices.*') ? 'text-primary-400' : 'text-slate-400 group-hover:text-white' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 17v-2a2 2 0 012-2h6m2 0V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2h6"></path>
                    </svg>
                    <span class="{{ request()->routeIs('invoices.*') ? 'font-medium' : '' }}">Invoices</span>
                </a>
            </li>
            <li>
                <a href="{{ route('expenses.index') }}" @click="mobileSidebarOpen = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all group {{ request()->routeIs('expenses.*') ? 'bg-primary-600/10 text-primary-400 border border-primary-500/30' : 'text-slate-300 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('expenses.*') ? 'text-primary-400' : 'text-slate-400 group-hover:text-white' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="{{ request()->routeIs('expenses.*') ? 'font-medium' : '' }}">Expenses</span>
                </a>
            </li>
        </ul>
    </li>

    <!-- Section: Performance -->
    <li class="pt-4">
        <p class="px-4 text-xs uppercase text-slate-500 font-semibold tracking-wider mb-2 px-4">Performance</p>
        <ul class="space-y-1">
            <li>
                <a href="{{ route('targets.index') }}" @click="mobileSidebarOpen = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all group {{ request()->routeIs('targets.*') ? 'bg-primary-600/10 text-primary-400 border border-primary-500/30' : 'text-slate-300 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('targets.*') ? 'text-primary-400' : 'text-slate-400 group-hover:text-white' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    <span class="{{ request()->routeIs('targets.*') ? 'font-medium' : '' }}">Targets &
                        Incentives</span>
                </a>
            </li>
        </ul>
    </li>

    <!-- Section: Attendance -->
    <li class="pt-4">
        <p class="px-4 text-xs uppercase text-slate-500 font-semibold tracking-wider mb-2 px-4">Attendance</p>
        <ul class="space-y-1">
            <li>
                <a href="{{ route('attendances.index') }}" @click="mobileSidebarOpen = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all group {{ request()->routeIs('attendances.*') ? 'bg-primary-600/10 text-primary-400 border border-primary-500/30' : 'text-slate-300 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('attendances.*') ? 'text-primary-400' : 'text-slate-400 group-hover:text-white' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                        </path>
                    </svg>
                    <span class="{{ request()->routeIs('attendances.*') ? 'font-medium' : '' }}">Attendance</span>
                </a>
            </li>
            <li>
                <a href="{{ route('leaves.index') }}" @click="mobileSidebarOpen = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all group {{ request()->routeIs('leaves.*') ? 'bg-primary-600/10 text-primary-400 border border-primary-500/30' : 'text-slate-300 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('leaves.*') ? 'text-primary-400' : 'text-slate-400 group-hover:text-white' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                    </svg>
                    <span class="{{ request()->routeIs('leaves.*') ? 'font-medium' : '' }}">Leave Requests</span>
                </a>
            </li>
        </ul>
    </li>
    <!-- Section: Reports -->
    <li class="pt-4">
        <p class="px-4 text-xs uppercase text-slate-500 font-semibold tracking-wider mb-2 px-4">Reports</p>
        <ul class="space-y-1">
            <li>
                <a href="{{ route('reports.index') }}" @click="mobileSidebarOpen = false"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all group {{ request()->routeIs('reports.*') ? 'bg-primary-600/10 text-primary-400 border border-primary-500/30' : 'text-slate-300 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('reports.*') ? 'text-primary-400' : 'text-slate-400 group-hover:text-white' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2-2v6a2 2 0 002-2h2a2 2 0 012-2zm0 0V9a2 2 0 012-2h2a2 2 0 012-2v10m-6 0a2 2 0 002-2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2-2h-2a2 2 0 01-2-2z">
                        </path>
                    </svg>
                    <span class="{{ request()->routeIs('reports.*') ? 'font-medium' : '' }}">Reports</span>
                </a>
            </li>
        </ul>
    </li>
</ul>
