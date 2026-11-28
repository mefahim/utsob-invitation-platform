<?php

namespace App\Http\Controllers;

use App\Models\Template;
use Illuminate\Support\Facades\View;
use Illuminate\View\View as ViewResponse;

class TemplatePreviewController extends Controller
{
    /**
     * Show the interactive device sandbox or standalone preview for a given template.
     * Custom full-canvas templates (such as birthday-1) render directly full-screen,
     * while modular slot-based templates render in the device sandbox.
     */
    public function show(string $slug): ViewResponse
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

        $normalizedSlug = str_replace('-', '_', $template->slug);

        if ($template->slug === 'birthday-1' || View::exists("templates.{$template->slug}") || View::exists("templates.{$normalizedSlug}")) {
            return view('templates.standalone_preview', [
                'template' => $template,
                'theme' => $defaultTheme,
                'event' => $sampleEvent,
            ]);
        }

        return view('templates.preview', [
            'template' => $template,
            'theme' => $defaultTheme,
            'event' => $sampleEvent,
        ]);
    }
}
