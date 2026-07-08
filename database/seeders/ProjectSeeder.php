<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\ProjectUpdate;
use App\Models\User;
use App\Enums\Pillar;
use App\Enums\ProjectCategory;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get a user to act as coordinator/creator
        $admin = User::first();
        if (!$admin) {
            $admin = User::factory()->create();
        }

        $projectsData = [
            [
                'title' => 'नारी सशक्तिकरण सिलाई केंद्र',
                'slug' => Str::slug('नारी सशक्तिकरण सिलाई केंद्र') . '-' . Str::random(5),
                'pillar' => Pillar::SEVA->value,
                'category' => ProjectCategory::WOMEN->value,
                'description' => "इस परियोजना के तहत हम ग्रामीण महिलाओं को सिलाई-कढ़ाई का प्रशिक्षण देकर उन्हें आत्मनिर्भर बनाने का प्रयास कर रहे हैं। 6 महीने के इस कोर्स में महिलाओं को मशीनें भी उपलब्ध कराई जाएंगी।",
                'budget' => 500000,
                'spent' => 150000,
                'beneficiaries_count' => 50,
                'start_date' => Carbon::now()->subMonths(2),
                'status' => 'active',
                'location' => 'पालघर, महाराष्ट्र',
                'created_by' => $admin->id,
                'coordinator_id' => $admin->id,
                'featured_image' => 'images/projects/sewing.png',
            ],
            [
                'title' => 'हरित ग्राम - वृक्षारोपण अभियान',
                'slug' => Str::slug('हरित ग्राम - वृक्षारोपण अभियान') . '-' . Str::random(5),
                'pillar' => Pillar::SAHABHAGITA->value,
                'category' => ProjectCategory::ENVIRONMENT->value,
                'description' => "पर्यावरण संरक्षण के लिए इस मानसून में 10,000 पेड़ लगाने का लक्ष्य रखा गया है। स्वयंसेवक और स्थानीय लोग मिलकर इस अभियान को सफल बनाएंगे।",
                'budget' => 200000,
                'spent' => 20000,
                'beneficiaries_count' => 1000,
                'start_date' => Carbon::now()->addDays(15),
                'status' => 'planned',
                'location' => 'नाशिक, महाराष्ट्र',
                'created_by' => $admin->id,
                'coordinator_id' => $admin->id,
                'featured_image' => 'images/projects/plantation.png',
            ],
            [
                'title' => 'बाढ़ राहत और पुनर्वास',
                'slug' => Str::slug('बाढ़ राहत और पुनर्वास') . '-' . Str::random(5),
                'pillar' => Pillar::SAHAYOG->value,
                'category' => ProjectCategory::DISASTER->value,
                'description' => "हाल ही में आई बाढ़ से प्रभावित परिवारों को राशन, दवाइयां और तिरपाल उपलब्ध कराना।",
                'budget' => 1000000,
                'spent' => 1000000,
                'beneficiaries_count' => 2500,
                'start_date' => Carbon::now()->subMonths(6),
                'end_date' => Carbon::now()->subMonths(1),
                'status' => 'completed',
                'location' => 'कोल्हापुर, महाराष्ट्र',
                'created_by' => $admin->id,
                'coordinator_id' => $admin->id,
                'featured_image' => 'images/projects/relief.png',
            ]
        ];

        foreach ($projectsData as $data) {
            $project = Project::create($data);

            // Add some updates
            if ($project->status === 'active') {
                ProjectUpdate::create([
                    'project_id' => $project->id,
                    'title' => 'प्रशिक्षण का पहला बैच शुरू',
                    'content' => "आज हमने 25 महिलाओं के पहले बैच का सिलाई प्रशिक्षण शुरू कर दिया है। सभी बहुत उत्साहित हैं।",
                    'posted_by' => $admin->id,
                    'created_at' => Carbon::now()->subDays(10)
                ]);
            } elseif ($project->status === 'completed') {
                ProjectUpdate::create([
                    'project_id' => $project->id,
                    'title' => 'राहत कार्य संपन्न',
                    'content' => "सभी 2500 परिवारों तक राहत सामग्री सफलतापूर्वक पहुँचा दी गई है। दानदाताओं का आभार।",
                    'posted_by' => $admin->id,
                    'created_at' => $project->end_date
                ]);
            }
        }
    }
}
