<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Delete Account – Land Survey CRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet" />
    <style>
        body {
            font-family: 'Inter', system-ui, sans-serif;
        }

        .nav-blur {
            backdrop-filter: blur(8px);
            background: rgba(255, 255, 255, 0.92);
            border-bottom-color: rgba(226, 232, 240, 0.6);
        }
    </style>
</head>

<body class="bg-white text-slate-800 antialiased">

    {{-- NAV --}}
    <header class="sticky top-0 z-50 nav-blur border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex items-center justify-between h-16">
            <a href="{{ route('landing') }}" class="flex items-center gap-2.5">
                <div
                    class="w-8 h-8 bg-gradient-to-br from-blue-600 to-cyan-500 rounded-lg flex items-center justify-center flex-shrink-0 shadow-md">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                    </svg>
                </div>
                <div>
                    <span class="text-slate-900 font-bold text-base block leading-none">Land Survey CRM</span>
                    <span class="text-xs text-slate-500 font-medium">by Lineout Wala</span>
                </div>
            </a>
            <a href="{{ route('landing') }}"
                class="text-slate-600 hover:text-slate-900 text-sm font-semibold transition-colors flex items-center gap-1.5">
                ← Back to Home
            </a>
        </div>
    </header>

    {{-- HERO --}}
    <div class="bg-gradient-to-b from-slate-50 to-red-50 py-16 px-4 text-center border-b border-slate-200">
        <div class="max-w-2xl mx-auto">
            <div
                class="w-12 h-12 bg-red-100 border border-red-200 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-md">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
            </div>
            <h1 class="text-4xl sm:text-5xl font-black text-slate-900 mb-3 tracking-tight">Delete Your Account</h1>
            <p class="text-slate-600 text-base font-medium max-w-md mx-auto">
                Please read the information below carefully. Account deletion is permanent and cannot be undone.
            </p>
        </div>
    </div>

    <main class="max-w-3xl mx-auto px-4 sm:px-6 py-16 space-y-6">

        @if (session('success'))
            <div
                class="bg-green-50 border border-green-200 text-green-800 text-sm rounded-2xl px-6 py-4 font-medium flex items-center gap-3">
                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                        clip-rule="evenodd" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- Warning --}}
        <div class="bg-red-50 border-2 border-red-200 rounded-2xl p-5 flex items-start gap-4">
            <svg class="w-6 h-6 text-red-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <div>
                <p class="font-bold text-red-900 text-base mb-1">This action is permanent and cannot be reversed.</p>
                <p class="text-red-800 text-sm leading-relaxed">Once deleted, all your personal data, assigned tasks,
                    lead history, and activity logs will be permanently removed within 30 days.</p>
            </div>
        </div>

        {{-- What gets deleted --}}
        <div class="bg-white rounded-2xl p-6 sm:p-7 border border-slate-200 hover:shadow-lg transition-all">
            <h2 class="text-lg font-bold text-slate-900 mb-5 flex items-center gap-2">
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                What Will Be Deleted
            </h2>
            <ul class="space-y-4">
                @php
                    $deleted = [
                        [
                            'title' => 'Your account credentials',
                            'desc' => 'Name, email, password, employee code, mobile number, and designation.',
                        ],
                        [
                            'title' => 'Your activity & audit logs',
                            'desc' => 'All actions you performed in the CRM recorded in the Activity Log.',
                        ],
                        [
                            'title' => 'Your CRM notifications',
                            'desc' => 'All notifications sent to your account across the platform.',
                        ],
                        [
                            'title' => 'Your profile & session data',
                            'desc' => 'Login sessions, Sanctum tokens, and any profile preferences.',
                        ],
                    ];
                @endphp
                @foreach ($deleted as $item)
                    <li class="flex items-start gap-3">
                        <span
                            class="w-5 h-5 bg-red-100 text-red-600 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5 font-bold text-xs">✕</span>
                        <div>
                            <p class="text-base font-semibold text-slate-900">{{ $item['title'] }}</p>
                            <p class="text-sm text-slate-600 mt-1">{{ $item['desc'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- What remains --}}
        <div class="bg-gradient-to-br from-blue-50 to-cyan-50 rounded-2xl p-6 sm:p-7 border border-blue-100">
            <h2 class="text-lg font-bold text-slate-900 mb-2 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                What Remains (Branch Business Data)
            </h2>
            <p class="text-slate-700 text-sm leading-relaxed mb-5">Organizational data you created remains for business
                continuity — it will be reassigned at your branch admin's discretion.</p>
            <ul class="space-y-4">
                @php
                    $remains = [
                        [
                            'title' => 'Leads, tickets & tasks you created',
                            'desc' => 'These belong to the branch and will be reassigned to another employee.',
                        ],
                        [
                            'title' => 'Expense & collection records',
                            'desc' => 'Financial records are retained for accounting and compliance purposes.',
                        ],
                        [
                            'title' => 'Confirmation & survey documents',
                            'desc' => 'Documents linked to active survey projects remain accessible to the branch.',
                        ],
                    ];
                @endphp
                @foreach ($remains as $item)
                    <li class="flex items-start gap-3">
                        <span
                            class="w-5 h-5 bg-blue-200 text-blue-700 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5 text-xs font-bold">i</span>
                        <div>
                            <p class="text-base font-semibold text-slate-900">{{ $item['title'] }}</p>
                            <p class="text-sm text-slate-700 mt-1">{{ $item['desc'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Steps --}}
        <div class="bg-white rounded-2xl p-6 sm:p-7 border border-slate-200 hover:shadow-lg transition-all">
            <h2 class="text-lg font-bold text-slate-900 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                How the Deletion Process Works
            </h2>
            <div class="space-y-5">
                @php
                    $steps = [
                        [
                            'color' => 'bg-blue-600',
                            'label' => '1',
                            'title' => 'Fill the deletion request form below',
                            'desc' =>
                                'Provide your registered email address and employee code so we can verify your identity.',
                        ],
                        [
                            'color' => 'bg-blue-600',
                            'label' => '2',
                            'title' => 'We verify your identity',
                            'desc' => 'Our team confirms the request matches an active account within 2 business days.',
                        ],
                        [
                            'color' => 'bg-blue-600',
                            'label' => '3',
                            'title' => 'Confirmation email is sent to you',
                            'desc' => "You'll receive an email confirming your deletion request has been accepted.",
                        ],
                        [
                            'color' => 'bg-green-600',
                            'label' => '✓',
                            'title' => 'Account permanently deleted in 30 days',
                            'desc' =>
                                "All personal data is purged from our systems. You'll receive a final confirmation email.",
                        ],
                    ];
                @endphp
                @foreach ($steps as $i => $step)
                    <div class="flex items-start gap-4">
                        <span
                            class="w-8 h-8 {{ $step['color'] }} text-white rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0 shadow-md">{{ $step['label'] }}</span>
                        <div class="pt-1">
                            <p class="text-base font-bold text-slate-900">{{ $step['title'] }}</p>
                            <p class="text-sm text-slate-600 mt-1">{{ $step['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- FORM --}}
        <div class="bg-white rounded-2xl p-6 sm:p-7 border border-slate-200">
            <h2 class="text-lg font-bold text-slate-900 mb-2">Submit Deletion Request</h2>
            <p class="text-slate-600 text-sm mb-6">Fill out this form to initiate the account deletion process.</p>

            <form action="" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wide">Full Name <span
                            class="text-red-600">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        placeholder="Your registered full name"
                        class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition @error('name') border-red-400 @enderror" />
                    @error('name')
                        <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wide">Registered Email
                        Address <span class="text-red-600">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        placeholder="email@example.com"
                        class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition @error('email') border-red-400 @enderror" />
                    @error('email')
                        <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wide">Employee Code
                        <span class="text-red-600">*</span></label>
                    <input type="text" name="employee_code" value="{{ old('employee_code') }}"
                        placeholder="e.g. EMP-001"
                        class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition @error('employee_code') border-red-400 @enderror" />
                    @error('employee_code')
                        <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wide">Branch
                        Name</label>
                    <input type="text" name="branch" value="{{ old('branch') }}" placeholder="Your branch name"
                        class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition" />
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wide">Reason for
                        Deletion <span class="text-slate-500 font-normal">(Optional)</span></label>
                    <textarea name="reason" rows="3" placeholder="Let us know why you're leaving (optional)..."
                        class="w-full border border-slate-200 rounded-lg px-4 py-2.5 text-sm bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition resize-none">{{ old('reason') }}</textarea>
                </div>

                <div class="bg-red-50 border-2 border-red-200 rounded-xl p-5 flex items-start gap-3">
                    <input type="checkbox" name="confirmed" id="confirmed" value="1"
                        class="mt-1 w-5 h-5 accent-red-600 flex-shrink-0 cursor-pointer rounded" />
                    <label for="confirmed" class="text-sm text-red-900 leading-relaxed cursor-pointer">
                        I understand that deleting my account is <strong>permanent and irreversible</strong>. All my
                        personal data will be deleted within 30 days and I will lose access to Land Survey CRM
                        immediately upon confirmation.
                    </label>
                </div>
                @error('confirmed')
                    <p class="text-red-600 text-xs font-medium -mt-2">{{ $message }}</p>
                @enderror

                <button type="submit"
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-lg text-base transition-all shadow-lg hover:shadow-xl">
                    Request Account Deletion
                </button>

                <p class="text-center text-sm text-slate-600">
                    Changed your mind?
                    <a href="{{ route('landing') }}"
                        class="text-blue-600 font-semibold hover:text-blue-700 transition-colors">Go back to Home</a>
                </p>
            </form>
        </div>

        {{-- Support alternative --}}
        <div
            class="bg-gradient-to-br from-blue-50 to-cyan-50 border border-blue-200 rounded-2xl p-6 sm:p-7 text-center">
            <div class="flex items-center justify-center w-10 h-10 bg-blue-200 rounded-xl mx-auto mb-3">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5-4a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <p class="text-slate-900 text-base font-bold mb-2">Need help instead of deleting?</p>
            <p class="text-slate-700 text-sm mb-5">If you're experiencing issues, our support team can help without
                losing your account.</p>
            <a href="{{ route('landing') }}#contact"
                class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2.5 rounded-lg text-sm transition-all shadow-md hover:shadow-lg">
                Contact Support
            </a>
        </div>

    </main>

    {{-- FOOTER --}}
    <footer class="bg-slate-900 text-slate-400 py-10 px-4 border-t border-slate-800">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col sm:flex-row items-center justify-center gap-6 mb-6">
                <div class="flex items-center gap-2">
                    <div
                        class="w-7 h-7 bg-gradient-to-br from-blue-600 to-cyan-500 rounded-lg flex items-center justify-center flex-shrink-0 shadow-md">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                        </svg>
                    </div>
                    <span class="text-white font-bold text-sm">Land Survey CRM</span>
                </div>
            </div>
            <div class="flex flex-wrap gap-6 justify-center text-xs font-medium mb-6 border-t border-slate-800 pt-6">
                <a href="{{ route('landing') }}" class="hover:text-white transition-colors">Home</a>
                <a href="{{ route('landing') }}#about" class="hover:text-white transition-colors">About</a>
                <a href="{{ route('landing') }}#contact" class="hover:text-white transition-colors">Contact</a>
                <a href="{{ route('privacy-policy') }}" class="hover:text-white transition-colors">Privacy Policy</a>
                <a href="{{ route('delete-account') }}" class="text-blue-400 font-semibold">Delete Account</a>
            </div>
            <p class="text-slate-600 text-xs text-center">© {{ date('Y') }} Lineout Wala · Land Survey CRM. All
                rights reserved.</p>
        </div>
    </footer>

</body>

</html>
