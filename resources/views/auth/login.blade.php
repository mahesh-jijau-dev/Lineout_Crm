@extends('layouts.app')
@section('title', 'Login')

@section('content')
<div class="fixed inset-0 flex items-center justify-center bg-slate-100 p-4">
    <div class="w-full max-w-4xl flex rounded-2xl overflow-hidden border border-slate-200 shadow-sm">

        {{-- Left brand panel --}}
        <div class="hidden sm:flex w-72 flex-shrink-0 bg-[#1C1440] p-12 flex-col justify-between">
            <div>
                <div class="flex items-center gap-2 mb-5">
                    <div class="flex gap-1 items-center">
                        <div class="w-2.5 h-2.5 bg-violet-500 rounded-full"></div>
                        <div class="w-2 h-2 bg-violet-400 rounded-full opacity-60"></div>
                    </div>
                    <span class="text-white font-medium text-base tracking-tight">Lineout</span>
                </div>
                <p class="text-white/40 text-sm leading-relaxed">Lineout Wala — Perfect lineout, perfect construction.</p>
            </div>
            <span class="text-white/20 text-xs">© 2026 Lineout</span>
        </div>

        {{-- Right form panel --}}
        <div class="flex-1 bg-white px-10 sm:px-16 py-14 flex flex-col justify-center">

            {{-- Mobile brand --}}
            <div class="flex sm:hidden items-center gap-2 mb-8">
                <div class="flex gap-1 items-center">
                    <div class="w-2.5 h-2.5 bg-violet-500 rounded-full"></div>
                    <div class="w-2 h-2 bg-violet-400 rounded-full opacity-60"></div>
                </div>
                <span class="text-slate-800 font-medium text-sm tracking-tight">Lineout</span>
            </div>

            <div class="mb-10">
                <h1 class="text-2xl font-medium text-slate-900 mb-1.5">Sign in</h1>
                <p class="text-sm text-slate-500">Access your SurveyCRM dashboard</p>
            </div>

            <form method="POST" action="{{ route('login.submit') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-medium text-slate-500 mb-2 tracking-wide uppercase">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        placeholder="you@lineout.io"
                        class="w-full px-4 py-3 text-sm border border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                    @error('email')
                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label
                        class="block text-xs font-medium text-slate-500 mb-2 tracking-wide uppercase">Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="password" required placeholder="••••••••"
                            class="w-full px-4 py-3 pr-11 text-sm border border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/20 focus:border-violet-500 transition-all">
                        <button type="button" id="togglePassword" tabindex="-1"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 transition-colors">
                            {{-- eye (shown when password is hidden) --}}
                            <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7Z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            {{-- eye-off (shown when password is visible) --}}
                            <svg id="eyeOffIcon" class="hidden" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24" />
                                <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 11 7 11 7a13.16 13.16 0 0 1-1.67 2.68" />
                                <path d="M6.61 6.61A13.526 13.526 0 0 0 1 12s4 7 11 7a9.74 9.74 0 0 0 5.39-1.61" />
                                <path d="M2 2l20 20" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 accent-violet-600">
                        <span class="text-sm text-slate-500">Remember me</span>
                    </label>
                    <a href="#" class="text-sm text-violet-600 hover:text-violet-700">Forgot password?</a>
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full py-3 bg-[#1C1440] hover:bg-[#2a1d5e] text-white text-sm font-medium rounded-xl transition-colors">
                        Sign in
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
    (function() {
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        const eyeOffIcon = document.getElementById('eyeOffIcon');

        toggleBtn.addEventListener('click', function() {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            eyeIcon.classList.toggle('hidden', isHidden);
            eyeOffIcon.classList.toggle('hidden', !isHidden);
        });
    })();
</script>
@endsection