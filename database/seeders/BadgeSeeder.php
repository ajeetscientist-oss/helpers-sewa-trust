<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Badge;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            [
                'name' => 'First Blood (पहला रक्तदान)',
                'icon' => '🩸',
                'description' => 'Awarded for your first life-saving blood donation.',
                'required_donations' => 1,
            ],
            [
                'name' => 'Bronze Lifesaver (कांस्य रक्षक)',
                'icon' => '🥉',
                'description' => 'Awarded for completing 3 blood donations.',
                'required_donations' => 3,
            ],
            [
                'name' => 'Silver Lifesaver (रजत रक्षक)',
                'icon' => '🥈',
                'description' => 'Awarded for completing 5 blood donations.',
                'required_donations' => 5,
            ],
            [
                'name' => 'Gold Lifesaver (स्वर्ण रक्षक)',
                'icon' => '🥇',
                'description' => 'Awarded for completing 10 blood donations.',
                'required_donations' => 10,
            ],
            [
                'name' => 'Diamond Lifesaver (हीरक रक्षक)',
                'icon' => '💎',
                'description' => 'Awarded for completing 25 blood donations.',
                'required_donations' => 25,
            ],
        ];

        foreach ($badges as $badge) {
            Badge::updateOrCreate(['name' => $badge['name']], $badge);
        }
    }
}
