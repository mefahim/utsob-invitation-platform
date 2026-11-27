<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'slug' => 'weddings',
                'name_en' => 'Wedding & Nuptials',
                'name_bn' => 'বিয়ে ও বিবাহ উৎসব',
                'description_en' => 'Traditional & modern celebrations: Biye, Holud, Mehendi, Sangeet & Reception.',
                'description_bn' => 'ঐতিহ্যবাহী ও আধুনিক বিয়ের সম্পূর্ণ আয়োজন: বিয়ে, গায়ে হলুদ, মেহেন্দি ও বৌভাত।',
                'icon_name' => 'ring',
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'slug' => 'birthdays',
                'name_en' => 'Birthday Celebrations',
                'name_bn' => 'জন্মদিন উদযাপন',
                'description_en' => '1st Birthday, sweet milestones, surprise parties and joyful gatherings.',
                'description_bn' => 'প্রথম জন্মদিন, মাইলফলক বয়স ও পরিবারের আনন্দঘন জন্মদিনের আমন্ত্রণ।',
                'icon_name' => 'cake',
                'display_order' => 2,
                'is_active' => true,
            ],
            [
                'slug' => 'milestones',
                'name_en' => 'Milestone & Heritage',
                'name_bn' => 'অন্নপ্রাশন ও আকিকা',
                'description_en' => 'Sacred childhood and life milestones: Annaprashan, Aqiqah, Circumcision & Jubilees.',
                'description_bn' => 'জীবনের শুভসূচনার বিশেষ ক্ষণ: মুখেভাত, আকিকা ও পারিবারিক মিলনমেলা।',
                'icon_name' => 'sparkles',
                'display_order' => 3,
                'is_active' => true,
            ],
            [
                'slug' => 'engagements',
                'name_en' => 'Engagements & Roka',
                'name_bn' => 'এনগেজমেন্ট ও রোকা',
                'description_en' => 'Ring ceremonies, romantic Save the Date announcements, and intimate dinners.',
                'description_bn' => 'বাগদান, আংটি বদল ও সেভ দ্য ডেট ডিজিটাল কার্ড।',
                'icon_name' => 'heart',
                'display_order' => 4,
                'is_active' => true,
            ],
            [
                'slug' => 'anniversaries',
                'name_en' => 'Anniversaries & Romance',
                'name_bn' => 'বিবাহবার্ষিকী ও প্রণয়',
                'description_en' => 'Silver & Golden wedding jubilees, vow renewals, and milestone dinners.',
                'description_bn' => 'রজত ও সুবর্ণ জয়ন্তী বিবাহবার্ষিকী এবং দাম্পত্য উদযাপনের আন্তরিক আমন্ত্রণ।',
                'icon_name' => 'star',
                'display_order' => 5,
                'is_active' => true,
            ],
            [
                'slug' => 'festivals',
                'name_en' => 'Religious & Cultural Festivals',
                'name_bn' => 'ঈদ ও উৎসবের আমেজ',
                'description_en' => 'Eid-ul-Fitr feasts, Eid-ul-Adha gatherings, Durga Puja, Diwali & seasonal events.',
                'description_bn' => 'ঈদের আনন্দ, পূজা ও সার্বজনীন উৎসবের উষ্ণ অভ্যর্থনা ও নিমন্ত্রণপত্র।',
                'icon_name' => 'moon',
                'display_order' => 6,
                'is_active' => true,
            ],
            [
                'slug' => 'gatherings',
                'name_en' => 'Social Gatherings & Reunions',
                'name_bn' => 'মিলনমেলা ও গেট-টুগেদার',
                'description_en' => 'Batch reunions, alumni meets, family picnics, and housewarming parties.',
                'description_bn' => 'বন্ধু ও সহপাঠীদের পুনর্মিলনী, অ্যালামনাই মিট এবং গৃহপ্রবেশ উৎসব।',
                'icon_name' => 'users',
                'display_order' => 7,
                'is_active' => true,
            ],
            [
                'slug' => 'corporate',
                'name_en' => 'Corporate & Community',
                'name_bn' => 'কর্পোরেট ও মিটআপ',
                'description_en' => 'Product launches, annual galas, executive dinners, awards and seminars.',
                'description_bn' => 'ব্যবসায়িক সম্মেলন, বার্ষিক ডিনার ও আনুষ্ঠানিক কর্পোরেট মিলনমেলা।',
                'icon_name' => 'briefcase',
                'display_order' => 8,
                'is_active' => true,
            ],
            [
                'slug' => 'appreciation',
                'name_en' => 'Appreciation & Thanks',
                'name_bn' => 'কৃতজ্ঞতা ও বিদায়ী সংবর্ধনা',
                'description_en' => 'Thank-you cards, teacher appreciations, farewell galas and retirement tributes.',
                'description_bn' => 'শ্রদ্ধাঞ্জলি, বিদায় সংবর্ধনা এবং আন্তরিক ধন্যবাদ জ্ঞাপন কার্ড।',
                'icon_name' => 'gift',
                'display_order' => 9,
                'is_active' => true,
            ],
            [
                'slug' => 'custom',
                'name_en' => 'Custom Digital Studio',
                'name_bn' => 'কাস্টম ডিজিটাল উৎসব',
                'description_en' => 'Free-form storytelling canvases tailored to unique personal occasions.',
                'description_bn' => 'আপনার পছন্দের নকশা ও সৃজনশীলতায় অনন্য কাস্টম আমন্ত্রণপত্র।',
                'icon_name' => 'palette',
                'display_order' => 10,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
