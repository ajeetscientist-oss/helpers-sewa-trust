<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Project;
use App\Models\BloodDonor;
use App\Models\Volunteer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Inertia\Testing\AssertableInertia as Assert;

class HomeControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test the homepage returns correct inertia layout and props.
     */
    public function test_homepage_loads_dynamic_props(): void
    {
        // 1. Create mock database entities using direct instantiation
        $user = User::factory()->create();
        
        BloodDonor::create([
            'user_id' => $user->id,
            'blood_group' => \App\Enums\BloodGroup::O_POSITIVE->value,
            'weight_kg' => 70,
            'health_status' => \App\Enums\HealthStatus::FIT->value,
            'is_available' => true,
        ]);

        Volunteer::create([
            'user_id' => $user->id,
            'skills' => ['Management', 'First Aid'],
            'availability' => \App\Enums\VolunteerAvailability::WEEKENDS->value,
            'status' => \App\Enums\VolunteerStatus::ACTIVE->value,
            'joined_at' => now(),
        ]);

        Project::create([
            'title' => 'सिलाई केंद्र',
            'status' => \App\Enums\ProjectStatus::ACTIVE->value,
            'pillar' => \App\Enums\Pillar::SAHAYOG->value,
            'category' => \App\Enums\ProjectCategory::LIVELIHOOD->value,
            'description' => 'Women empowerment center',
            'budget' => 50000,
            'spent' => 20000,
            'location' => 'Delhi',
            'start_date' => now(),
            'coordinator_id' => $user->id,
            'created_by' => $user->id,
        ]);

        // 2. Visit homepage and assert Inertia structure
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Home')
            ->has('stats', fn (Assert $page) => $page
                ->has('total_donors')
                ->has('total_volunteers')
                ->has('total_projects')
            )
            ->has('emergencyRequest')
            ->has('featuredProjects')
            ->has('camps')
            ->has('news')
        );
    }
}
