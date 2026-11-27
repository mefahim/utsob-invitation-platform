@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('admin_title', 'Governance Overview & KPIs')
@section('admin_subtitle', 'প্ল্যাটফর্মের সার্বিক পরিসংখ্যান, সিস্টেম স্বাস্থ্য ও সাম্প্রতিক প্রশাসনিক কার্যক্রম')

@section('admin_content')
<div class="space-y-8">
    <!-- KPI Metric Cards Grid -->
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
        <!-- Total Users -->
        <div class="p-5 bg-white rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
            <div class="flex items-center justify-between text-gray-500 mb-2">
                <span class="text-xs font-semibold uppercase tracking-wider">Total Users</span>
                <span class="text-base">👥</span>
            </div>
            <div class="text-2xl font-bold font-mono text-utsob-noir">{{ number_format($kpis['total_users']) }}</div>
            <div class="text-[11px] text-gray-400 mt-1">All registered accounts</div>
        </div>

        <!-- Pending Review -->
        <a href="{{ route('admin.registrations.index', ['status' => 'pending']) }}"
           class="p-5 bg-amber-50/70 hover:bg-amber-100/60 transition rounded-2xl shadow-sm border border-amber-200 flex flex-col justify-between group">
            <div class="flex items-center justify-between text-amber-700 mb-2">
                <span class="text-xs font-semibold uppercase tracking-wider">Pending Review</span>
                <span class="text-base animate-pulse">⏳</span>
            </div>
            <div class="text-2xl font-bold font-mono text-amber-900 group-hover:scale-105 transition-transform">{{ number_format($kpis['pending_users']) }}</div>
            <div class="text-[11px] text-amber-700 font-medium mt-1">Awaiting approval →</div>
        </a>

        <!-- Approved Creators -->
        <a href="{{ route('admin.users.index', ['status' => 'approved']) }}"
           class="p-5 bg-emerald-50/70 hover:bg-emerald-100/60 transition rounded-2xl shadow-sm border border-emerald-200 flex flex-col justify-between group">
            <div class="flex items-center justify-between text-emerald-700 mb-2">
                <span class="text-xs font-semibold uppercase tracking-wider">Approved</span>
                <span class="text-base">✨</span>
            </div>
            <div class="text-2xl font-bold font-mono text-emerald-900 group-hover:scale-105 transition-transform">{{ number_format($kpis['approved_users']) }}</div>
            <div class="text-[11px] text-emerald-700 font-medium mt-1">Active creators</div>
        </a>

        <!-- Published Celebrations -->
        <a href="{{ route('admin.events.index', ['status' => 'published']) }}"
           class="p-5 bg-utsob-cream/70 hover:bg-utsob-cream transition rounded-2xl shadow-sm border border-utsob-gold/30 flex flex-col justify-between group">
            <div class="flex items-center justify-between text-utsob-garnet mb-2">
                <span class="text-xs font-semibold uppercase tracking-wider">Published</span>
                <span class="text-base">💌</span>
            </div>
            <div class="text-2xl font-bold font-mono text-utsob-garnet group-hover:scale-105 transition-transform">{{ number_format($kpis['published_events']) }}</div>
            <div class="text-[11px] text-utsob-garnet font-medium mt-1">Active microsites</div>
        </a>

        <!-- Total RSVPs -->
        <div class="p-5 bg-white rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
            <div class="flex items-center justify-between text-gray-500 mb-2">
                <span class="text-xs font-semibold uppercase tracking-wider">Total RSVPs</span>
                <span class="text-base">🎟️</span>
            </div>
            <div class="text-2xl font-bold font-mono text-utsob-noir">{{ number_format($kpis['total_rsvps']) }}</div>
            <div class="text-[11px] text-gray-400 mt-1">{{ number_format($kpis['total_wishes']) }} guestbook wishes</div>
        </div>
    </div>

    <!-- System Health Banner -->
    <div class="p-5 bg-white rounded-2xl shadow-sm border border-gray-100 space-y-3">
        <div class="flex items-center justify-between border-b border-gray-100 pb-2">
            <h3 class="text-xs font-semibold text-utsob-garnet uppercase tracking-wider flex items-center gap-2">
                <span>🖥️</span> System Infrastructure & Health
            </h3>
            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-mono font-semibold bg-emerald-100 text-emerald-800">
                Operational
            </span>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 text-xs">
            <div class="p-2.5 rounded-xl bg-gray-50 border border-gray-100">
                <span class="text-[10px] text-gray-400 block uppercase font-mono">PHP Runtime</span>
                <span class="font-mono font-semibold text-utsob-noir">{{ $systemHealth['php_version'] }}</span>
            </div>
            <div class="p-2.5 rounded-xl bg-gray-50 border border-gray-100">
                <span class="text-[10px] text-gray-400 block uppercase font-mono">Laravel Framework</span>
                <span class="font-mono font-semibold text-utsob-noir">v{{ $systemHealth['laravel_version'] }}</span>
            </div>
            <div class="p-2.5 rounded-xl bg-gray-50 border border-gray-100">
                <span class="text-[10px] text-gray-400 block uppercase font-mono">Database Driver</span>
                <span class="font-mono font-semibold text-utsob-noir uppercase">{{ $systemHealth['database_driver'] }}</span>
            </div>
            <div class="p-2.5 rounded-xl bg-gray-50 border border-gray-100">
                <span class="text-[10px] text-gray-400 block uppercase font-mono">Session Driver</span>
                <span class="font-mono font-semibold text-utsob-noir uppercase">{{ $systemHealth['session_driver'] }}</span>
            </div>
            <div class="p-2.5 rounded-xl bg-gray-50 border border-gray-100">
                <span class="text-[10px] text-gray-400 block uppercase font-mono">Cache Driver</span>
                <span class="font-mono font-semibold text-utsob-noir uppercase">{{ $systemHealth['cache_driver'] }}</span>
            </div>
            <div class="p-2.5 rounded-xl bg-gray-50 border border-gray-100">
                <span class="text-[10px] text-gray-400 block uppercase font-mono">Environment</span>
                <span class="font-mono font-semibold text-utsob-noir uppercase">{{ $systemHealth['environment'] }}</span>
            </div>
        </div>
    </div>

    <!-- Split View: Recent Pending Requests & Recent Audit Logs -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Pending Applications -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <h3 class="text-sm font-semibold text-utsob-garnet flex items-center gap-2">
                    <span>⏳</span> Pending Registrations Awaiting Review
                </h3>
                <a href="{{ route('admin.registrations.index') }}" class="text-xs text-utsob-garnet font-medium hover:underline">
                    View All ({{ $kpis['pending_users'] }}) →
                </a>
            </div>

            @if($recentPending->isEmpty())
                <div class="p-8 text-center text-xs text-gray-400">
                    No pending registration requests in the queue. All caught up! 🎉
                </div>
            @else
                <div class="divide-y divide-gray-100">
                    @foreach($recentPending as $user)
                        <div class="py-3 flex items-center justify-between gap-4">
                            <div class="space-y-0.5 min-w-0">
                                <div class="font-semibold text-xs text-utsob-noir truncate">{{ $user->name }}</div>
                                <div class="text-[11px] text-gray-400 font-mono truncate">{{ $user->email }}</div>
                            </div>
                            <div class="flex items-center gap-2">
                                <form method="POST" action="{{ route('admin.registrations.approve', $user) }}">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm transition">
                                        Approve
                                    </button>
                                </form>
                                <a href="{{ route('admin.registrations.index', ['status' => 'pending']) }}" class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-gray-100 hover:bg-gray-200 text-gray-700 transition">
                                    Review
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Recent Audit Activities -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <h3 class="text-sm font-semibold text-utsob-garnet flex items-center gap-2">
                    <span>📜</span> Recent Administrative Audit Logs
                </h3>
                <a href="{{ route('admin.audit-logs.index') }}" class="text-xs text-utsob-garnet font-medium hover:underline">
                    View Full Audit Trail →
                </a>
            </div>

            @if($recentAuditLogs->isEmpty())
                <div class="p-8 text-center text-xs text-gray-400">
                    No audit records logged yet.
                </div>
            @else
                <div class="divide-y divide-gray-100 font-mono text-[11px]">
                    @foreach($recentAuditLogs as $log)
                        <div class="py-2.5 flex items-center justify-between gap-2">
                            <div class="min-w-0 flex items-center gap-2">
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold uppercase
                                    @if(str_contains($log->action, 'approved')) bg-emerald-100 text-emerald-800
                                    @elseif(str_contains($log->action, 'suspended') || str_contains($log->action, 'failed')) bg-red-100 text-red-800
                                    @elseif(str_contains($log->action, 'mfa')) bg-blue-100 text-blue-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ $log->action }}
                                </span>
                                <span class="text-gray-600 truncate">{{ $log->user?->name ?? 'System' }}</span>
                            </div>
                            <span class="text-gray-400 text-[10px] whitespace-nowrap">{{ $log->created_at->diffForHumans() }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
