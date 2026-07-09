<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TreeDrive;
use App\Models\PlantedTree;
use App\Models\User;
use App\Enums\TreeDriveStatus;
use App\Enums\TreeStatus;
use Carbon\Carbon;

class TreeDriveSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();
        if (!$admin) {
            $admin = User::factory()->create();
        }

        $drives = [
            [
                'title' => 'हरित पालघर अभियान २०२५',
                'description' => 'पालघर के ग्रामीण क्षेत्रों में पर्यावरण संतुलन और हरित आवरण बढ़ाने के लिए एक व्यापक वृक्षारोपण अभियान। इस अभियान में नीम, पीपल और बरगद के पेड़ लगाए गए।',
                'location' => 'पालघर, महाराष्ट्र',
                'date' => Carbon::now()->subMonths(8),
                'target_trees' => 500,
                'planted_count' => 500,
                'status' => TreeDriveStatus::COMPLETED,
                'banner_image' => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'title' => 'देवराई पुनर्जीवन परियोजना',
                'description' => 'नाशिक के निकट पारंपरिक देवराई (पवित्र उपवन) को पुनर्जीवित करने के लिए एक विशेष अभियान। इसमें स्थानीय औषधीय पौधों और घने छायादार वृक्षों को लगाया जा रहा है।',
                'location' => 'नाशिक, महाराष्ट्र',
                'date' => Carbon::now()->subDays(5),
                'target_trees' => 300,
                'planted_count' => 120,
                'status' => TreeDriveStatus::ACTIVE,
                'banner_image' => 'https://images.unsplash.com/photo-1448375240586-882707db888b?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'title' => 'मानसून वृक्षारोपण २०२६',
                'description' => 'आगामी मानसून के मौसम में शहर के प्रमुख पार्कों और सड़कों के किनारे छायादार वृक्ष लगाने की योजना। स्वयंसेवकों का पंजीकरण शुरू हो चुका है।',
                'location' => 'मुम्बई, महाराष्ट्र',
                'date' => Carbon::now()->addMonths(2),
                'target_trees' => 1000,
                'planted_count' => 0,
                'status' => TreeDriveStatus::PLANNED,
                'banner_image' => 'https://images.unsplash.com/photo-1502082553048-f009c37129b9?w=800&auto=format&fit=crop&q=80',
            ]
        ];

        foreach ($drives as $driveData) {
            $drive = TreeDrive::create($driveData);

            // Create individual planted trees for completed/active drives
            if ($drive->status === TreeDriveStatus::COMPLETED) {
                // Seed 10 sample trees for completed drive
                $this->seedTreesForDrive($drive, $admin, 10, Carbon::now()->subMonths(8));
            } elseif ($drive->status === TreeDriveStatus::ACTIVE) {
                // Seed 5 sample trees for active drive
                $this->seedTreesForDrive($drive, $admin, 5, Carbon::now()->subDays(5));
            }
        }
    }

    private function seedTreesForDrive(TreeDrive $drive, User $admin, int $count, Carbon $date): void
    {
        $species = ['पीपल (Peepal)', 'नीम (Neem)', 'बरगद (Bargad)', 'आम (Mango)', 'आँवला (Amla)'];
        $statuses = [TreeStatus::HEALTHY, TreeStatus::SAPLING, TreeStatus::NEEDS_CARE];

        // Base coordinates based on drive location
        $baseLat = $drive->location === 'नाशिक, महाराष्ट्र' ? 19.9975 : 19.6967;
        $baseLng = $drive->location === 'नाशिक, महाराष्ट्र' ? 73.7898 : 72.7667;

        for ($i = 0; $i < $count; $i++) {
            PlantedTree::create([
                'tree_drive_id' => $drive->id,
                'sponsored_by_id' => ($i % 3 === 0) ? $admin->id : null, // alternate sponsored by admin
                'species' => $species[array_rand($species)],
                'latitude' => $baseLat + (rand(-100, 100) / 10000), // slight variation
                'longitude' => $baseLng + (rand(-100, 100) / 10000), // slight variation
                'status' => ($drive->status === TreeDriveStatus::COMPLETED && $i === 0) ? TreeStatus::DEAD : $statuses[array_rand($statuses)],
                'planted_date' => $date,
            ]);
        }
    }
}
