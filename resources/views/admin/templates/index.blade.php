@extends('layouts.admin')

@section('title', 'Template Management')
@section('admin_title', 'Template Catalog & Manifest Engine')
@section('admin_subtitle', 'উৎসবের সকল ডিজিটাল কার্ড টেমপ্লেট পরিচালনা, স্কিমা কনফিগারেশন ও অ্যাক্টিভেশন')

@section('admin_content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <span class="text-xs font-semibold text-gray-500 uppercase font-mono">Available Templates: {{ $templates->total() }}</span>
        </div>
        <a href="{{ route('admin.templates.create') }}" class="px-4 py-2 rounded-xl text-xs font-semibold bg-utsob-garnet text-utsob-gold hover:bg-utsob-garnet-dark transition shadow-sm">
            + New Template
        </a>
    </div>

    <!-- Templates Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-utsob-gold/20 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-utsob-cream/60 border-b border-utsob-gold/20 text-utsob-noir/70 uppercase tracking-wider font-semibold">
                        <th class="p-4">Template</th>
                        <th class="p-4">Category</th>
                        <th class="p-4">Version</th>
                        <th class="p-4">Events Created</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($templates as $template)
                        <tr class="hover:bg-utsob-cream/20 transition">
                            <td class="p-4">
                                <div class="font-semibold text-utsob-noir text-sm">{{ $template->name }}</div>
                                <div class="text-gray-400 font-mono text-[11px]">{{ $template->slug }}</div>
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-gray-100 text-gray-800">
                                    {{ $template->category?->name_en ?? 'Unassigned' }}
                                </span>
                            </td>
                            <td class="p-4 font-mono font-semibold text-gray-600">
                                v{{ $template->version }}
                            </td>
                            <td class="p-4 font-mono text-xs">
                                {{ $template->events_count }} events
                            </td>
                            <td class="p-4">
                                <form method="POST" action="{{ route('admin.templates.toggle', $template) }}">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold transition
                                        {{ $template->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                                        {{ $template->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>
                            <td class="p-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('templates.preview', $template->slug) }}" target="_blank" class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-gray-100 hover:bg-gray-200 text-gray-700 transition">
                                        Preview
                                    </a>
                                    <a href="{{ route('admin.templates.edit', $template) }}" class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 transition">
                                        Edit
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-12 text-center text-xs text-gray-400">
                                No templates registered in database.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $templates->links() }}
        </div>
    </div>
</div>
@endsection
