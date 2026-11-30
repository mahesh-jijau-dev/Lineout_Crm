<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Land Survey CRM')</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
    <style>
        @keyframes blink {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }
    </style>
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        {{-- Vite manifest missing (e.g. assets not built) - skip to avoid fatal error while developing locally. --}}
    @endif
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('styles')
</head>

<body class="bg-slate-50 text-slate-900 overflow-x-hidden">
    <div class="flex min-h-screen" x-data="{ mobileSidebarOpen: false }" x-cloak>
        <!-- Sidebar Overlay -->
        @auth
            <div x-show="mobileSidebarOpen" x-transition:enter="transition-opacity duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity duration-200" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" @click="mobileSidebarOpen = false"
                class="fixed inset-0 z-40 bg-black/50 md:hidden" x-cloak></div>
        @endauth

        <!-- Mobile Sidebar -->
        @auth
            <aside x-show="mobileSidebarOpen" x-transition:enter="transition-transform duration-300 ease-out"
                x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
                x-transition:leave="transition-transform duration-200 ease-in" x-transition:leave-start="translate-x-0"
                x-transition:leave-end="-translate-x-full"
                class="fixed inset-y-0 left-0 z-50 w-72 bg-slate-900 text-slate-100 flex flex-col md:hidden" x-cloak>
                <div class="px-6 py-5 border-b border-slate-800 flex-shrink-0">
                    <div class="flex items-center justify-between">
                        <img src="{{ asset('logo.png') }}" alt="SurveyCRM Pro" class="h-20 w-auto object-contain">
                        <button @click="mobileSidebarOpen = false"
                            class="p-2 text-slate-400 hover:text-white hover:bg-slate-800 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <p class="text-sm text-slate-400 mt-3">{{ ucwords(str_replace('_', ' ', auth()->user()->role)) }}</p>
                </div>

                <nav class="flex-1 py-4 overflow-y-auto scrollbar-hide">
                    @if (auth()->user()->isSuperAdmin())
                        @include('partials.sidebar-super-admin')
                    @elseif(auth()->user()->isBranchAdmin())
                        @include('partials.sidebar-branch-admin')
                    @else
                        @include('partials.sidebar-employee')
                    @endif
                </nav>
            </aside>
        @endauth

        <!-- Desktop Sidebar -->
        @auth
            <aside class="w-72 bg-slate-900 text-slate-100 hidden md:flex flex-col fixed inset-y-0 left-0 z-20">
                <div class="px-6 py-5 border-b border-slate-800 flex-shrink-0">
                    <img src="{{ asset('logo.png') }}" alt="SurveyCRM Pro" class="h-20 w-auto object-contain">
                    <p class="text-sm text-slate-400 mt-3">{{ ucwords(str_replace('_', ' ', auth()->user()->role)) }}</p>
                </div>

                <nav class="flex-1 py-4 overflow-y-auto scrollbar-hide">
                    @if (auth()->user()->isSuperAdmin())
                        @include('partials.sidebar-super-admin')
                    @elseif(auth()->user()->isBranchAdmin())
                        @include('partials.sidebar-branch-admin')
                    @else
                        @include('partials.sidebar-employee')
                    @endif
                </nav>
            </aside>
        @endauth

        <!-- Main Content -->
        <div class="flex-1 flex flex-col md:ml-72 overflow-x-hidden">
            <!-- Header -->
            @auth
                <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
                    <div class="flex items-center justify-between px-4 md:px-6 py-4">
                        <div class="flex items-center gap-3">
                            <!-- Mobile Menu Button -->
                            <button @click="mobileSidebarOpen = true"
                                class="md:hidden p-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-xl">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 6h16M4 12h16M4 18h16"></path>
                                </svg>
                            </button>
                            <h2 class="text-xl font-semibold text-slate-900">@yield('page-title')</h2>
                        </div>

                        <div class="flex items-center gap-3">
                            <!-- Confirmations Button -->
                            <a href="{{ route('confirmations.index') }}"
                                class="hidden md:flex items-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-xl hover:bg-primary-700 transition-colors font-medium relative"
                                x-data="{ pendingCount: 0 }"
                                x-init="fetch('{{ route('confirmations.pending-count') }}')
                                    .then(response => response.json())
                                    .then(data => pendingCount = data.pending_count);">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m7 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Confirmations
                                <span x-show="pendingCount > 0"
                                    class="absolute -top-1 -right-1 bg-danger-500 text-white rounded-full w-5 h-5 text-xs flex items-center justify-center font-semibold"
                                    x-text="pendingCount"></span>
                            </a>

                            <!-- Notifications -->
                            <div class="relative" x-data="{ open: false, unread: 0 }" x-init="// Load initial unread count
                            fetch('{{ route('notifications.unread') }}')
                                .then(response => response.json())
                                .then(data => {
                                    unread = data.unread_count;
                                    if (data.notifications.length > 0) {
                                        window.lastNotificationId = data.notifications[0].id;
                                    }
                                });">
                                <button @click="open = !open"
                                    class="relative p-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-xl transition-colors">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                                        </path>
                                    </svg>
                                    <span x-show="unread > 0"
                                        class="absolute -top-1 -right-1 bg-danger-500 text-white rounded-full w-5 h-5 text-xs flex items-center justify-center font-semibold"
                                        x-text="unread" style="animation: blink 1s infinite;"></span>
                                </button>

                                <div x-show="open" @click.away="open = false"
                                    class="absolute left-[-234] top-full right-0 mt-2 w-[min(90vw,320px)] sm:w-80 bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden z-[100]"
                                    style="display: none;">
                                    <div class="p-4 border-b border-slate-100 bg-slate-50">
                                        <h3 class="text-lg font-semibold text-slate-900">Notifications</h3>
                                    </div>
                                    <div id="notifications-list" class="max-h-96 overflow-y-auto">
                                        <!-- Notifications loaded via JavaScript -->
                                    </div>
                                    <div class="p-4 border-t border-slate-100 bg-slate-50">
                                        <a href="{{ route('notifications.index') }}"
                                            class="text-primary-600 hover:text-primary-700 text-sm font-semibold transition-colors">View
                                            All Notifications</a>
                                    </div>
                                </div>
                            </div>

                            <!-- User Menu -->
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open"
                                    class="flex items-center gap-3 p-2 text-slate-700 hover:text-slate-900 hover:bg-slate-100 rounded-xl transition-colors">

                                    <div
                                        class="w-10 h-10 rounded-full bg-gradient-to-tr from-primary-500 to-primary-700 flex items-center justify-center text-white font-semibold text-lg">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>

                                    <span class="hidden md:block font-medium">
                                        {{ auth()->user()->name }}
                                    </span>
                                </button>

                                <div x-show="open" @click.away="open = false"
                                    class="absolute top-full right-0 mt-2 w-[min(90vw,320px)] sm:w-56 bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden z-[100]"
                                    style="display: none;">
                                    <a href="{{ route('profile') }}"
                                        class="block px-5 py-3 text-slate-700 hover:bg-slate-50 border-b border-slate-100 transition-colors">Profile</a>
                                    <!-- <a href="#"
                                        class="block px-5 py-3 text-slate-700 hover:bg-slate-50 border-b border-slate-100 transition-colors">Settings</a> -->
                                    <form method="POST" action="{{ route('logout') }}"
                                        class="border-t border-slate-100">
                                        @csrf
                                        <button type="submit"
                                            class="w-full text-left px-5 py-3 text-danger-600 hover:bg-danger-50 transition-colors">Logout</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>
            @endauth

            <!-- Page Content -->
            <main class="flex-1 p-2 md:p-6 pb-24 md:pb-6 @auth bg-slate-50 @endauth">
                @if ($errors->any())
                    <div
                        class="mb-6 p-4 bg-danger-50 border border-danger-200 rounded-xl text-danger-800 flex items-center justify-between">
                        <div>
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <button onclick="this.parentElement.remove()" class="text-danger-800 hover:text-danger-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                @endif

                @if (session('success'))
                    <div
                        class="mb-6 p-4 bg-success-50 border border-success-200 rounded-xl text-success-800 flex items-center justify-between">
                        <div>{{ session('success') }}</div>
                        <button onclick="this.parentElement.remove()" class="text-success-800 hover:text-success-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                @endif

                @if (session('error'))
                    <div
                        class="mb-6 p-4 bg-danger-50 border border-danger-200 rounded-xl text-danger-800 flex items-center justify-between">
                        <div>{{ session('error') }}</div>
                        <button onclick="this.parentElement.remove()" class="text-danger-800 hover:text-danger-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                @endif

                @if (session('warning'))
                    <div
                        class="mb-6 p-4 bg-warning-50 border border-warning-200 rounded-xl text-warning-800 flex items-center justify-between">
                        <div>{{ session('warning') }}</div>
                        <button onclick="this.parentElement.remove()" class="text-warning-800 hover:text-warning-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>

        {{-- ==================================================================
             FIXED BOTTOM NAVIGATION BAR (mobile only, like YouTube / Instagram)
             Only visible when logged in, hidden from md breakpoint upward
             (desktop already has the sidebar). Route names verified against
             routes/web.php.
        =================================================================== --}}
        @auth
            <nav class="md:hidden fixed bottom-0 left-0 right-0 z-40 bg-slate-900 border-t border-slate-800 pb-[env(safe-area-inset-bottom)]">
                <div class="grid grid-cols-6">

                    <!-- Home / Dashboard: same for every role -->
                    <a href="{{ route('dashboard') }}"
                       class="flex flex-col items-center justify-center gap-0.5 py-2.5 {{ request()->routeIs('dashboard') ? 'text-primary-400' : 'text-slate-400' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 16l9-5V7L9 2"></path>
                        </svg>
                        <span class="text-[10px] leading-none {{ request()->routeIs('dashboard') ? 'font-medium' : '' }}">Home</span>
                    </a>

                    @if (auth()->user()->isSuperAdmin())
                        {{-- ===================== SUPER ADMIN ===================== --}}

                        <!-- Leads: create new lead -->
                        <a href="{{ route('leads.create') }}"
                           class="flex flex-col items-center justify-center gap-0.5 py-2.5 {{ request()->routeIs('leads.create') ? 'text-primary-400' : 'text-slate-400' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 6a3 3 0 11-6 0 3 3 0 016 0zM16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            <span class="text-[10px] leading-none {{ request()->routeIs('leads.create') ? 'font-medium' : '' }}">Lead</span>
                        </a>

                        <!-- Tickets: create new ticket -->
                        <a href="{{ route('tickets.create') }}"
                           class="flex flex-col items-center justify-center gap-0.5 py-2.5 {{ request()->routeIs('tickets.create') ? 'text-primary-400' : 'text-slate-400' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012-2M9 5a2 2 0 002-2h2a2 2 0 012 2"></path>
                            </svg>
                            <span class="text-[10px] leading-none {{ request()->routeIs('tickets.create') ? 'font-medium' : '' }}">Ticket</span>
                        </a>

                        <!-- Confirmations -->
                        <a href="{{ route('confirmations.index') }}"
                           class="flex flex-col items-center justify-center gap-0.5 py-2.5 {{ request()->routeIs('confirmations.*') ? 'text-primary-400' : 'text-slate-400' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 12l2 2 4-4m7 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="text-[10px] leading-none {{ request()->routeIs('confirmations.*') ? 'font-medium' : '' }}">Confirm</span>
                        </a>

                        <!-- Branches -->
                        <a href="{{ route('branches.index') }}"
                           class="flex flex-col items-center justify-center gap-0.5 py-2.5 {{ request()->routeIs('branches.*') ? 'text-primary-400' : 'text-slate-400' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"></path>
                            </svg>
                            <span class="text-[10px] leading-none {{ request()->routeIs('branches.*') ? 'font-medium' : '' }}">Branch</span>
                        </a>

                    @elseif (auth()->user()->isBranchAdmin())
                        {{-- ===================== BRANCH ADMIN ===================== --}}

                        <!-- Leads -->
                        <a href="{{ route('leads.index') }}"
                           class="flex flex-col items-center justify-center gap-0.5 py-2.5 {{ request()->routeIs('leads.*') ? 'text-primary-400' : 'text-slate-400' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 6a3 3 0 11-6 0 3 3 0 016 0zM16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            <span class="text-[10px] leading-none {{ request()->routeIs('leads.*') ? 'font-medium' : '' }}">Leads</span>
                        </a>

                        <!-- Tickets -->
                        <a href="{{ route('tickets.index') }}"
                           class="flex flex-col items-center justify-center gap-0.5 py-2.5 {{ request()->routeIs('tickets.*') ? 'text-primary-400' : 'text-slate-400' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012-2M9 5a2 2 0 002-2h2a2 2 0 012 2"></path>
                            </svg>
                            <span class="text-[10px] leading-none {{ request()->routeIs('tickets.*') ? 'font-medium' : '' }}">Tickets</span>
                        </a>

                        <!-- Confirmations -->
                        <a href="{{ route('confirmations.index') }}"
                           class="flex flex-col items-center justify-center gap-0.5 py-2.5 {{ request()->routeIs('confirmations.*') ? 'text-primary-400' : 'text-slate-400' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 12l2 2 4-4m7 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="text-[10px] leading-none {{ request()->routeIs('confirmations.*') ? 'font-medium' : '' }}">Confirm</span>
                        </a>

                        <!-- Team (Employees) -->
                        <a href="{{ route('employees.index') }}"
                           class="flex flex-col items-center justify-center gap-0.5 py-2.5 {{ request()->routeIs('employees.*') ? 'text-primary-400' : 'text-slate-400' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 4.354a4 4 0 110 5.292M15 21H3v-2a6 6 0 0112 0v2zm0 0h6v-2a6 6 0 00-9-5.656v5.656z"></path>
                            </svg>
                            <span class="text-[10px] leading-none {{ request()->routeIs('employees.*') ? 'font-medium' : '' }}">Team</span>
                        </a>

                    @else
                        {{-- ===================== EMPLOYEE ===================== --}}

                        <!-- My Tickets -->
                        <a href="{{ route('tickets.index') }}"
                           class="flex flex-col items-center justify-center gap-0.5 py-2.5 {{ request()->routeIs('tickets.*') ? 'text-primary-400' : 'text-slate-400' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012-2M9 5a2 2 0 002-2h2a2 2 0 012 2"></path>
                            </svg>
                            <span class="text-[10px] leading-none {{ request()->routeIs('tickets.*') ? 'font-medium' : '' }}">My Tickets</span>
                        </a>

                        <!-- Attendance -->
                        <a href="{{ route('attendance.dashboard') }}"
                           class="flex flex-col items-center justify-center gap-0.5 py-2.5 {{ request()->routeIs('attendance.*') || request()->routeIs('attendances.*') ? 'text-primary-400' : 'text-slate-400' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <span class="text-[10px] leading-none {{ request()->routeIs('attendance.*') || request()->routeIs('attendances.*') ? 'font-medium' : '' }}">Attend</span>
                        </a>

                        <!-- My Expenses -->
                        <a href="{{ route('expenses.index') }}"
                           class="flex flex-col items-center justify-center gap-0.5 py-2.5 {{ request()->routeIs('expenses.*') ? 'text-primary-400' : 'text-slate-400' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="text-[10px] leading-none {{ request()->routeIs('expenses.*') ? 'font-medium' : '' }}">Expenses</span>
                        </a>

                        <!-- My Tasks -->
                        <a href="{{ route('tasks.index') }}"
                           class="flex flex-col items-center justify-center gap-0.5 py-2.5 {{ request()->routeIs('tasks.*') ? 'text-primary-400' : 'text-slate-400' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"></path>
                            </svg>
                            <span class="text-[10px] leading-none {{ request()->routeIs('tasks.*') ? 'font-medium' : '' }}">Tasks</span>
                        </a>
                    @endif

                    <!-- Profile: same for every role -->
                    <a href="{{ route('profile') }}"
                       class="flex flex-col items-center justify-center gap-0.5 py-2.5 {{ request()->routeIs('profile') ? 'text-primary-400' : 'text-slate-400' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <span class="text-[10px] leading-none {{ request()->routeIs('profile') ? 'font-medium' : '' }}">Profile</span>
                    </a>

                </div>
            </nav>
        @endauth
    </div>

    <script>
        let lastNotificationId = null;
        const csrfToken = "{{ csrf_token() }}";

        // Show toast notification
        function showToast(title, message, type = 'info') {
            const toastDiv = document.createElement('div');
            const bgColors = {
                info: 'bg-primary-50 border-primary-200 text-primary-800',
                success: 'bg-success-50 border-success-200 text-success-800',
                warning: 'bg-warning-50 border-warning-200 text-warning-800',
                error: 'bg-danger-50 border-danger-200 text-danger-800'
            };
            const bgColor = bgColors[type] || bgColors.info;

            toastDiv.className =
                `fixed top-4 left-1/2 -translate-x-1/2 md:left-auto md:right-4 md:translate-x-0 z-50 p-4 rounded-xl border shadow-lg transition-all duration-300 transform opacity-0 -translate-y-full md:opacity-100 md:translate-x-full md:translate-y-0 w-full max-w-[90vw] md:max-w-md ${bgColor}`;
            toastDiv.innerHTML = `
                <div class="flex items-start gap-3">
                    <div class="flex-1 min-w-0">
                        <h4 class="font-semibold truncate">${title}</h4>
                        <p class="text-sm mt-1 break-words">${message}</p>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-current/70 hover:text-current flex-shrink-0 p-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            `;

            document.body.appendChild(toastDiv);

            // Animate in
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    toastDiv.classList.remove('opacity-0');
                    toastDiv.classList.remove('-translate-y-full');
                    toastDiv.classList.remove('md:translate-x-full');
                });
            });

            // Auto remove after 5 seconds
            setTimeout(() => {
                toastDiv.classList.add('opacity-0');
                toastDiv.classList.add('-translate-y-full');
                toastDiv.classList.add('md:translate-x-full');
                setTimeout(() => toastDiv.remove(), 300);
            }, 5000);
        }

        // Mark notification as read
        async function markNotificationRead(id) {
            try {
                await fetch(`/notifications/${id}/mark`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                    }
                });
                loadNotifications();
            } catch (error) {
                console.error('Error marking notification read:', error);
            }
        }

        // Load notifications
        async function loadNotifications() {
            try {
                const response = await fetch('{{ route('notifications.unread') }}');


                const data = await response.json();

                // Update unread count with Alpine
                const dropdownEl = document.querySelector('[x-data*="unread"]');
                if (dropdownEl && dropdownEl.__x) {
                    dropdownEl.__x.$data.unread = data.unread_count;
                }

                // Check for new notifications to show toast
                if (data.notifications.length > 0) {
                    const latestNotification = data.notifications[0];
                    if (lastNotificationId !== latestNotification.id) {
                        if (lastNotificationId !== null) {
                            showToast(latestNotification.title, latestNotification.message, 'info');
                        }
                        lastNotificationId = latestNotification.id;
                    }
                }

                // Update notifications list
                const listEl = document.getElementById('notifications-list');
                if (listEl) {
                    if (data.notifications.length === 0) {
                        listEl.innerHTML = '<div class="p-6 text-slate-500 text-center">No new notifications</div>';
                    } else {
                        listEl.innerHTML = data.notifications.map(n => {
                            const actionUrl = n.action_url ? n.action_url : 'javascript:void(0)';
                            return `
                                <a href="${actionUrl}" onclick="markNotificationRead(${n.id})" class="block p-4 border-b border-slate   -100 hover:bg-slate-50 transition-colors">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="flex-1">
                                            <h4 class="font-semibold text-sm text-slate-900">${n.title}</h4>
                                            <p class="text-slate-600 text-sm mt-1">${n.message}</p>
                                            <p class="text-slate-400 text-xs mt-2">${new Date(n.created_at).toLocaleString()}</p>
                                        </div>
                                        <div class="w-2 h-2 rounded-full bg-primary-500 flex-shrink-0 mt-1"></div>
                                    </div>
                                </a>
                            `;
                        }).join('');
                    }
                }
            } catch (error) {
                console.error('Error loading notifications:', error);
            }
        }

        // Load notifications on page load
        document.addEventListener('DOMContentLoaded', () => {
            loadNotifications();

            // Show toast for session flash messages
            @if (session('success'))
                showToast('Success', session('success'), 'success');
            @endif

            @if (session('error'))
                showToast('Error', session('error'), 'error');
            @endif
            @if (session('warning'))
                showToast('Warning', session('warning'), 'warning');
            @endif
        });

        // Refresh notifications every 10 seconds for faster updates
        setInterval(loadNotifications, 10000);
    
        // Shared formatting helpers for charts and UI
        function formatNumberLocale(n){
            if(n === null || n === undefined || isNaN(Number(n))) return '0';
            return Number(n).toLocaleString('en-IN');
        }

        function formatCurrency(n){
            if(n === null || n === undefined || isNaN(Number(n))) return '₹0';
            return '₹' + Number(n).toLocaleString('en-IN');
        }
    </script>
    @stack('scripts')
</body>
</html>