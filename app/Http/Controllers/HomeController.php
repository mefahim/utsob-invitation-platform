<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Template;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Show the UTSOB Editorial Homepage.
     */
    public function index(): View
    {
        $categories = Category::active()->ordered()->get();
        $featuredTemplates = Template::active()->with('category')->latest()->take(6)->get();

        return view('welcome', [
            'categories' => $categories,
            'featuredTemplates' => $featuredTemplates,
        ]);
    }
}
