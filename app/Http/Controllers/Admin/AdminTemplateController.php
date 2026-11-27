<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Template;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminTemplateController extends Controller
{
    /**
     * Display a listing of templates with categories and event usage.
     */
    public function index(): View
    {
        $templates = Template::with('category')
            ->withCount('events')
            ->latest()
            ->paginate(15);

        return view('admin.templates.index', [
            'templates' => $templates,
        ]);
    }

    /**
     * Show the form for creating a new template.
     */
    public function create(): View
    {
        $categories = Category::where('is_active', true)->orderBy('display_order')->get();

        return view('admin.templates.create', [
            'categories' => $categories,
        ]);
    }

    /**
     * Store a newly created template in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:100', 'unique:templates,slug'],
            'version' => ['required', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:500'],
            'preview_image_url' => ['nullable', 'string', 'max:255'],
            'manifest_schema' => ['required', 'string'],
            'default_theme' => ['required', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $manifestArray = json_decode($validated['manifest_schema'], true);
        if (! is_array($manifestArray)) {
            return back()->withInput()->withErrors(['manifest_schema' => 'Manifest Schema must be valid JSON format.']);
        }

        $defaultThemeArray = json_decode($validated['default_theme'], true);
        if (! is_array($defaultThemeArray)) {
            return back()->withInput()->withErrors(['default_theme' => 'Default Theme must be valid JSON format.']);
        }

        $template = Template::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'version' => $validated['version'],
            'description' => $validated['description'] ?? null,
            'preview_image_url' => $validated['preview_image_url'] ?? null,
            'manifest_schema' => $manifestArray,
            'default_theme' => $defaultThemeArray,
            'is_active' => $request->boolean('is_active', true),
        ]);

        AuditLog::record(
            action: 'template.created',
            userId: $request->user()->id,
            target: $template,
            newValues: [
                'name' => $template->name,
                'slug' => $template->slug,
                'version' => $template->version,
            ],
            ip: $request->ip(),
            userAgent: $request->userAgent()
        );

        return redirect()->route('admin.templates.index')
            ->with('success', "Template '{$template->name}' created successfully.");
    }

    /**
     * Show the form for editing the specified template.
     */
    public function edit(Template $template): View
    {
        $categories = Category::orderBy('display_order')->get();

        return view('admin.templates.edit', [
            'template' => $template,
            'categories' => $categories,
        ]);
    }

    /**
     * Update the specified template in storage.
     */
    public function update(Request $request, Template $template): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:100', 'unique:templates,slug,'.$template->id],
            'version' => ['required', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:500'],
            'preview_image_url' => ['nullable', 'string', 'max:255'],
            'manifest_schema' => ['required', 'string'],
            'default_theme' => ['required', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $manifestArray = json_decode($validated['manifest_schema'], true);
        if (! is_array($manifestArray)) {
            return back()->withInput()->withErrors(['manifest_schema' => 'Manifest Schema must be valid JSON format.']);
        }

        $defaultThemeArray = json_decode($validated['default_theme'], true);
        if (! is_array($defaultThemeArray)) {
            return back()->withInput()->withErrors(['default_theme' => 'Default Theme must be valid JSON format.']);
        }

        $oldValues = [
            'name' => $template->name,
            'slug' => $template->slug,
            'is_active' => $template->is_active,
        ];

        $template->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'version' => $validated['version'],
            'description' => $validated['description'] ?? null,
            'preview_image_url' => $validated['preview_image_url'] ?? null,
            'manifest_schema' => $manifestArray,
            'default_theme' => $defaultThemeArray,
            'is_active' => $request->boolean('is_active', false),
        ]);

        AuditLog::record(
            action: 'template.updated',
            userId: $request->user()->id,
            target: $template,
            oldValues: $oldValues,
            newValues: [
                'name' => $template->name,
                'slug' => $template->slug,
                'is_active' => $template->is_active,
            ],
            ip: $request->ip(),
            userAgent: $request->userAgent()
        );

        return redirect()->route('admin.templates.index')
            ->with('success', "Template '{$template->name}' updated successfully.");
    }

    /**
     * Toggle the active status of a template.
     */
    public function toggleActive(Request $request, Template $template): RedirectResponse
    {
        $oldState = $template->is_active;
        $template->update(['is_active' => ! $oldState]);

        AuditLog::record(
            action: 'template.toggled',
            userId: $request->user()->id,
            target: $template,
            oldValues: ['is_active' => $oldState],
            newValues: ['is_active' => ! $oldState],
            ip: $request->ip(),
            userAgent: $request->userAgent()
        );

        $statusText = $template->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "Template '{$template->name}' has been {$statusText}.");
    }
}
