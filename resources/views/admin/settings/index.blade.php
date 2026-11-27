@extends('layouts.admin')

@section('title', 'Platform Settings')
@section('admin_title', 'Platform Settings & Maintenance')
@section('admin_subtitle', 'সিস্টেম প্যারামিটার কনফিগারেশন, ক্যাশ পরিষ্কারকরণ ও প্ল্যাটফর্ম নিয়ন্ত্রণ')

@section('admin_content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Settings Form (Col 2) -->
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-utsob-gold/20 p-6 sm:p-8 space-y-6">
        <h3 class="text-base font-bold text-utsob-garnet pb-3 border-b border-gray-100">
            Platform Configuration
        </h3>

        <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Platform Brand Name *</label>
                <input type="text" name="platform_name" value="{{ old('platform_name', $settings['platform_name']) }}" required class="w-full text-xs p-2.5 rounded-xl border border-gray-300 focus:ring-1 focus:ring-utsob-gold">
                @error('platform_name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Administrative Alert Email *</label>
                <input type="email" name="admin_notification_email" value="{{ old('admin_notification_email', $settings['admin_notification_email']) }}" required class="w-full text-xs p-2.5 rounded-xl border border-gray-300 font-mono focus:ring-1 focus:ring-utsob-gold">
                @error('admin_notification_email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Default Invitation Expiry (Days) *</label>
                <input type="number" name="default_event_expiry_days" value="{{ old('default_event_expiry_days', $settings['default_event_expiry_days']) }}" min="7" max="365" required class="w-full text-xs p-2.5 rounded-xl border border-gray-300 font-mono focus:ring-1 focus:ring-utsob-gold">
                @error('default_event_expiry_days') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="registration_open" value="1" {{ old('registration_open', $settings['registration_open']) ? 'checked' : '' }} class="w-4 h-4 rounded text-utsob-garnet focus:ring-utsob-gold">
                    <div>
                        <span class="text-xs font-bold text-gray-800 block">Open for Creator Registrations</span>
                        <span class="text-[11px] text-gray-500">When disabled, new registration requests cannot be submitted by prospective hosts.</span>
                    </div>
                </label>
            </div>

            <div class="flex justify-end pt-3">
                <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-semibold bg-utsob-garnet text-utsob-gold hover:bg-utsob-garnet-dark transition shadow-sm">
                    Save Platform Settings
                </button>
            </div>
        </form>
    </div>

    <!-- Maintenance & Operations Card (Col 1) -->
    <div class="space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border border-utsob-gold/20 p-6 space-y-4">
            <h3 class="text-sm font-bold text-utsob-garnet pb-2 border-b border-gray-100 flex items-center gap-2">
                <span>🧹</span> Cache Maintenance
            </h3>
            <p class="text-xs text-gray-600 leading-relaxed">
                Clears the compiled application cache, rendered view fragments, and warmed event caches across MariaDB/SQLite.
            </p>
            <form method="POST" action="{{ route('admin.settings.clear-cache') }}">
                @csrf
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl text-xs font-semibold bg-amber-600 hover:bg-amber-700 text-white transition shadow-sm">
                    Clear Application Cache
                </button>
            </form>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-utsob-gold/20 p-6 space-y-3">
            <h3 class="text-sm font-bold text-utsob-garnet pb-2 border-b border-gray-100 flex items-center gap-2">
                <span>🛡️</span> Security & Compliance
            </h3>
            <div class="text-xs text-gray-600 space-y-2">
                <div class="flex items-center justify-between">
                    <span>MFA Requirement:</span>
                    <span class="font-mono text-emerald-700 font-bold">Enforced (TOTP)</span>
                </div>
                <div class="flex items-center justify-between">
                    <span>Rate Limiting:</span>
                    <span class="font-mono text-gray-800">throttle:5,1</span>
                </div>
                <div class="flex items-center justify-between">
                    <span>Audit Log Integrity:</span>
                    <span class="font-mono text-emerald-700 font-bold">Immutable Append-Only</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
