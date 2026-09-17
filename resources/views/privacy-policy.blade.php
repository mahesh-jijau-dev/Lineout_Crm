<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Privacy Policy – Land Survey CRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Inter', system-ui, sans-serif;
        }

        .nav-blur {
            backdrop-filter: blur(8px);
            background: rgba(255, 255, 255, 0.92);
            border-bottom-color: rgba(226, 232, 240, 0.6);
        }

        .gradient-text {
            background: linear-gradient(135deg, #2563eb, #0891b2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
</head>

<body class="bg-white text-slate-800 antialiased">

    {{-- NAV --}}
    <header class="sticky top-0 z-50 nav-blur border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex items-center justify-between h-16">
            <a href="{{ route('landing') }}" class="flex items-center gap-2.5">
                <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-cyan-500 rounded-lg flex items-center justify-center flex-shrink-0 shadow-md">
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
    <div class="bg-gradient-to-b from-slate-50 to-blue-50 py-16 px-4 text-center border-b border-slate-200">
        <div class="max-w-2xl mx-auto">
            <div class="w-12 h-12 bg-gradient-to-br from-blue-100 to-cyan-100 border border-blue-200 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-md">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <h1 class="text-4xl sm:text-5xl font-black text-slate-900 mb-3 tracking-tight">Privacy Policy</h1>
            <p class="text-slate-600 text-base font-medium">Lineout Wala · Land Survey CRM</p>
            <p class="text-slate-500 text-sm mt-2">Last updated: {{ date('F Y') }}</p>
        </div>
    </div>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 py-16">

        <div class="bg-gradient-to-br from-blue-50 to-cyan-50 border border-blue-200 rounded-2xl p-6 sm:p-8 mb-10">
            <div class="flex items-start gap-3">
                <svg class="w-6 h-6 text-blue-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                </svg>
                <div>
                    <p class="text-slate-800 text-base font-semibold mb-1">Your Privacy Matters to Us</p>
                    <p class="text-slate-700 text-sm leading-relaxed">
                        This Privacy Policy explains how <strong>Lineout Wala</strong> ("we", "us", or "our") collects, uses, 
                        and protects information in connection with the <strong>Land Survey CRM</strong> mobile application and 
                        web platform. By using our app, you agree to this policy.
                    </p>
                </div>
            </div>
        </div>

        <div class="space-y-6">

            @php
                $sections = [
                    [
                        'num' => '1',
                        'title' => 'Information We Collect',
                        'intro' => 'We collect the following information when you use Land Survey CRM:',
                        'items' => [
                            [
                                'head' => 'Account Information',
                                'body' =>
                                    'Your name, email address, employee code, mobile number, designation, and joining date provided during registration.',
                            ],
                            [
                                'head' => 'Role & Branch Data',
                                'body' =>
                                    'Your assigned role (Super Admin, Branch Admin, or Employee) and branch association used for role-based access control.',
                            ],
                            [
                                'head' => 'Usage Data',
                                'body' =>
                                    'Actions you perform — leads created, tickets updated, tasks assigned — logged for audit trail purposes via the Activity Log.',
                            ],
                            [
                                'head' => 'Survey Documents',
                                'body' =>
                                    'Files you upload to the platform related to construction and building survey projects, stored securely in our file storage.',
                            ],
                            [
                                'head' => 'Financial Records',
                                'body' =>
                                    'Expense data, payment collection records, and account balances entered by authorized personnel.',
                            ],
                            [
                                'head' => 'Device Information',
                                'body' =>
                                    'App version, OS type, and device identifiers used for crash reporting and support.',
                            ],
                        ],
                    ],
                    [
                        'num' => '2',
                        'title' => 'How We Use Your Information',
                        'intro' => 'Your data is used for the following purposes:',
                        'items' => [
                            [
                                'head' => null,
                                'body' => 'To provide and operate the Land Survey CRM platform and all its features.',
                            ],
                            [
                                'head' => null,
                                'body' =>
                                    'To enforce role-based access control and branch-level data isolation across the system.',
                            ],
                            [
                                'head' => null,
                                'body' =>
                                    'To generate audit trails via the Activity Log for every operation performed in the CRM.',
                            ],
                            [
                                'head' => null,
                                'body' =>
                                    'To send CRM notifications about leads, tasks, tickets, and survey confirmations assigned to you.',
                            ],
                            [
                                'head' => null,
                                'body' =>
                                    'To generate PDF reports for site confirmations, expenses, and performance targets.',
                            ],
                            [
                                'head' => null,
                                'body' =>
                                    'To improve app performance, troubleshoot issues, and respond to support requests.',
                            ],
                        ],
                    ],
                    [
                        'num' => '3',
                        'title' => 'Data Sharing & Disclosure',
                        'intro' =>
                            'We do not sell, rent, or trade your personal information. We may share data only in these circumstances:',
                        'items' => [
                            [
                                'head' => 'Within your organization',
                                'body' =>
                                    'Data is shared between authorized employees within the same branch as required for survey operations.',
                            ],
                            [
                                'head' => 'Service providers',
                                'body' =>
                                    'Trusted hosting and infrastructure providers who process data on our behalf under strict confidentiality agreements.',
                            ],
                            [
                                'head' => 'Legal compliance',
                                'body' => 'If required by law, court order, or government authority.',
                            ],
                        ],
                    ],
                    [
                        'num' => '4',
                        'title' => 'Data Security',
                        'intro' => 'We implement industry-standard security measures to protect your data:',
                        'items' => [
                            [
                                'head' => 'Password hashing',
                                'body' => 'All passwords are hashed using bcrypt — never stored in plain text.',
                            ],
                            [
                                'head' => 'Authentication',
                                'body' =>
                                    'Laravel Sanctum authentication with mandatory email verification before access is granted.',
                            ],
                            [
                                'head' => 'CSRF Protection',
                                'body' => 'CSRF tokens on all forms to prevent cross-site request forgery attacks.',
                            ],
                            [
                                'head' => 'Branch isolation',
                                'body' =>
                                    "Strict branch_id scoping at database level — each branch's data is completely inaccessible to other branches.",
                            ],
                            [
                                'head' => 'Authorization policies',
                                'body' =>
                                    'Role-based policies (LeadPolicy, TicketPolicy, TaskPolicy, etc.) control access to every resource.',
                            ],
                            [
                                'head' => 'File validation',
                                'body' =>
                                    'Uploaded survey documents are validated for file type and stored in a protected server directory.',
                            ],
                        ],
                    ],
                    [
                        'num' => '5',
                        'title' => 'Data Retention',
                        'intro' =>
                            'We retain your account and operational data for as long as your account is active. Records such as leads, tickets, and activity logs use soft deletes, meaning data is recoverable and not permanently erased immediately. Upon account deletion, your personal data will be permanently removed within 30 days, except where retention is required by law.',
                        'items' => [],
                    ],
                    [
                        'num' => '6',
                        'title' => 'Your Rights',
                        'intro' => 'You have the following rights regarding your data:',
                        'items' => [
                            ['head' => 'Access', 'body' => 'Request a copy of the personal data we hold about you.'],
                            [
                                'head' => 'Correction',
                                'body' => 'Request correction of inaccurate or incomplete personal data.',
                            ],
                            [
                                'head' => 'Deletion',
                                'body' =>
                                    'Request permanent deletion of your account and all associated personal data.',
                            ],
                            [
                                'head' => 'Objection',
                                'body' => 'Object to certain types of processing of your personal data.',
                            ],
                        ],
                    ],
                    [
                        'num' => '7',
                        'title' => "Children's Privacy",
                        'intro' =>
                            'Land Survey CRM is a professional business tool intended for adults (18+) in a workplace context. We do not knowingly collect personal information from children under 18. If we become aware that a child has provided personal information, we will delete it immediately.',
                        'items' => [],
                    ],
                    [
                        'num' => '8',
                        'title' => 'Changes to This Policy',
                        'intro' =>
                            'We may update this Privacy Policy from time to time. When we do, the "Last updated" date at the top of this page will be revised. Continued use of the app after changes constitutes acceptance of the updated policy.',
                        'items' => [],
                    ],
                ];
            @endphp

            @foreach ($sections as $s)
                <div class="bg-white rounded-2xl p-6 sm:p-7 border border-slate-200 hover:border-blue-200 hover:shadow-lg transition-all duration-300">
                    <div class="flex items-center gap-3 mb-4">
                        <span
                            class="w-8 h-8 bg-gradient-to-br from-blue-600 to-cyan-500 text-white rounded-lg flex items-center justify-center font-bold text-sm flex-shrink-0 shadow-md">{{ $s['num'] }}</span>
                        <h2 class="text-lg font-bold text-slate-900">{{ $s['title'] }}</h2>
                    </div>
                    @if ($s['intro'])
                        <p class="text-slate-700 text-base leading-relaxed {{ count($s['items']) ? 'mb-4' : '' }}">
                            {{ $s['intro'] }}</p>
                    @endif
                    @if (count($s['items']))
                        <ul class="space-y-3">
                            @foreach ($s['items'] as $item)
                                <li class="flex items-start gap-3 text-slate-700">
                                    <span class="text-blue-600 font-bold mt-1 flex-shrink-0">•</span>
                                    <span class="text-base">
                                        @if ($item['head'])
                                            <strong class="text-slate-900">{{ $item['head'] }}:</strong>
                                        @endif
                                        {{ $item['body'] }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endforeach

            <div class="bg-gradient-to-br from-blue-600 to-cyan-500 rounded-2xl p-8 text-white shadow-lg">
                <div class="flex items-center gap-2.5 mb-3">
                    <svg class="w-6 h-6 text-white flex-shrink-0" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <h2 class="text-xl font-bold">Questions About Your Privacy?</h2>
                </div>
                <p class="text-blue-100 text-base leading-relaxed mb-6 max-w-xl">
                    If you have concerns about this Privacy Policy or your data, reach out to the Lineout Wala team. 
                    We're here to help and answer any questions.
                </p>
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('landing') }}#contact"
                        class="inline-flex items-center justify-center bg-white text-blue-600 hover:bg-blue-50 font-bold px-6 py-3 rounded-xl text-base transition-all shadow-md">
                        Contact Us
                    </a>
                    <a href="{{ route('delete-account') }}"
                        class="inline-flex items-center justify-center border-2 border-white text-white hover:bg-white hover:text-blue-600 font-bold px-6 py-3 rounded-xl text-base transition-all">
                        Delete Account
                    </a>
                </div>
            </div>

        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="bg-slate-900 text-slate-400 py-10 px-4 border-t border-slate-800">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col sm:flex-row items-center justify-center gap-6 mb-6">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 bg-gradient-to-br from-blue-600 to-cyan-500 rounded-lg flex items-center justify-center flex-shrink-0 shadow-md">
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
                <a href="{{ route('privacy-policy') }}" class="text-blue-400 font-semibold">Privacy Policy</a>
                <a href="{{ route('delete-account') }}" class="hover:text-white transition-colors">Delete Account</a>
            </div>
            <p class="text-slate-600 text-xs text-center">© {{ date('Y') }} Lineout Wala · Land Survey CRM. All rights reserved.</p>
        </div>
    </footer>

</body>

</html>