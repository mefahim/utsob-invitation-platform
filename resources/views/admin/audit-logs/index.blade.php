@extends('layouts.admin')

@section('title', 'Audit Logs')
@section('admin_title', 'System Audit Trail & Security Logs')
@section('admin_subtitle', 'প্ল্যাটফর্মের সকল প্রশাসনিক ও নিরাপত্তা সংক্রান্ত অপরিবর্তনীয় অডিট লগ')

@section('admin_content')
<div class="space-y-6">
    <!-- Filter Bar Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-utsob-gold/20 p-5">
        <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3 text-xs">
            <!-- Action Filter -->
            <div>
                <label class="block text-[11px] font-semibold text-gray-600 mb-1">Action Type</label>
                <select name="action" class="w-full p-2 rounded-xl border border-gray-300 bg-white">
                    <option value="">All Actions</option>
                    @foreach($distinctActions as $act)
                        <option value="{{ $act }}" {{ $selectedAction === $act ? 'selected' : '' }}>{{ $act }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Admin Filter -->
            <div>
                <label class="block text-[11px] font-semibold text-gray-600 mb-1">Admin / User</label>
                <select name="user_id" class="w-full p-2 rounded-xl border border-gray-300 bg-white">
                    <option value="">All Users</option>
                    @foreach($adminUsers as $admin)
                        <option value="{{ $admin->id }}" {{ $selectedUserId == $admin->id ? 'selected' : '' }}>
                            {{ $admin->name }} ({{ $admin->role }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Date From -->
            <div>
                <label class="block text-[11px] font-semibold text-gray-600 mb-1">Date From</label>
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="w-full p-2 rounded-xl border border-gray-300">
            </div>

            <!-- Date To -->
            <div>
                <label class="block text-[11px] font-semibold text-gray-600 mb-1">Date To</label>
                <input type="date" name="date_to" value="{{ $dateTo }}" class="w-full p-2 rounded-xl border border-gray-300">
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-end gap-2">
                <button type="submit" class="w-full py-2 px-3 rounded-xl font-semibold bg-utsob-garnet text-utsob-gold hover:bg-utsob-garnet-dark transition">
                    Filter Logs
                </button>
                @if($selectedAction || $selectedUserId || $dateFrom || $dateTo)
                    <a href="{{ route('admin.audit-logs.index') }}" class="p-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600" title="Reset Filters">
                        ✕
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Audit Logs Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-utsob-gold/20 overflow-hidden">
        @if($logs->isEmpty())
            <div class="p-12 text-center text-xs text-gray-400">
                No audit records found matching your filters.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse font-mono">
                    <thead>
                        <tr class="bg-utsob-cream/60 border-b border-utsob-gold/20 text-utsob-noir/70 uppercase tracking-wider font-semibold">
                            <th class="p-3.5">Timestamp</th>
                            <th class="p-3.5">Action</th>
                            <th class="p-3.5">Admin / Subject</th>
                            <th class="p-3.5">Target</th>
                            <th class="p-3.5">IP & Client</th>
                            <th class="p-3.5 text-right">Details</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($logs as $log)
                            <tr class="hover:bg-utsob-cream/20 transition">
                                <td class="p-3.5 whitespace-nowrap text-gray-500 text-[11px]">
                                    {{ $log->created_at->format('Y-m-d H:i:s') }}
                                </td>
                                <td class="p-3.5">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                        @if(str_contains($log->action, 'approved') || str_contains($log->action, 'restored')) bg-emerald-100 text-emerald-800
                                        @elseif(str_contains($log->action, 'suspended') || str_contains($log->action, 'failed') || str_contains($log->action, 'rejected')) bg-red-100 text-red-800
                                        @elseif(str_contains($log->action, 'mfa')) bg-blue-100 text-blue-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td class="p-3.5">
                                    <div class="font-semibold font-body text-utsob-noir text-xs">{{ $log->user?->name ?? 'System' }}</div>
                                    <div class="text-[10px] text-gray-400">{{ $log->user?->email }}</div>
                                </td>
                                <td class="p-3.5 text-[11px]">
                                    @if($log->target_type)
                                        <span class="text-gray-700">{{ class_basename($log->target_type) }} #{{ $log->target_id }}</span>
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>
                                <td class="p-3.5 text-[10px] text-gray-400">
                                    <div>{{ $log->ip_address ?? '—' }}</div>
                                </td>
                                <td class="p-3.5 text-right">
                                    <!-- Alpine Diff Modal -->
                                    <div x-data="{ open: false }" class="inline-block">
                                        <button @click="open = true" type="button" class="px-2 py-1 rounded bg-gray-100 hover:bg-gray-200 text-gray-700 text-[10px] font-semibold">
                                            View Diff
                                        </button>

                                        <!-- Diff Modal -->
                                        <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm text-left">
                                            <div @click.away="open = false" class="bg-white rounded-2xl p-6 max-w-lg w-full shadow-2xl space-y-3 font-mono">
                                                <h4 class="text-xs font-bold text-utsob-garnet uppercase">Log Entry #{{ $log->id }}: {{ $log->action }}</h4>
                                                <div class="text-[11px] text-gray-500">
                                                    Timestamp: {{ $log->created_at }} | IP: {{ $log->ip_address }}
                                                </div>

                                                @if($log->old_values)
                                                    <div>
                                                        <span class="text-[10px] font-bold text-red-700 block uppercase">Old Values:</span>
                                                        <pre class="p-2 bg-red-50 text-red-900 rounded-lg text-[10px] overflow-x-auto">{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                                    </div>
                                                @endif

                                                @if($log->new_values)
                                                    <div>
                                                        <span class="text-[10px] font-bold text-emerald-700 block uppercase">New Values:</span>
                                                        <pre class="p-2 bg-emerald-50 text-emerald-900 rounded-lg text-[10px] overflow-x-auto">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                                    </div>
                                                @endif

                                                <div class="flex justify-end pt-2">
                                                    <button @click="open = false" type="button" class="px-3 py-1 rounded bg-gray-200 hover:bg-gray-300 text-gray-800 text-xs">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-4 border-t border-gray-100">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
