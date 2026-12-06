<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            ['BNI-REAL-001', 'BNIPLC Tower', 'Gulshan, Dhaka', 'active', [
                ['Structural Work', 35, [['Foundation Work', 30, 100], ['Column Construction', 40, 65], ['Slab Construction', 30, 35]]],
                ['Architectural Work', 25, [['Brickwork', 60, 45], ['Plastering', 40, 20]]],
                ['Electrical Work', 15, [['Electrical Wiring', 100, 25]]],
                ['Plumbing Work', 10, [['Water Supply', 100, 15]]],
                ['Finishing Work', 15, [['Interior Finishing', 100, 0]]],
            ]],
            // ['BNI-REAL-002', 'Uttara Commercial Complex', 'Uttara, Dhaka', 'on_hold', [
            //     ['Construction Work', 70, [['Main Structure', 100, 55]]],
            //     ['Services Installation', 30, [['MEP Installation', 100, 20]]],
            // ]],
            // ['BNI-REAL-003', 'Chattogram Office Building', 'Agrabad, Chattogram', 'completed', [
            //     ['Construction Work', 100, [['Building Construction', 100, 100]]],
            // ]],
        ];

        foreach ($samples as [$code, $name, $location, $status, $categories]) {
            $slug = str($name)->slug()->toString();
            $project = Project::withTrashed()->updateOrCreate(
                ['project_code' => $code],
                [
                    'name' => $name,
                    'slug' => $slug,
                    'location' => $location,
                    'description' => 'Demonstration project data for BNI ProjectTrack testing.',
                    'director_name' => 'Project Director',
                    'director_email' => 'director+' . strtolower(substr($code, -3)) . '@example.test',
                    'start_date' => now()->subMonths(8)->toDateString(),
                    'expected_completion_date' => now()->addMonths(4)->toDateString(),
                    'status' => $status,
                ]
            );
            if ($project->trashed()) {
                $project->restore();
            }

            foreach ($categories as $categoryIndex => [$categoryName, $categoryWeight, $activities]) {
                $category = $project->categories()->updateOrCreate(
                    ['name' => $categoryName],
                    ['weight' => $categoryWeight, 'sort_order' => $categoryIndex + 1, 'is_active' => true]
                );
                foreach ($activities as $activityIndex => [$activityName, $activityWeight, $completion]) {
                    $category->activities()->updateOrCreate(
                        ['name' => $activityName],
                        [
                            'project_id' => $project->id,
                            'weight' => $activityWeight,
                            'completion_percentage' => $completion,
                            'status' => $completion >= 100 ? 'completed' : ($completion <= 0 ? 'not_started' : 'in_progress'),
                            'sort_order' => $activityIndex + 1,
                            'is_active' => true,
                        ]
                    );
                }
            }
        }
    }
}
