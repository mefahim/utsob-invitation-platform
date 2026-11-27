<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Template;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $weddingsCategory = Category::where('slug', 'weddings')->first();
        $birthdaysCategory = Category::where('slug', 'birthdays')->first();
        $anniversariesCategory = Category::where('slug', 'anniversaries')->first();
        $engagementsCategory = Category::where('slug', 'engagements')->first();
        $festivalsCategory = Category::where('slug', 'festivals')->first();
        $gatheringsCategory = Category::where('slug', 'gatherings')->first();

        $templates = [
            [
                'category_id' => $weddingsCategory?->id,
                'slug' => 'royal-heritage-wedding',
                'name' => 'Royal Heritage & Golden Arch',
                'version' => '1.0.0',
                'description' => 'Opulent royal wedding suite with hand-drawn golden arch motifs, deep garnet textures, and Bengali-English dual typography.',
                'preview_image_url' => '/images/templates/royal-heritage.webp',
                'manifest_schema' => [
                    'slots' => ['EnvelopeReveal', 'HeroHeader', 'CountdownClock', 'MultiItinerary', 'RsvpForm', 'GuestbookWall'],
                    'supported_locales' => ['en', 'bn'],
                    'has_audio' => true,
                ],
                'default_theme' => [
                    'primary_color' => '#4A1521', // Garnet
                    'accent_color' => '#D4AF37',  // Gold
                    'paper_color' => '#FFFDF9',   // Cream
                    'text_color' => '#1A1A24',    // Charcoal Noir
                    'font_display' => 'Playfair Display, Noto Serif Bengali, serif',
                    'font_body' => 'Plus Jakarta Sans, Hind Siliguri, sans-serif',
                    'sample_event' => [
                        'title' => 'Tania & Farhan’s Royal Wedding',
                        'title_bn' => 'তানিয়া ও ফারহানের শুভ বিবাহ উৎসব',
                        'honorees' => 'Tania Sultana & Farhan Ahmed',
                        'date' => 'Friday, December 18, 2026',
                        'time' => '7:00 PM BST',
                        'venue' => 'Grand Ballroom, Radisson Blu Dhaka Water Garden',
                        'audio_title' => 'Shehnai & Sitar Harmony (Celebration Rag)',
                        'quote' => 'Two hearts joined in timeless devotion and celebratory elegance.',
                    ],
                ],
                'is_active' => true,
            ],
            [
                'category_id' => $birthdaysCategory?->id,
                'slug' => 'pastel-floral-whimsy',
                'name' => 'Pastel Floral Whimsy',
                'version' => '1.0.0',
                'description' => 'Delightful watercolor floral wreath invitation crafted for 1st Birthdays, Annaprashan (মুখেভাত), and childhood celebrations.',
                'preview_image_url' => '/images/templates/pastel-whimsy.webp',
                'manifest_schema' => [
                    'slots' => ['EnvelopeReveal', 'HeroHeader', 'CountdownClock', 'RsvpForm', 'GuestbookWall'],
                    'supported_locales' => ['en', 'bn'],
                    'has_audio' => true,
                ],
                'default_theme' => [
                    'primary_color' => '#E07A5F', // Terracotta Coral
                    'accent_color' => '#81B29A',  // Sage Green
                    'paper_color' => '#FFF8F0',   // Alabaster Warm
                    'text_color' => '#2D3142',
                    'font_display' => 'Playfair Display, Noto Serif Bengali, serif',
                    'font_body' => 'Plus Jakarta Sans, Hind Siliguri, sans-serif',
                    'sample_event' => [
                        'title' => 'Farah Turns One! 🎂',
                        'title_bn' => 'ফারাহর প্রথম জন্মদিন ও শুভ অন্নপ্রাশন',
                        'honorees' => 'Farah Zarin',
                        'date' => 'Sunday, January 10, 2027',
                        'time' => '4:30 PM BST',
                        'venue' => 'Gulshan Club Lawn, Dhaka',
                        'audio_title' => 'Gentle Music Box Lullaby',
                        'quote' => 'A year filled with giggles, milestones, and endless joy.',
                    ],
                ],
                'is_active' => true,
            ],
            [
                'category_id' => $anniversariesCategory?->id,
                'slug' => 'midnight-noir-gold',
                'name' => 'Midnight Noir & Gold',
                'version' => '1.0.0',
                'description' => 'Sophisticated midnight obsidian dark-mode luxury invitation with shimmering platinum gold lettering and VIP guest ticketing.',
                'preview_image_url' => '/images/templates/midnight-noir.webp',
                'manifest_schema' => [
                    'slots' => ['EnvelopeReveal', 'HeroHeader', 'CountdownClock', 'MultiItinerary', 'RsvpForm'],
                    'supported_locales' => ['en', 'bn'],
                    'has_audio' => true,
                ],
                'default_theme' => [
                    'primary_color' => '#1A1A24', // Obsidian Slate
                    'accent_color' => '#C5A059',  // Platinum Gold
                    'paper_color' => '#14141B',   // Dark Paper
                    'text_color' => '#F4F4F6',
                    'font_display' => 'Playfair Display, Noto Serif Bengali, serif',
                    'font_body' => 'Plus Jakarta Sans, Hind Siliguri, sans-serif',
                    'sample_event' => [
                        'title' => 'Golden 50th Jubilee Milestone Gala',
                        'title_bn' => 'আদনান চৌধুরীর ৫০তম সুবর্ণ জয়ন্তী সন্ধ্যা',
                        'honorees' => 'Adnan & Shaheen Chowdhury',
                        'date' => 'Saturday, February 20, 2027',
                        'time' => '8:00 PM BST',
                        'venue' => 'Pan Pacific Sonargaon Grand Lounge, Dhaka',
                        'audio_title' => 'Midnight Jazz Piano & Strings',
                        'quote' => 'Celebrating half a century of grace, leadership, and cherished friendship.',
                    ],
                ],
                'is_active' => true,
            ],
            [
                'category_id' => $engagementsCategory?->id,
                'slug' => 'emerald-botanical',
                'name' => 'Emerald Botanical',
                'version' => '1.0.0',
                'description' => 'Lush forest emerald foliage and warm champagne gold geometric borders, perfect for romantic garden ring ceremonies.',
                'preview_image_url' => '/images/templates/emerald-botanical.webp',
                'manifest_schema' => [
                    'slots' => ['EnvelopeReveal', 'HeroHeader', 'CountdownClock', 'RsvpForm', 'GuestbookWall'],
                    'supported_locales' => ['en', 'bn'],
                    'has_audio' => true,
                ],
                'default_theme' => [
                    'primary_color' => '#0E3B2F', // Imperial Emerald
                    'accent_color' => '#E2C997',  // Champagne Gold
                    'paper_color' => '#F7F9F6',   // Soft Sage Paper
                    'text_color' => '#1A2923',
                    'font_display' => 'Playfair Display, Noto Serif Bengali, serif',
                    'font_body' => 'Plus Jakarta Sans, Hind Siliguri, sans-serif',
                    'sample_event' => [
                        'title' => 'Raisa & Zabeer’s Garden Engagement',
                        'title_bn' => 'রাইসা ও জাবীরের শুভ আংটি বদল',
                        'honorees' => 'Raisa Noor & Zabeer Hasan',
                        'date' => 'Friday, November 27, 2026',
                        'time' => '6:00 PM BST',
                        'venue' => 'Rosewood Garden Terrace, Banani, Dhaka',
                        'audio_title' => 'Acoustic Guitar Serenade',
                        'quote' => 'Underneath starlight and eucalyptus branches, our forever begins.',
                    ],
                ],
                'is_active' => true,
            ],
            [
                'category_id' => $festivalsCategory?->id,
                'slug' => 'festive-crescent',
                'name' => 'Festive Crescent',
                'version' => '1.0.0',
                'description' => 'Sacred Islamic arabesque geometry and crescent moon gold foil accents for heartfelt Eid-ul-Fitr and Eid-ul-Adha gatherings.',
                'preview_image_url' => '/images/templates/festive-crescent.webp',
                'manifest_schema' => [
                    'slots' => ['EnvelopeReveal', 'HeroHeader', 'MultiItinerary', 'RsvpForm'],
                    'supported_locales' => ['en', 'bn'],
                    'has_audio' => true,
                ],
                'default_theme' => [
                    'primary_color' => '#1B3B36', // Teal Pine
                    'accent_color' => '#E8B86D',  // Moroccan Gold
                    'paper_color' => '#FDFCF7',
                    'text_color' => '#162320',
                    'font_display' => 'Playfair Display, Noto Serif Bengali, serif',
                    'font_body' => 'Plus Jakarta Sans, Hind Siliguri, sans-serif',
                    'sample_event' => [
                        'title' => 'Annual Eid-ul-Fitr Dawat & Feast',
                        'title_bn' => 'পারিবারিক ঈদ পুনর্মিলনী ও মেহমানদারি',
                        'honorees' => 'The Rahman Family',
                        'date' => 'Monday, April 5, 2027',
                        'time' => '1:00 PM BST',
                        'venue' => 'Rahman Villa, Sector 4, Uttara, Dhaka',
                        'audio_title' => 'Sufi Flute & Ambient Dawn',
                        'quote' => 'Sharing the blessings of peace, grateful laughter, and warm family togetherness.',
                    ],
                ],
                'is_active' => true,
            ],
            [
                'category_id' => $gatheringsCategory?->id,
                'slug' => 'modern-minimalist-slate',
                'name' => 'Modern Minimalist Slate',
                'version' => '1.0.0',
                'description' => 'Crisp architectural grid and timeless typography designed for university alumni reunions, corporate galas, and art exhibits.',
                'preview_image_url' => '/images/templates/minimalist-slate.webp',
                'manifest_schema' => [
                    'slots' => ['HeroHeader', 'CountdownClock', 'MultiItinerary', 'RsvpForm', 'GuestbookWall'],
                    'supported_locales' => ['en', 'bn'],
                    'has_audio' => false,
                ],
                'default_theme' => [
                    'primary_color' => '#2B2D42', // Deep Slate
                    'accent_color' => '#8D99AE',  // Cool Steel
                    'paper_color' => '#EDF2F4',   // Ice White
                    'text_color' => '#14141B',
                    'font_display' => 'Plus Jakarta Sans, Hind Siliguri, sans-serif',
                    'font_body' => 'Plus Jakarta Sans, Hind Siliguri, sans-serif',
                    'sample_event' => [
                        'title' => 'DU Batch 2016 Decade Reunion',
                        'title_bn' => 'ঢাকা বিশ্ববিদ্যালয় ব্যাচ ২০১৬ দশক পুনর্মিলনী',
                        'honorees' => 'Dhaka University Alumni Association',
                        'date' => 'Saturday, March 13, 2027',
                        'time' => '5:30 PM BST',
                        'venue' => 'TSC Auditorium & Green Lawn, University of Dhaka',
                        'audio_title' => 'Ambient Instrumental',
                        'quote' => 'A decade of memories, reconnecting the voices of our youth.',
                    ],
                ],
                'is_active' => true,
            ],
        ];

        foreach ($templates as $tmpl) {
            Template::updateOrCreate(['slug' => $tmpl['slug']], $tmpl);
        }
    }
}
