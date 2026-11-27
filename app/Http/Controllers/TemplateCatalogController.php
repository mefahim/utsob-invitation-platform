<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TemplateCatalogController extends Controller
{
    /**
     * Display the template catalog with category filtering and search.
     */
    public function index(Request $request, ?string $category = null): View
    {
        $categories = Category::active()->ordered()->get();
        $currentCategory = null;

        if ($category) {
            $currentCategory = Category::where('slug', $category)->first();
            if (! $currentCategory) {
                session()->flash('warning', "Category '{$category}' not found. Showing all celebration designs.");
            }
        }

        $templates = Template::query()
            ->active()
            ->with('category')
            ->when($currentCategory, fn ($query) => $query->where('category_id', $currentCategory->id))
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = $request->input('q');
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('templates.index', [
            'categories' => $categories,
            'currentCategory' => $currentCategory,
            'templates' => $templates,
            'searchQuery' => $request->input('q'),
        ]);
    }
}
