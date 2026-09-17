@extends('layouts.app')

@section('title', 'Server Error')
@section('page-title', '500 - Internal Server Error')

@section('content')
<div class="flex flex-col items-center justify-center min-h-[60vh]">
    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 p-12 text-center max-w-lg">
        <div class="text-8xl font-bold text-red-700 mb-4">500</div>
        <h1 class="text-2xl font-bold text-slate-900 mb-4">Internal Server Error</h1>
        <p class="text-slate-600 mb-8">Something went wrong on our end. Please try again later.</p>
        <a href="{{ route('dashboard') }}" class="px-8 py-3 bg-primary-600 text-white rounded-xl hover:bg-primary-700 transition-all font-medium shadow-md">
            Go to Dashboard
        </a>
    </div>
</div>
@endsection
