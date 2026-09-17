@extends('layouts.app')

@section('title', 'Employees')
@section('page-title', 'Employee Management')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">

    {{-- Header --}}
    <div class="max-w-7xl mx-auto mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-sm text-slate-500 mb-1">
                    <i class="fa-solid fa-users w-4"></i>
                    <span class="text-slate-700 font-medium">Employees</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Employee Management</h1>
                <p class="text-slate-500 mt-1 text-sm sm:text-base">View, search and manage your team.</p>
            </div>
            <a href="{{ route('employees.create') }}"
                class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 active:bg-indigo-800 transition-all text-sm font-semibold shadow-md hover:shadow-lg self-start sm:self-auto">
                <i class="fa-solid fa-plus"></i>
                New Employee
            </a>
        </div>
    </div>

    <div class="max-w-7xl mx-auto space-y-6">

        {{-- Filter Card --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 bg-gradient-to-r from-indigo-600 to-blue-600">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-filter text-white text-sm"></i>
                    </div>
                    <h2 class="text-sm font-semibold text-white">Search &amp; Filter</h2>
                </div>
            </div>
            <form method="GET" action="{{ route('employees.index') }}" class="p-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                <div class="sm:col-span-2 relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <i class="fa-solid fa-magnifying-glass text-slate-400 text-sm"></i>
                    </div>
                    <input type="text" name="search" placeholder="Search employee code, name..."
                        value="{{ request('search') }}"
                        class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800">
                </div>
                <div class="relative">
                    <select name="status"
                        class="w-full pl-4 pr-10 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                        <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button type="submit"
                        class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-all font-medium text-sm shadow-sm">
                        <i class="fa-solid fa-filter"></i> Filter
                    </button>
                    <a href="{{ route('employees.index') }}"
                        class="inline-flex items-center justify-center gap-2 px-4 py-3 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                </div>
            </form>
        </div>

        {{-- Desktop Table View --}}
        <div class="hidden lg:block bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Employee Code</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Name</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Designation</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Mobile</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Joining Date</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Status</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($employees as $employee)
                        <tr class="hover:bg-slate-50 transition-all">
                            <td class="px-6 py-4 font-medium text-slate-900 whitespace-nowrap">{{ $employee->employee_code }}</td>
                            <td class="px-6 py-4 text-slate-900 min-w-[150px]">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-xs font-semibold flex-shrink-0">
                                        {{ strtoupper(substr($employee->name, 0, 1)) }}
                                    </div>
                                    {{ $employee->name }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-slate-900 whitespace-nowrap">{{ $employee->designation }}</td>
                            <td class="px-6 py-4 text-slate-900 whitespace-nowrap">
                                <i class="fa-solid fa-phone text-slate-400 text-xs mr-1"></i>{{ $employee->mobile }}
                            </td>
                            <td class="px-6 py-4 text-slate-900 whitespace-nowrap">{{ $employee->joining_date?->format('d M Y') ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold
                                        {{ $employee->status == 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $employee->status == 'active' ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                                    {{ ucfirst($employee->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap space-x-3">
                                <a href="{{ route('employees.show', $employee) }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                                    <i class="fa-solid fa-eye mr-1"></i>View
                                </a>
                                @can('update', $employee)
                                <a href="{{ route('employees.edit', $employee) }}" class="text-emerald-600 hover:text-emerald-800 font-medium">
                                    <i class="fa-solid fa-pen mr-1"></i>Edit
                                </a>
                                @endcan
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                                <i class="fa-solid fa-user-slash text-3xl text-slate-300 mb-3 block"></i>
                                No employees found
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Mobile Card View --}}
        <div class="lg:hidden space-y-4">
            @forelse($employees as $employee)
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-11 h-11 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-sm font-semibold flex-shrink-0">
                            {{ strtoupper(substr($employee->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-lg font-semibold text-slate-900 truncate">{{ $employee->name }}</h3>
                            <p class="text-sm text-slate-500 mt-0.5">{{ $employee->employee_code }}</p>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold flex-shrink-0
                            {{ $employee->status == 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $employee->status == 'active' ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                        {{ ucfirst($employee->status) }}
                    </span>
                </div>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-briefcase text-slate-400 w-4 flex-shrink-0"></i>
                        <span class="text-slate-700 truncate">{{ $employee->designation }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-phone text-slate-400 w-4 flex-shrink-0"></i>
                        <span class="text-slate-700">{{ $employee->mobile }}</span>
                    </div>
                    @if($employee->joining_date)
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-calendar-days text-slate-400 w-4 flex-shrink-0"></i>
                        <span class="text-slate-700">Joined: {{ $employee->joining_date->format('d M Y') }}</span>
                    </div>
                    @endif
                </div>
                <div class="flex items-center gap-2 pt-4 mt-4 border-t border-slate-200">
                    <a href="{{ route('employees.show', $employee) }}"
                        class="flex-1 inline-flex items-center justify-center gap-2 px-3 py-2 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-100 transition-all font-medium text-sm">
                        <i class="fa-solid fa-eye"></i> View
                    </a>
                    @can('update', $employee)
                    <a href="{{ route('employees.edit', $employee) }}"
                        class="flex-1 inline-flex items-center justify-center gap-2 px-3 py-2 bg-emerald-50 text-emerald-600 rounded-xl hover:bg-emerald-100 transition-all font-medium text-sm">
                        <i class="fa-solid fa-pen"></i> Edit
                    </a>
                    @endcan
                </div>
            </div>
            @empty
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-10 text-center">
                <i class="fa-solid fa-user-slash text-4xl text-slate-300 mb-3 block"></i>
                <p class="text-lg font-semibold text-slate-700">No employees found</p>
            </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($employees->hasPages())
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4">
            {{ $employees->appends(request()->query())->links() }}
        </div>
        @endif

    </div>
</div>
@endsection