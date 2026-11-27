@extends('layouts.admin')

@section('title', 'Edit Template: ' . $template->name)
@section('admin_title', 'Edit Template: ' . $template->name)
@section('admin_subtitle', 'টেমপ্লেট স্কিমা এবং স্টাইলিং টোকেন হালনাগাদ করুন')

@section('admin_content')
<div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-sm border border-utsob-gold/20 p-6 sm:p-8 space-y-6">
    <div class="flex items-center justify-between pb-4 border-b border-gray-100">
        <h2 class="text-lg font-bold text-utsob-garnet">Edit Template: {{ $template->name }}</h2>
        <a href="{{ route('admin.templates.index') }}" class="text-xs text-gray-500 hover:text-utsob-garnet">← Back to Templates</a>
    </div>

    <form method="POST" action="{{ route('admin.templates.update', $template) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Template Name *</label>
                <input type="text" name="name" value="{{ old('name', $template->name) }}" required class="w-full text-xs p-2.5 rounded-xl border border-gray-300">
                @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Slug (Unique Identifier) *</label>
                <input type="text" name="slug" value="{{ old('slug', $template->slug) }}" required class="w-full text-xs p-2.5 rounded-xl border border-gray-300 font-mono">
                @error('slug') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Category *</label>
                <select name="category_id" required class="w-full text-xs p-2.5 rounded-xl border border-gray-300 bg-white">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $template->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name_en }} ({{ $category->name_bn }})
                        </option>
                    @endforeach
                </select>
                @error('category_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Version *</label>
                <input type="text" name="version" value="{{ old('version', $template->version) }}" required class="w-full text-xs p-2.5 rounded-xl border border-gray-300 font-mono">
                @error('version') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center pt-6">
                <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-gray-700">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $template->is_active) ? 'checked' : '' }} class="rounded text-utsob-garnet focus:ring-utsob-gold">
                    <span>Active in Public Catalog</span>
                </label>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="2" class="w-full text-xs p-2.5 rounded-xl border border-gray-300">{{ old('description', $template->description) }}</textarea>
            @error('description') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Preview Thumbnail URL</label>
            <input type="text" name="preview_image_url" value="{{ old('preview_image_url', $template->preview_image_url) }}" class="w-full text-xs p-2.5 rounded-xl border border-gray-300 font-mono">
            @error('preview_image_url') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Manifest Schema (JSON) *</label>
            <textarea name="manifest_schema" rows="6" required class="w-full text-xs p-3 rounded-xl border border-gray-300 font-mono bg-gray-50 focus:bg-white">{{ old('manifest_schema', json_encode($template->manifest_schema, JSON_PRETTY_PRINT)) }}</textarea>
            @error('manifest_schema') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Default Theme Tokens (JSON) *</label>
            <textarea name="default_theme" rows="6" required class="w-full text-xs p-3 rounded-xl border border-gray-300 font-mono bg-gray-50 focus:bg-white">{{ old('default_theme', json_encode($template->default_theme, JSON_PRETTY_PRINT)) }}</textarea>
            @error('default_theme') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
            <a href="{{ route('admin.templates.index') }}" class="px-4 py-2 rounded-xl text-xs font-semibold bg-gray-100 hover:bg-gray-200 text-gray-700">Cancel</a>
            <button type="submit" class="px-5 py-2 rounded-xl text-xs font-semibold bg-utsob-garnet text-utsob-gold hover:bg-utsob-garnet-dark shadow-sm">Update Template</button>
        </div>
    </form>
</div>
@endsection
