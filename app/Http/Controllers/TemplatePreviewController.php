<?php

namespace App\Http\Controllers;

use App\Models\Template;
use Illuminate\View\View;

class TemplatePreviewController extends Controller
{
    /**
     * Show the interactive iPhone 15 device sandbox for a given template.
     */
    public function show(string $slug): View
    {
        $template = Template::active()
            ->with('category')
            ->where('slug', $slug)
            ->firstOrFail();

        $defaultTheme = $template->default_theme ?? [];
        $sampleEvent = $defaultTheme['sample_event'] ?? [
            'title' => $template->name,
            'title_bn' => $template->name,
            'honorees' => 'Tania & Farhan',
            'date' => 'Friday, December 18, 2026',
            'time' => '7:00 PM BST',
            'venue' => 'Grand Ballroom, Radisson Blu Dhaka',
            'audio_title' => 'Celebration Rag',
            'quote' => 'Two hearts joined in celebratory elegance.',
        ];

        return view('templates.preview', [
            'template' => $template,
            'theme' => $defaultTheme,
            'event' => $sampleEvent,
        ]);
    }
}
