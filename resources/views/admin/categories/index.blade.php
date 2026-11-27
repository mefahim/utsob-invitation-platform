@extends('layouts.admin')

@section('title', 'Category Management')
@section('admin_title', 'Celebration Categories')
@section('admin_subtitle', 'উৎসব ও উদযাপনের ধরণ, ক্রমানুসার ও বহুভাষিক লেবেল ব্যবস্থাপনা')

@section('admin_content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Categories List Table (Col 2) -->
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-utsob-gold/20 overflow-hidden">
        <div class="p-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-xs font-semibold text-utsob-garnet uppercase tracking-wider font-mono">Existing Categories</h3>
            <span class="text-xs text-gray-500 font-mono">{{ $categories->count() }} categories</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-utsob-cream/60 border-b border-utsob-gold/20 text-utsob-noir/70 uppercase tracking-wider font-semibold">
                        <th class="p-3.5">Order</th>
                        <th class="p-3.5">Category Name</th>
                        <th class="p-3.5">Slug</th>
                        <th class="p-3.5">Templates</th>
                        <th class="p-3.5">Status</th>
                        <th class="p-3.5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($categories as $category)
                        <tr class="hover:bg-utsob-cream/20 transition">
                            <td class="p-3.5 font-mono font-bold text-gray-500">
                                #{{ $category->display_order }}
                            </td>
                            <td class="p-3.5">
                                <div class="font-semibold text-utsob-noir">{{ $category->name_en }}</div>
                                <div class="text-utsob-gold font-serif text-[11px]">{{ $category->name_bn }}</div>
                            </td>
                            <td class="p-3.5 font-mono text-gray-500 text-[11px]">
                                {{ $category->slug }}
                            </td>
                            <td class="p-3.5 font-mono text-xs">
                                {{ $category->templates_count }} templates
                            </td>
                            <td class="p-3.5">
                                <form method="POST" action="{{ route('admin.categories.toggle', $category) }}">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold transition
                                        {{ $category->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                                        {{ $category->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>
                            <td class="p-3.5 text-right">
                                <!-- Alpine Edit Toggle Modal -->
                                <div x-data="{ open: false }" class="inline-block">
                                    <button @click="open = true" type="button" class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-gray-100 hover:bg-gray-200 text-gray-700">
                                        Edit
                                    </button>

                                    <!-- Edit Modal -->
                                    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm text-left">
                                        <div @click.away="open = false" class="bg-white rounded-2xl p-6 max-w-md w-full shadow-2xl space-y-4">
                                            <h4 class="text-sm font-bold text-utsob-garnet">Edit Category: {{ $category->name_en }}</h4>
                                            <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="space-y-3">
                                                @csrf
                                                @method('PUT')
                                                <div class="grid grid-cols-2 gap-2">
                                                    <div>
                                                        <label class="block text-[11px] font-semibold text-gray-700 mb-1">Name (English) *</label>
                                                        <input type="text" name="name_en" value="{{ $category->name_en }}" required class="w-full text-xs p-2 rounded-xl border border-gray-300">
                                                    </div>
                                                    <div>
                                                        <label class="block text-[11px] font-semibold text-gray-700 mb-1">Name (বাংলা) *</label>
                                                        <input type="text" name="name_bn" value="{{ $category->name_bn }}" required class="w-full text-xs p-2 rounded-xl border border-gray-300">
                                                    </div>
                                                </div>
                                                <div class="grid grid-cols-2 gap-2">
                                                    <div>
                                                        <label class="block text-[11px] font-semibold text-gray-700 mb-1">Slug *</label>
                                                        <input type="text" name="slug" value="{{ $category->slug }}" required class="w-full text-xs p-2 rounded-xl border border-gray-300 font-mono">
                                                    </div>
                                                    <div>
                                                        <label class="block text-[11px] font-semibold text-gray-700 mb-1">Display Order *</label>
                                                        <input type="number" name="display_order" value="{{ $category->display_order }}" required class="w-full text-xs p-2 rounded-xl border border-gray-300">
                                                    </div>
                                                </div>
                                                <div>
                                                    <label class="block text-[11px] font-semibold text-gray-700 mb-1">Icon Name</label>
                                                    <input type="text" name="icon_name" value="{{ $category->icon_name }}" class="w-full text-xs p-2 rounded-xl border border-gray-300 font-mono">
                                                </div>
                                                <div class="flex items-center gap-2 pt-1">
                                                    <input type="checkbox" name="is_active" value="1" {{ $category->is_active ? 'checked' : '' }} class="rounded text-utsob-garnet">
                                                    <span class="text-xs text-gray-700">Active</span>
                                                </div>
                                                <div class="flex justify-end gap-2 pt-3">
                                                    <button @click="open = false" type="button" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-gray-100 hover:bg-gray-200 text-gray-700">Cancel</button>
                                                    <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-utsob-garnet text-utsob-gold">Save Changes</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-xs text-gray-400">No categories found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Create Category Card (Col 1) -->
    <div class="bg-white rounded-2xl shadow-sm border border-utsob-gold/20 p-6 space-y-4">
        <h3 class="text-sm font-bold text-utsob-garnet pb-2 border-b border-gray-100 flex items-center gap-2">
            <span>+</span> Add New Category
        </h3>

        <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Category Name (English) *</label>
                <input type="text" name="name_en" value="{{ old('name_en') }}" required placeholder="e.g. Traditional Weddings" class="w-full text-xs p-2.5 rounded-xl border border-gray-300 focus:ring-1 focus:ring-utsob-gold">
                @error('name_en') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Category Name (বাংলা) *</label>
                <input type="text" name="name_bn" value="{{ old('name_bn') }}" required placeholder="e.g. ঐতিহ্যবাহী শুভ বিবাহ" class="w-full text-xs p-2.5 rounded-xl border border-gray-300 focus:ring-1 focus:ring-utsob-gold">
                @error('name_bn') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Slug (URL identifier) *</label>
                <input type="text" name="slug" value="{{ old('slug') }}" required placeholder="e.g. traditional-weddings" class="w-full text-xs p-2.5 rounded-xl border border-gray-300 font-mono focus:ring-1 focus:ring-utsob-gold">
                @error('slug') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Display Order *</label>
                    <input type="number" name="display_order" value="{{ old('display_order', 1) }}" required class="w-full text-xs p-2.5 rounded-xl border border-gray-300">
                    @error('display_order') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Icon Name</label>
                    <input type="text" name="icon_name" value="{{ old('icon_name', 'sparkles') }}" class="w-full text-xs p-2.5 rounded-xl border border-gray-300 font-mono">
                    @error('icon_name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center gap-2 pt-1">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded text-utsob-garnet focus:ring-utsob-gold">
                <span class="text-xs font-semibold text-gray-700">Active in Category Explorer</span>
            </div>

            <button type="submit" class="w-full py-2.5 px-4 rounded-xl text-xs font-semibold bg-utsob-garnet text-utsob-gold hover:bg-utsob-garnet-dark transition shadow-sm">
                Create Category
            </button>
        </form>
    </div>
</div>
@endsection
