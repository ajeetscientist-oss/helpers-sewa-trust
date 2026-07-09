<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\TreeDrive;
use App\Models\PlantedTree;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class TreePlantationController extends Controller
{
    public function index()
    {
        // 1. Live Stats
        $stats = [
            'total_drives' => TreeDrive::count(),
            'total_planted' => PlantedTree::count(),
            'sponsored_trees' => PlantedTree::whereNotNull('sponsored_by_id')->count(),
            'target_trees' => TreeDrive::sum('target_trees'),
        ];

        // 2. Ongoing & Planned Drives
        $activeDrives = TreeDrive::whereIn('status', [
            \App\Enums\TreeDriveStatus::ACTIVE->value,
            \App\Enums\TreeDriveStatus::PLANNED->value
        ])
        ->orderBy('date', 'asc')
        ->get();

        // 3. Completed Drives (Recent 3)
        $completedDrives = TreeDrive::where('status', \App\Enums\TreeDriveStatus::COMPLETED->value)
            ->latest('date')
            ->take(3)
            ->get();

        // 4. Species distribution (for rendering charts or list percentages)
        $speciesStats = PlantedTree::select('species', DB::raw('count(*) as total'))
            ->groupBy('species')
            ->orderByDesc('total')
            ->get();

        // 5. Sponsored trees with location for map/gallery
        $plantedTrees = PlantedTree::with('sponsor:id,name')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->latest()
            ->take(20)
            ->get();

        return Inertia::render('TreePlantation/Index', [
            'stats' => $stats,
            'activeDrives' => $activeDrives,
            'completedDrives' => $completedDrives,
            'speciesStats' => $speciesStats,
            'plantedTrees' => $plantedTrees,
        ]);
    }
}
