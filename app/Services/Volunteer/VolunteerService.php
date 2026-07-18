<?php

namespace App\Services\Volunteer;

use App\Models\Volunteer;
use App\Models\User;
use App\Enums\VolunteerStatus;
use App\Enums\VolunteerAvailability;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VolunteerService
{
    public function registerVolunteer(User $user, array $data): Volunteer
    {
        return DB::transaction(function () use ($user, $data) {
            // Assign volunteer role
            if (!$user->hasRole('Volunteer')) {
                $user->assignRole('Volunteer');
            }

            return Volunteer::create([
                'user_id' => $user->id,
                'skills' => $data['skills'] ?? [],
                'availability' => $data['availability'] ?? VolunteerAvailability::ANYTIME->value,
                'bio' => $data['bio'] ?? null,
                'status' => VolunteerStatus::PENDING,
                'joined_at' => now(),
            ]);
        });
    }

    public function updateProfile(Volunteer $volunteer, array $data): Volunteer
    {
        $volunteer->update([
            'skills' => $data['skills'] ?? $volunteer->skills,
            'availability' => $data['availability'] ?? $volunteer->availability,
            'bio' => $data['bio'] ?? $volunteer->bio,
        ]);

        return $volunteer;
    }

    public function approveVolunteer(Volunteer $volunteer): Volunteer
    {
        $volunteer->update(['status' => VolunteerStatus::ACTIVE]);
        return $volunteer;
    }

    public function getActiveVolunteers(array $filters = [])
    {
        $query = Volunteer::query()
            ->with('user:id,first_name,last_name,city')
            ->where('status', VolunteerStatus::ACTIVE);

        if (!empty($filters['city'])) {
            $query->whereHas('user', function ($q) use ($filters) {
                $q->where('city', 'like', '%' . $filters['city'] . '%');
            });
        }

        if (!empty($filters['skill'])) {
            // JSON search for skill
            $query->whereJsonContains('skills', $filters['skill']);
        }

        return $query->orderBy('total_hours', 'desc')
            ->paginate($filters['per_page'] ?? 15);
    }
}
