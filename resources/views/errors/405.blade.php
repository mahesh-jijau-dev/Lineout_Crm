@extends('layouts.app')

@section('title', 'Method Not Allowed')
@section('page-title', '405 - Method Not Allowed')

@section('content')
<div class="flex flex-col items-center justify-center min-h-[60vh]">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 p-12 text-center max-w-lg">
        <div class="text-8xl font-bold text-orange-500 mb-4">405</div>
        <h1 class="text-2xl font-bold text-slate-900 mb-4">Method Not Allowed</h1>
        <p class="text-slate-600 mb-8">This HTTP method is not allowed for this page.</p>
        <a href="{{ route('dashboard') }}" class="px-8 py-3 bg-primary-600 text-white rounded-xl hover:bg-primary-700 transition-all font-medium shadow-md">
            Go to Dashboard
        </a>
    </div>
</div>
@endsection
