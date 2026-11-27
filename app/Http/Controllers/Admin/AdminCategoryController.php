<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminCategoryController extends Controller
{
    /**
     * Display a listing of celebration categories.
     */
    public function index(): View
    {
        $categories = Category::withCount('templates')
            ->orderBy('display_order')
            ->get();

        return view('admin.categories.index', [
            'categories' => $categories,
        ]);
    }

    /**
     * Store a newly created category.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'slug' => ['required', 'string', 'max:50', 'unique:categories,slug'],
            'name_en' => ['required', 'string', 'max:100'],
            'name_bn' => ['required', 'string', 'max:100'],
            'description_en' => ['nullable', 'string', 'max:255'],
            'description_bn' => ['nullable', 'string', 'max:255'],
            'icon_name' => ['nullable', 'string', 'max:50'],
            'display_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $category = Category::create([
            'slug' => $validated['slug'],
            'name_en' => $validated['name_en'],
            'name_bn' => $validated['name_bn'],
            'description_en' => $validated['description_en'] ?? null,
            'description_bn' => $validated['description_bn'] ?? null,
            'icon_name' => $validated['icon_name'] ?? 'sparkles',
            'display_order' => $validated['display_order'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        AuditLog::record(
            action: 'category.created',
            userId: $request->user()->id,
            target: $category,
            newValues: [
                'name_en' => $category->name_en,
                'name_bn' => $category->name_bn,
                'slug' => $category->slug,
            ],
            ip: $request->ip(),
            userAgent: $request->userAgent()
        );

        return redirect()->route('admin.categories.index')
            ->with('success', "Category '{$category->name_en}' created successfully.");
    }

    /**
     * Update the specified category.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'slug' => ['required', 'string', 'max:50', 'unique:categories,slug,'.$category->id],
            'name_en' => ['required', 'string', 'max:100'],
            'name_bn' => ['required', 'string', 'max:100'],
            'description_en' => ['nullable', 'string', 'max:255'],
            'description_bn' => ['nullable', 'string', 'max:255'],
            'icon_name' => ['nullable', 'string', 'max:50'],
            'display_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $oldValues = [
            'name_en' => $category->name_en,
            'name_bn' => $category->name_bn,
            'slug' => $category->slug,
            'display_order' => $category->display_order,
            'is_active' => $category->is_active,
        ];

        $category->update([
            'slug' => $validated['slug'],
            'name_en' => $validated['name_en'],
            'name_bn' => $validated['name_bn'],
            'description_en' => $validated['description_en'] ?? null,
            'description_bn' => $validated['description_bn'] ?? null,
            'icon_name' => $validated['icon_name'] ?? 'sparkles',
            'display_order' => $validated['display_order'],
            'is_active' => $request->boolean('is_active', false),
        ]);

        AuditLog::record(
            action: 'category.updated',
            userId: $request->user()->id,
            target: $category,
            oldValues: $oldValues,
            newValues: [
                'name_en' => $category->name_en,
                'name_bn' => $category->name_bn,
                'slug' => $category->slug,
                'display_order' => $category->display_order,
                'is_active' => $category->is_active,
            ],
            ip: $request->ip(),
            userAgent: $request->userAgent()
        );

        return redirect()->route('admin.categories.index')
            ->with('success', "Category '{$category->name_en}' updated successfully.");
    }

    /**
     * Toggle the active status of a category.
     */
    public function toggleActive(Request $request, Category $category): RedirectResponse
    {
        $oldState = $category->is_active;
        $category->update(['is_active' => ! $oldState]);

        AuditLog::record(
            action: 'category.toggled',
            userId: $request->user()->id,
            target: $category,
            oldValues: ['is_active' => $oldState],
            newValues: ['is_active' => ! $oldState],
            ip: $request->ip(),
            userAgent: $request->userAgent()
        );

        $statusText = $category->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "Category '{$category->name_en}' has been {$statusText}.");
    }
}
