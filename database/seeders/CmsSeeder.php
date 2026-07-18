<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News;
use App\Models\Event;
use App\Models\GalleryAlbum;
use App\Models\GalleryMedia;
use App\Models\Page;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Support\Str;

class CmsSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();

        // 1. Pages
        $pages = [
            [
                'title' => 'हमारे बारे में (About Us)',
                'slug' => 'about-us',
                'content' => '<p>हेल्पर सेवा ट्रस्ट एक गैर-लाभकारी संगठन है...</p>',
                'status' => 'published',
                'template' => 'default',
            ],
            [
                'title' => 'नियम और शर्तें (Terms & Conditions)',
                'slug' => 'terms',
                'content' => '<p>ये हमारे नियम और शर्तें हैं...</p>',
                'status' => 'published',
                'template' => 'default',
            ],
            [
                'title' => 'गोपनीयता नीति (Privacy Policy)',
                'slug' => 'privacy',
                'content' => '<p>यह हमारी गोपनीयता नीति है...</p>',
                'status' => 'published',
                'template' => 'default',
            ]
        ];

        foreach ($pages as $page) {
            Page::create($page);
        }

        // 2. News
        $newsItems = [
            [
                'title' => 'वार्षिक रक्तदान शिविर का सफल आयोजन',
                'slug' => Str::slug('वार्षिक रक्तदान शिविर का सफल आयोजन'),
                'content' => '<p>इस वर्ष का रक्तदान शिविर बहुत सफल रहा...</p>',
                'category' => 'news',
                'status' => 'published',
                'published_at' => now()->subDays(2),
                'author_id' => $admin->id ?? 1,
            ],
            [
                'title' => 'नए महिला सशक्तिकरण केंद्र का उद्घाटन',
                'slug' => Str::slug('नए महिला सशक्तिकरण केंद्र का उद्घाटन'),
                'content' => '<p>कल जयपुर में नए केंद्र का उद्घाटन हुआ...</p>',
                'category' => 'press',
                'status' => 'published',
                'published_at' => now()->subDays(5),
                'author_id' => $admin->id ?? 1,
            ]
        ];

        foreach ($newsItems as $news) {
            News::create($news);
        }

        // 3. Events
        $events = [
            [
                'title' => 'रक्तदान शिविर - 2026',
                'slug' => Str::slug('रक्तदान शिविर 2026'),
                'description' => 'रक्तदान महादान है।',
                'venue' => 'कम्युनिटी हॉल',
                'address' => 'कम्युनिटी हॉल, तिलक नगर, जयपुर',
                'city' => 'जयपुर',
                'date' => now()->addDays(10)->format('Y-m-d'),
                'start_time' => '10:00:00',
                'end_time' => '16:00:00',
                'type' => 'blood_camp',
                'pillar' => \App\Enums\Pillar::SEVA->value,
                'max_participants' => 100,
                'status' => 'upcoming',
                'created_by' => $admin->id ?? 1,
            ],
            [
                'title' => 'वृक्षारोपण अभियान',
                'slug' => Str::slug('वृक्षारोपण अभियान'),
                'description' => 'पर्यावरण बचाने के लिए एक पहल।',
                'venue' => 'सेंट्रल पार्क',
                'address' => 'सेंट्रल पार्क, सी-स्कीम, जयपुर',
                'city' => 'जयपुर',
                'date' => now()->subDays(10)->format('Y-m-d'),
                'start_time' => '08:00:00',
                'type' => 'plantation',
                'pillar' => \App\Enums\Pillar::SAHABHAGITA->value,
                'status' => 'completed',
                'created_by' => $admin->id ?? 1,
            ]
        ];

        foreach ($events as $event) {
            Event::create($event);
        }

        // 4. Gallery
        $album = GalleryAlbum::create([
            'title' => 'रक्तदान शिविर 2025 की झलकियाँ',
            'slug' => Str::slug('रक्तदान शिविर 2025 की झलकियाँ'),
            'description' => 'पिछले वर्ष के रक्तदान शिविर की तस्वीरें।',
            'album_type' => 'image',
        ]);

        $album->media()->createMany([
            [
                'file_path' => 'https://images.unsplash.com/photo-1615461066841-6116e61058f4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'file_type' => 'image/jpeg',
                'caption' => 'शिविर का उद्घाटन',
                'sort_order' => 1
            ],
            [
                'file_path' => 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'file_type' => 'image/jpeg',
                'caption' => 'रक्तदाता',
                'sort_order' => 2
            ]
        ]);
        
        // 5. Testimonials
        Testimonial::create([
            'name' => 'राहुल शर्मा',
            'role' => 'रक्तदाता',
            'content' => 'हेल्पर सेवा ट्रस्ट के साथ जुड़कर समाज की सेवा करना एक सुखद अनुभव है।',
            'is_featured' => true,
        ]);
    }
}
