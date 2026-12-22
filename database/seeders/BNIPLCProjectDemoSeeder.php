<?php

namespace Database\Seeders;

use App\Models\DailyReport;
use App\Models\Department;
use App\Models\Milestone;
use App\Models\Project;
use App\Models\Update;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Reproducible sample project data for exercising the public portal and backend UI.
 * Run explicitly with: php artisan db:seed --class=BNIPLCProjectDemoSeeder
 */
class BNIPLCProjectDemoSeeder extends Seeder
{
    public function run(): void
    {
        $department = Department::firstOrCreate(
            ['code' => 'PRJ'],
            ['name' => 'Project Implementation', 'description' => 'Project planning and delivery', 'is_active' => true]
        );

        $user = User::query()->orderBy('id')->first();
        $imagePath = 'demo/bni-plc-tower-progress.svg';
        Storage::disk('local')->put($imagePath, $this->towerIllustration());

        $project = Project::withTrashed()->updateOrCreate(
            ['code' => 'BNI-TOWER-001'],
            [
                'reference_number' => 'BNI-PRJ-2026-001',
                'name' => 'BNI PLC Tower',
                'slug' => 'bni-plc-tower',
                'is_confidential' => false,
                'category' => 'Infrastructure',
                'description' => 'A flagship infrastructure development programme for BNI PLC. Follow the delivery journey from initial planning and design through construction, systems integration and final handover. This demonstration project contains sample milestones and progress updates for testing the complete ProjectTrack experience.',
                'start_date' => '2026-01-15',
                'target_completion_date' => '2027-12-31',
                'project_manager_id' => $user?->id,
                'department_id' => $department->id,
                'status' => 'active',
                'cover_image_path' => $imagePath,
                'created_by' => $user?->id,
            ]
        );

        if ($project->trashed()) {
            $project->restore();
        }

        $milestoneDefinitions = [
            ['code' => 'BNI-TOWER-M01', 'name' => 'Project Initiation & Planning', 'description' => 'Project charter, feasibility, governance structure and delivery planning.', 'progress' => [50, 50, 75], 'status' => 'in_progress'],
            ['code' => 'BNI-TOWER-M02', 'name' => 'Architectural Design & Approvals', 'description' => 'Architectural concept, detailed drawings, engineering coordination and statutory approvals.', 'progress' => [25, 25, 50], 'status' => 'in_progress'],
            ['code' => 'BNI-TOWER-M03', 'name' => 'Site Preparation & Foundation', 'description' => 'Site mobilisation, ground preparation, piling and foundation works.', 'progress' => [25, 50, 50], 'status' => 'in_progress'],
            ['code' => 'BNI-TOWER-M04', 'name' => 'Structural Construction', 'description' => 'Core structure, floor slabs, columns and primary building frame.', 'progress' => [25, 50, 75], 'status' => 'in_progress'],
            ['code' => 'BNI-TOWER-M05', 'name' => 'Building Envelope & Utilities', 'description' => 'Facade, roofing, electrical, plumbing, fire safety and utility infrastructure.', 'progress' => [50, 50, 75], 'status' => 'in_progress'],
            ['code' => 'BNI-TOWER-M06', 'name' => 'Interior Fit-out & Systems', 'description' => 'Interior finishes, lifts, ICT, security and building management systems.', 'progress' => [50, 50, 75], 'status' => 'in_progress'],
            ['code' => 'BNI-TOWER-M07', 'name' => 'Testing, Commissioning & Handover', 'description' => 'Integrated testing, safety inspection, documentation and final handover.', 'progress' => [25, 75], 'status' => 'in_progress'],
        ];

        $updateTitles = [
            [
                'Project charter and governance framework approved',
                'Initial feasibility review completed',
                'Delivery coordination workshop held',
            ],
            [
                'Architectural concept brief prepared',
                'Design coordination comments consolidated',
                'Authority submission package under preparation',
            ],
            [
                'Site mobilisation plan reviewed',
                'Ground investigation activities progressing',
                'Foundation work sequence coordinated',
            ],
            [
                'Structural drawings coordinated with consultants',
                'Core construction progress reviewed',
                'Quality inspection records updated',
            ],
            [
                'Facade material samples reviewed',
                'Electrical and plumbing coordination progressing',
                'Fire safety system interfaces reviewed',
            ],
            [
                'Interior layout coordination progressing',
                'ICT and security infrastructure reviewed',
                'Building services installation inspected',
            ],
            [
                'Commissioning checklist prepared',
                'Handover documentation review initiated',
            ],
        ];

        $updateDescriptions = [
            'The project team reviewed the latest work package, coordinated the responsible stakeholders and recorded the next delivery actions. Supporting records were checked against the project plan.',
            'The team completed a progress review, documented open coordination items and confirmed the activities required for the next reporting cycle.',
            'A site and delivery coordination review was conducted. Current progress, quality observations and follow-up actions were recorded for management visibility.',
        ];

        $updateCounter = 0;
        foreach ($milestoneDefinitions as $index => $definition) {
            $milestone = Milestone::withTrashed()->updateOrCreate(
                ['code' => $definition['code']],
                [
                    'project_id' => $project->id,
                    'name' => $definition['name'],
                    'description' => $definition['description'],
                    'start_date' => now()->subMonths(10 - $index)->startOfMonth()->toDateString(),
                    'original_deadline' => now()->addMonths(2 + ($index * 2))->endOfMonth()->toDateString(),
                    'current_approved_deadline' => now()->addMonths(2 + ($index * 2))->endOfMonth()->toDateString(),
                    'responsible_user_id' => $user?->id,
                    'status' => $definition['status'],
                    'created_by' => $user?->id,
                ]
            );
            if ($milestone->trashed()) {
                $milestone->restore();
            }

            foreach ($definition['progress'] as $updateIndex => $percentage) {
                $updateCounter++;
                $status = match ($percentage) {
                    0 => 'draft',
                    25 => 'submitted',
                    50 => 'processing',
                    75 => 'achieved',
                    100 => 'completed',
                    default => throw new \LogicException('Unsupported demo progress value.'),
                };

                $title = $updateTitles[$index][$updateIndex];
                $reportDate = now()->subDays((20 - $updateCounter) * 4 + 2)->toDateString();
                $update = Update::withTrashed()->updateOrCreate(
                    ['reference_number' => sprintf('BNI-UPD-DEMO-%03d', $updateCounter)],
                    [
                        'project_id' => $project->id,
                        'milestone_id' => $milestone->id,
                        'title' => $title,
                        'details' => $updateDescriptions[($updateCounter - 1) % count($updateDescriptions)],
                        'report_date' => $reportDate,
                        'responsible_user_id' => $user?->id,
                        'status' => $status,
                        'progress_percentage' => $percentage,
                        'submitted_at' => $percentage > 0 ? now()->subDays((20 - $updateCounter) * 4 + 1) : null,
                        'cancelled_at' => null,
                        'cancellation_reason' => null,
                        'created_by' => $user?->id,
                    ]
                );
                if ($update->trashed()) {
                    $update->restore();
                }

                // Give the public portal realistic, explicitly published photo cards.
                if (in_array($status, ['processing', 'achieved', 'completed'], true)) {
                    $dailyReport = DailyReport::withTrashed()->updateOrCreate(
                        ['reference_number' => sprintf('BNI-DPR-DEMO-%03d', $updateCounter)],
                        [
                            'project_id' => $project->id,
                            'milestone_id' => $milestone->id,
                            'update_id' => $update->id,
                            'report_date' => $reportDate,
                            'description' => 'Published demonstration photograph for '.$title.'.',
                            'photograph_path' => $imagePath,
                            'is_public' => true,
                            'created_by' => $user?->id,
                        ]
                    );
                    if ($dailyReport->trashed()) {
                        $dailyReport->restore();
                    }
                }
            }
        }

        // Recalculate through the application's single authoritative progress service.
        $project->refresh();
        foreach ($project->milestones()->get() as $milestone) {
            app(\App\Services\ProgressCalculationService::class)->recalculateMilestone($milestone);
        }
        app(\App\Services\ProgressCalculationService::class)->recalculateProject($project);

        $this->command?->info('BNI PLC Tower demo seeded: 1 project, 7 milestones and 20 progress updates.');
        $this->command?->info('Expected project progress: 50%. Public updates and sample progress photographs are included.');
    }

