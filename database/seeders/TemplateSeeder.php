<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Template;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    /**
     * Run the database seeds with full Draft-07 Schema Contracts.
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
            // 1. Royal Heritage & Golden Arch
            [
                'category_id' => $weddingsCategory?->id,
                'slug' => 'royal-heritage-wedding',
                'name' => 'Royal Heritage & Golden Arch',
                'version' => '1.0.0',
                'description' => 'Opulent royal wedding suite with hand-drawn golden arch motifs, deep garnet textures, and Bengali-English dual typography.',
                'preview_image_url' => '/images/templates/royal-heritage.webp',
                'manifest_schema' => [
                    'id' => 'royal-heritage-wedding',
                    'name' => 'Royal Heritage & Golden Arch',
                    'version' => '1.0.0',
                    'author' => 'UTSOB Design Studios',
                    'category' => 'weddings',
                    'supported_locales' => ['en', 'bn'],
                    'default_theme' => [
                        'palette_id' => 'royal-garnet-gold',
                        'colors' => [
                            'primary' => '#4A1521',
                            'secondary' => '#D4AF37',
                            'accent' => '#8E2800',
                            'background' => '#FFFDF9',
                            'surface' => '#FFFFFF',
                            'text_main' => '#1A1A24',
                            'text_muted' => '#6B7280',
                        ],
                        'typography' => [
                            'display_font_latin' => 'Playfair Display',
                            'display_font_bengali' => 'Noto Serif Bengali',
                            'body_font_latin' => 'Plus Jakarta Sans',
                            'body_font_bengali' => 'Hind Siliguri',
                        ],
                    ],
                    'supported_slots' => [
                        ['type' => 'envelope_reveal', 'required' => true, 'max_occurrences' => 1],
                        ['type' => 'hero_header', 'required' => true, 'max_occurrences' => 1],
                        ['type' => 'countdown_timer', 'required' => false, 'max_occurrences' => 1],
                        ['type' => 'multi_itinerary', 'required' => true, 'max_occurrences' => 1],
                        ['type' => 'rsvp_form', 'required' => false, 'max_occurrences' => 1],
                        ['type' => 'guestbook_wall', 'required' => false, 'max_occurrences' => 1],
                    ],
                ],
                'default_theme' => [
                    'palette_id' => 'royal-garnet-gold',
                    'primary_color' => '#4A1521',
                    'accent_color' => '#D4AF37',
                    'paper_color' => '#FFFDF9',
                    'text_color' => '#1A1A24',
                    'colors' => [
                        'primary' => '#4A1521',
                        'secondary' => '#D4AF37',
                        'accent' => '#8E2800',
                        'background' => '#FFFDF9',
                        'surface' => '#FFFFFF',
                        'text_main' => '#1A1A24',
                        'text_muted' => '#6B7280',
                    ],
                    'typography' => [
                        'display_font_latin' => "'Playfair Display', Georgia, serif",
                        'display_font_bengali' => "'Noto Serif Bengali', serif",
                        'body_font_latin' => "'Plus Jakarta Sans', sans-serif",
                        'body_font_bengali' => "'Hind Siliguri', sans-serif",
                    ],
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

            // 2. Pastel Floral Whimsy
            [
                'category_id' => $birthdaysCategory?->id,
                'slug' => 'pastel-floral-whimsy',
                'name' => 'Pastel Floral Whimsy',
                'version' => '1.0.0',
                'description' => 'Delightful watercolor floral wreath invitation crafted for 1st Birthdays, Annaprashan (মুখেভাত), and childhood celebrations.',
                'preview_image_url' => '/images/templates/pastel-whimsy.webp',
                'manifest_schema' => [
                    'id' => 'pastel-floral-whimsy',
                    'name' => 'Pastel Floral Whimsy',
                    'version' => '1.0.0',
                    'author' => 'UTSOB Design Studios',
                    'category' => 'birthdays',
                    'supported_locales' => ['en', 'bn'],
                    'default_theme' => [
                        'palette_id' => 'terracotta-sage',
                        'colors' => [
                            'primary' => '#E07A5F',
                            'secondary' => '#81B29A',
                            'accent' => '#F2CC8F',
                            'background' => '#FFF8F0',
                            'surface' => '#FFFFFF',
                            'text_main' => '#2D3142',
                            'text_muted' => '#6B7280',
                        ],
                        'typography' => [
                            'display_font_latin' => 'Playfair Display',
                            'display_font_bengali' => 'Noto Serif Bengali',
                            'body_font_latin' => 'Plus Jakarta Sans',
                            'body_font_bengali' => 'Hind Siliguri',
                        ],
                    ],
                    'supported_slots' => [
                        ['type' => 'envelope_reveal', 'required' => true, 'max_occurrences' => 1],
                        ['type' => 'hero_header', 'required' => true, 'max_occurrences' => 1],
                        ['type' => 'countdown_timer', 'required' => false, 'max_occurrences' => 1],
                        ['type' => 'rsvp_form', 'required' => false, 'max_occurrences' => 1],
                        ['type' => 'guestbook_wall', 'required' => false, 'max_occurrences' => 1],
                    ],
                ],
                'default_theme' => [
                    'palette_id' => 'terracotta-sage',
                    'primary_color' => '#E07A5F',
                    'accent_color' => '#81B29A',
                    'paper_color' => '#FFF8F0',
                    'text_color' => '#2D3142',
                    'colors' => [
                        'primary' => '#E07A5F',
                        'secondary' => '#81B29A',
                        'accent' => '#F2CC8F',
                        'background' => '#FFF8F0',
                        'surface' => '#FFFFFF',
                        'text_main' => '#2D3142',
                        'text_muted' => '#6B7280',
                    ],
                    'typography' => [
                        'display_font_latin' => "'Playfair Display', serif",
                        'display_font_bengali' => "'Noto Serif Bengali', serif",
                        'body_font_latin' => "'Plus Jakarta Sans', sans-serif",
                        'body_font_bengali' => "'Hind Siliguri', sans-serif",
                    ],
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

            // 3. Midnight Noir & Gold
            [
                'category_id' => $anniversariesCategory?->id,
                'slug' => 'midnight-noir-gold',
                'name' => 'Midnight Noir & Gold',
                'version' => '1.0.0',
                'description' => 'Sophisticated midnight obsidian dark-mode luxury invitation with shimmering platinum gold lettering and VIP guest ticketing.',
                'preview_image_url' => '/images/templates/midnight-noir.webp',
                'manifest_schema' => [
                    'id' => 'midnight-noir-gold',
                    'name' => 'Midnight Noir & Gold',
                    'version' => '1.0.0',
                    'author' => 'UTSOB Design Studios',
                    'category' => 'anniversaries',
                    'supported_locales' => ['en', 'bn'],
                    'default_theme' => [
                        'palette_id' => 'obsidian-platinum',
                        'colors' => [
                            'primary' => '#1A1A24',
                            'secondary' => '#C5A059',
                            'accent' => '#D4AF37',
                            'background' => '#14141B',
                            'surface' => '#1A1A24',
                            'text_main' => '#F4F4F6',
                            'text_muted' => '#9CA3AF',
                        ],
                        'typography' => [
                            'display_font_latin' => 'Playfair Display',
                            'display_font_bengali' => 'Noto Serif Bengali',
                            'body_font_latin' => 'Plus Jakarta Sans',
                            'body_font_bengali' => 'Hind Siliguri',
                        ],
                    ],
                    'supported_slots' => [
                        ['type' => 'envelope_reveal', 'required' => true, 'max_occurrences' => 1],
                        ['type' => 'hero_header', 'required' => true, 'max_occurrences' => 1],
                        ['type' => 'countdown_timer', 'required' => false, 'max_occurrences' => 1],
                        ['type' => 'multi_itinerary', 'required' => true, 'max_occurrences' => 1],
                        ['type' => 'rsvp_form', 'required' => false, 'max_occurrences' => 1],
                    ],
                ],
                'default_theme' => [
                    'palette_id' => 'obsidian-platinum',
                    'primary_color' => '#1A1A24',
                    'accent_color' => '#C5A059',
                    'paper_color' => '#14141B',
                    'text_color' => '#F4F4F6',
                    'colors' => [
                        'primary' => '#1A1A24',
                        'secondary' => '#C5A059',
                        'accent' => '#D4AF37',
                        'background' => '#14141B',
                        'surface' => '#1A1A24',
                        'text_main' => '#F4F4F6',
                        'text_muted' => '#9CA3AF',
                    ],
                    'typography' => [
                        'display_font_latin' => "'Playfair Display', serif",
                        'display_font_bengali' => "'Noto Serif Bengali', serif",
                        'body_font_latin' => "'Plus Jakarta Sans', sans-serif",
                        'body_font_bengali' => "'Hind Siliguri', sans-serif",
                    ],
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

            // 4. Emerald Botanical
            [
                'category_id' => $engagementsCategory?->id,
                'slug' => 'emerald-botanical',
                'name' => 'Emerald Botanical',
                'version' => '1.0.0',
                'description' => 'Lush forest emerald foliage and warm champagne gold geometric borders, perfect for romantic garden ring ceremonies.',
                'preview_image_url' => '/images/templates/emerald-botanical.webp',
                'manifest_schema' => [
                    'id' => 'emerald-botanical',
                    'name' => 'Emerald Botanical',
                    'version' => '1.0.0',
                    'author' => 'UTSOB Design Studios',
                    'category' => 'engagements',
                    'supported_locales' => ['en', 'bn'],
                    'default_theme' => [
                        'palette_id' => 'emerald-champagne',
                        'colors' => [
                            'primary' => '#0E3B2F',
                            'secondary' => '#E2C997',
                            'accent' => '#D4AF37',
                            'background' => '#F7F9F6',
                            'surface' => '#FFFFFF',
                            'text_main' => '#1A2923',
                            'text_muted' => '#6B7280',
                        ],
                        'typography' => [
                            'display_font_latin' => 'Playfair Display',
                            'display_font_bengali' => 'Noto Serif Bengali',
                            'body_font_latin' => 'Plus Jakarta Sans',
                            'body_font_bengali' => 'Hind Siliguri',
                        ],
                    ],
                    'supported_slots' => [
                        ['type' => 'envelope_reveal', 'required' => true, 'max_occurrences' => 1],
                        ['type' => 'hero_header', 'required' => true, 'max_occurrences' => 1],
                        ['type' => 'countdown_timer', 'required' => false, 'max_occurrences' => 1],
                        ['type' => 'rsvp_form', 'required' => false, 'max_occurrences' => 1],
                        ['type' => 'guestbook_wall', 'required' => false, 'max_occurrences' => 1],
                    ],
                ],
                'default_theme' => [
                    'palette_id' => 'emerald-champagne',
                    'primary_color' => '#0E3B2F',
                    'accent_color' => '#E2C997',
                    'paper_color' => '#F7F9F6',
                    'text_color' => '#1A2923',
                    'colors' => [
                        'primary' => '#0E3B2F',
                        'secondary' => '#E2C997',
                        'accent' => '#D4AF37',
                        'background' => '#F7F9F6',
                        'surface' => '#FFFFFF',
                        'text_main' => '#1A2923',
                        'text_muted' => '#6B7280',
                    ],
                    'typography' => [
                        'display_font_latin' => "'Playfair Display', serif",
                        'display_font_bengali' => "'Noto Serif Bengali', serif",
                        'body_font_latin' => "'Plus Jakarta Sans', sans-serif",
                        'body_font_bengali' => "'Hind Siliguri', sans-serif",
                    ],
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

            // 5. Festive Crescent
            [
                'category_id' => $festivalsCategory?->id,
                'slug' => 'festive-crescent',
                'name' => 'Festive Crescent',
                'version' => '1.0.0',
                'description' => 'Sacred Islamic arabesque geometry and crescent moon gold foil accents for heartfelt Eid-ul-Fitr and Eid-ul-Adha gatherings.',
                'preview_image_url' => '/images/templates/festive-crescent.webp',
                'manifest_schema' => [
                    'id' => 'festive-crescent',
                    'name' => 'Festive Crescent',
                    'version' => '1.0.0',
                    'author' => 'UTSOB Design Studios',
                    'category' => 'festivals',
                    'supported_locales' => ['en', 'bn'],
                    'default_theme' => [
                        'palette_id' => 'pine-moroccan-gold',
                        'colors' => [
                            'primary' => '#1B3B36',
                            'secondary' => '#E8B86D',
                            'accent' => '#D4AF37',
                            'background' => '#FDFCF7',
                            'surface' => '#FFFFFF',
                            'text_main' => '#162320',
                            'text_muted' => '#6B7280',
                        ],
                        'typography' => [
                            'display_font_latin' => 'Playfair Display',
                            'display_font_bengali' => 'Noto Serif Bengali',
                            'body_font_latin' => 'Plus Jakarta Sans',
                            'body_font_bengali' => 'Hind Siliguri',
                        ],
                    ],
                    'supported_slots' => [
                        ['type' => 'envelope_reveal', 'required' => true, 'max_occurrences' => 1],
                        ['type' => 'hero_header', 'required' => true, 'max_occurrences' => 1],
                        ['type' => 'multi_itinerary', 'required' => true, 'max_occurrences' => 1],
                        ['type' => 'rsvp_form', 'required' => false, 'max_occurrences' => 1],
                    ],
                ],
                'default_theme' => [
                    'palette_id' => 'pine-moroccan-gold',
                    'primary_color' => '#1B3B36',
                    'accent_color' => '#E8B86D',
                    'paper_color' => '#FDFCF7',
                    'text_color' => '#162320',
                    'colors' => [
                        'primary' => '#1B3B36',
                        'secondary' => '#E8B86D',
                        'accent' => '#D4AF37',
                        'background' => '#FDFCF7',
                        'surface' => '#FFFFFF',
                        'text_main' => '#162320',
                        'text_muted' => '#6B7280',
                    ],
                    'typography' => [
                        'display_font_latin' => "'Playfair Display', serif",
                        'display_font_bengali' => "'Noto Serif Bengali', serif",
                        'body_font_latin' => "'Plus Jakarta Sans', sans-serif",
                        'body_font_bengali' => "'Hind Siliguri', sans-serif",
                    ],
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

            // 6. Modern Minimalist Slate
            [
                'category_id' => $gatheringsCategory?->id,
                'slug' => 'modern-minimalist-slate',
                'name' => 'Modern Minimalist Slate',
                'version' => '1.0.0',
                'description' => 'Crisp architectural grid and timeless typography designed for university alumni reunions, corporate galas, and art exhibits.',
                'preview_image_url' => '/images/templates/minimalist-slate.webp',
                'manifest_schema' => [
                    'id' => 'modern-minimalist-slate',
                    'name' => 'Modern Minimalist Slate',
                    'version' => '1.0.0',
                    'author' => 'UTSOB Design Studios',
                    'category' => 'gatherings',
                    'supported_locales' => ['en', 'bn'],
                    'default_theme' => [
                        'palette_id' => 'slate-cool-steel',
                        'colors' => [
                            'primary' => '#2B2D42',
                            'secondary' => '#8D99AE',
                            'accent' => '#D90429',
                            'background' => '#EDF2F4',
                            'surface' => '#FFFFFF',
                            'text_main' => '#14141B',
                            'text_muted' => '#6B7280',
                        ],
                        'typography' => [
                            'display_font_latin' => 'Plus Jakarta Sans',
                            'display_font_bengali' => 'Hind Siliguri',
                            'body_font_latin' => 'Plus Jakarta Sans',
                            'body_font_bengali' => 'Hind Siliguri',
                        ],
                    ],
                    'supported_slots' => [
                        ['type' => 'hero_header', 'required' => true, 'max_occurrences' => 1],
                        ['type' => 'countdown_timer', 'required' => false, 'max_occurrences' => 1],
                        ['type' => 'multi_itinerary', 'required' => true, 'max_occurrences' => 1],
                        ['type' => 'rsvp_form', 'required' => false, 'max_occurrences' => 1],
                        ['type' => 'guestbook_wall', 'required' => false, 'max_occurrences' => 1],
                    ],
                ],
                'default_theme' => [
                    'palette_id' => 'slate-cool-steel',
                    'primary_color' => '#2B2D42',
                    'accent_color' => '#8D99AE',
                    'paper_color' => '#EDF2F4',
                    'text_color' => '#14141B',
                    'colors' => [
                        'primary' => '#2B2D42',
                        'secondary' => '#8D99AE',
                        'accent' => '#D90429',
                        'background' => '#EDF2F4',
                        'surface' => '#FFFFFF',
                        'text_main' => '#14141B',
                        'text_muted' => '#6B7280',
                    ],
                    'typography' => [
                        'display_font_latin' => "'Plus Jakarta Sans', sans-serif",
                        'display_font_bengali' => "'Hind Siliguri', sans-serif",
                        'body_font_latin' => "'Plus Jakarta Sans', sans-serif",
                        'body_font_bengali' => "'Hind Siliguri', sans-serif",
                    ],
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

            // 7. Nimontron Birthday 1 — Vintage Epistle
            [
                'category_id' => $birthdaysCategory?->id,
                'slug' => 'birthday-1',
                'name' => 'Vintage Birthday Epistle',
                'version' => '1.0.0',
                'description' => 'A high-craft 1:1 artisanal birthday celebration featuring interactive ribbon pull, polaroid candle blowing with real microphone detection, wax-sealed parchment letters with fountain pen handwriting, hanging wishes, and peel-off gift coupons.',
                'preview_image_url' => '/templates/birthday_1/cover.jpg',
                'manifest_schema' => [
                    'id' => 'birthday-1',
                    'name' => 'Vintage Birthday Epistle',
                    'version' => '1.0.0',
                    'author' => 'UTSOB Design Studios',
                    'category' => 'birthdays',
                    'supported_locales' => ['bn', 'en'],
                    'default_theme' => [
                        'palette_id' => 'vintage-parchment',
                        'colors' => [
                            'primary' => '#4A1020',
                            'secondary' => '#A8823A',
                            'accent' => '#8E1F33',
                            'background' => '#F6EDDC',
                            'surface' => '#EFE3CD',
                            'text_main' => '#4A1020',
                            'text_muted' => '#6B4C44',
                        ],
                        'typography' => [
                            'display_font_latin' => 'Great Vibes',
                            'display_font_bengali' => 'Galada',
                            'body_font_latin' => 'Cormorant Garamond',
                            'body_font_bengali' => 'Hind Siliguri',
                        ],
                    ],
                    'supported_slots' => [
                        ['type' => 'envelope_reveal', 'required' => true, 'max_occurrences' => 1],
                        ['type' => 'hero_header', 'required' => true, 'max_occurrences' => 1],
                        ['type' => 'photo_gallery', 'required' => false, 'max_occurrences' => 1],
                        ['type' => 'story_timeline', 'required' => false, 'max_occurrences' => 1],
                    ],
                ],
                'default_theme' => [
                    'palette_id' => 'vintage-parchment',
                    'primary_color' => '#4A1020',
                    'accent_color' => '#A8823A',
                    'paper_color' => '#F6EDDC',
                    'text_color' => '#4A1020',
                    'colors' => [
                        'primary' => '#4A1020',
                        'secondary' => '#A8823A',
                        'accent' => '#8E1F33',
                        'background' => '#F6EDDC',
                        'surface' => '#EFE3CD',
                        'text_main' => '#4A1020',
                        'text_muted' => '#6B4C44',
                    ],
                    'typography' => [
                        'display_font_latin' => "'Great Vibes', cursive",
                        'display_font_bengali' => "'Galada', cursive",
                        'body_font_latin' => "'Cormorant Garamond', serif",
                        'body_font_bengali' => "'Hind Siliguri', sans-serif",
                    ],
                    'sample_event' => [
                        'title' => 'নুসরাত-এর ২৫তম শুভ জন্মদিন',
                        'title_bn' => 'নুসরাত-এর ২৫তম শুভ জন্মদিন',
                        'to' => 'নুসরাত',
                        'from' => 'রাহাত',
                        'birthday' => '2026-11-02',
                        'age' => '২৫',
                        'birthday_formatted' => '২ নভেম্বর ২০২৬',
                        'bangla_date' => 'সোমবার · ১৭ কার্তিক ১৪৩৩ বঙ্গাব্দ',
                        'short_date' => '২ নভে ২০২৬',
                        'dedication' => 'আমার প্রিয় মানুষটাকে',
                        'days_together' => '৮৬৪',
                        'music_title' => 'Acoustic Memories',
                        'music_artist' => 'UTSOB Studio',
                        'notes' => [
                            ['title' => 'অনেক হাসি', 'text' => 'সারা বছর যেন এমন করেই হাসো, যেমন প্রথম দিন হেসেছিলে।'],
                            ['title' => 'নতুন শহর', 'text' => 'এই বছর একসাথে সিলেট যাবো, চা-বাগানে হাঁটবো।'],
                            ['title' => 'নিশ্চিন্ত ঘুম', 'text' => 'কোনো ডেডলাইন যেন তোমার ঘুম কেড়ে না নেয়।'],
                            ['title' => 'স্বপ্নের কাছে', 'text' => 'যা চাও, প্রতিদিন তার এক ধাপ কাছে যাও।'],
                        ],
                        'memories' => [
                            ['src' => '/templates/birthday_1/memory-1.webp', 'caption' => 'কাশবনে প্রথম হাঁটা', 'date' => '১২ অক্টোবর ২০২৪'],
                            ['src' => '/templates/birthday_1/memory-2.webp', 'caption' => 'ছাদের সেই সন্ধ্যা', 'date' => '২০ জানুয়ারি ২০২৫'],
                            ['src' => '/templates/birthday_1/memory-3.webp', 'caption' => 'বৃষ্টির রাত', 'date' => '৩ জুলাই ২০২৫'],
                            ['src' => '/templates/birthday_1/memory-4.webp', 'caption' => 'তোমার গত জন্মদিন', 'date' => '২ নভেম্বর ২০২৫'],
                        ],
                        'letter' => [
                            'greeting' => 'প্রিয় নুসরাত,',
                            'paragraphs' => [
                                'আজ তোমার জন্মদিন, আর আমি সকাল থেকে ভাবছি কী লিখবো। শেষে বুঝলাম, সব কথা লেখা যায় না, কিছু কথা শুধু অনুভব করা যায়।',
                                'তোমার সাথে কাটানো প্রতিটা দিন আমার কাছে ছোট্ট উৎসবের মতো — বৃষ্টির বিকেলে চা, রিকশায় অকারণ ঘোরা, তোমার হঠাৎ হেসে ফেলা।',
                                'এই নতুন বছরে আরও সাহসী হও, আরও হাসো। আমি পাশে আছি, সবসময়।',
                            ],
                            'signoff' => 'তোমারই,',
                            'signature' => 'রাহাত',
                        ],
                        'open_when' => [
                            ['title' => 'খুলো যখন মন খারাপ', 'text' => 'মনে রেখো, তুমি একা নও। একটা ফোন দাও — আমি চা নিয়ে চলে আসবো।'],
                            ['title' => 'খুলো যখন আমাকে মিস করো', 'text' => 'চোখ বন্ধ করো। ছাদের সেই সন্ধ্যাটা মনে করো। আমি ওভাবেই আছি।'],
                            ['title' => 'খুলো পরের জন্মদিনে', 'text' => 'আরেকটা বছর একসাথে! এবারের ইচ্ছেটা কি পূরণ হয়েছে?'],
                        ],
                        'coupons' => [
                            ['title' => 'একটা লম্বা রিকশা রাইড', 'text' => 'যেকোনো সন্ধ্যায়, যতক্ষণ চাও'],
                            ['title' => 'আনলিমিটেড ফুচকা', 'text' => 'এক দিনের জন্য, কোনো প্রশ্ন নয়'],
                            ['title' => 'পুরো একটা দিন তোমার', 'text' => 'সেদিন সব সিদ্ধান্ত তুমি নেবে'],
                        ],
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