    private function towerIllustration(): string
    {
        return <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" width="1600" height="1000" viewBox="0 0 1600 1000">
  <defs>
    <linearGradient id="sky" x2="0" y2="1"><stop stop-color="#dce8f1"/><stop offset="1" stop-color="#f7f5ef"/></linearGradient>
    <linearGradient id="glass" x2="1" y2="1"><stop stop-color="#173b5d"/><stop offset="1" stop-color="#4f7e9e"/></linearGradient>
    <linearGradient id="ground" x2="0" y2="1"><stop stop-color="#aeb9b9"/><stop offset="1" stop-color="#667b82"/></linearGradient>
  </defs>
  <rect width="1600" height="1000" fill="url(#sky)"/>
  <circle cx="1280" cy="170" r="75" fill="#fff" opacity=".55"/>
  <path d="M0 760 L1600 680 L1600 1000 L0 1000Z" fill="url(#ground)"/>
  <path d="M0 820 L1600 740" stroke="#e8e4d8" stroke-width="8" opacity=".8"/>
  <g transform="translate(430 105)">
    <path d="M180 95 L760 95 L825 760 L115 760Z" fill="#d7e0e5" stroke="#173b5d" stroke-width="12"/>
    <path d="M220 130 L720 130 L775 720 L165 720Z" fill="url(#glass)"/>
    <path d="M220 130 L470 130 L470 720 L165 720Z" fill="#244d6d" opacity=".7"/>
    <g stroke="#d9e5e9" stroke-width="9" opacity=".9">
      <path d="M190 220 L740 220 M180 315 L750 315 M175 410 L760 410 M170 505 L770 505 M165 600 L780 600"/>
      <path d="M285 135 L250 720 M390 135 L380 720 M500 135 L510 720 M610 135 L640 720"/>
    </g>
    <path d="M450 95 L450 10 L475 10 L475 95" fill="#173b5d"/>
    <path d="M115 760 L825 760 L870 810 L70 810Z" fill="#173b5d"/>
    <rect x="390" y="625" width="120" height="135" fill="#d8e3e8"/>
    <path d="M450 625 V760" stroke="#173b5d" stroke-width="7"/>
  </g>
  <g fill="#fff" opacity=".55"><path d="M100 240h210v12H100zM110 275h160v8H110zM1210 350h250v12h-250zM1240 385h180v8h-180z"/></g>
  <text x="90" y="900" font-family="Arial,sans-serif" font-size="28" letter-spacing="8" fill="#fff" opacity=".9">BNI PLC TOWER · PROJECT PROGRESS</text>
</svg>
SVG;
    }
}
