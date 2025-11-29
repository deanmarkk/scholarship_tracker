<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Scholarship;
use Carbon\Carbon;

class ScholarshipSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        $samples = [
            [
                'title' => 'Academic Excellence Scholarship',
                'description' => 'Awarded to students with outstanding academic records. Covers tuition and a living stipend for one academic year.',
                'deadline' => $now->copy()->addWeeks(4)->toDateString(),
                'requirements' => ['GPA 3.5+', 'Recommendation letter', 'Personal statement'],
                'is_active' => true,
            ],
            [
                'title' => 'Community Service Grant',
                'description' => 'For students who have demonstrated significant community service involvement. Smaller award, renewable upon review.',
                'deadline' => $now->copy()->addWeeks(6)->toDateString(),
                'requirements' => ['Volunteer hours proof', 'Essay on community impact'],
                'is_active' => true,
            ],
            [
                'title' => 'STEM Future Fund',
                'description' => 'Supporting promising students pursuing degrees in STEM fields. Preference for underrepresented groups.',
                'deadline' => $now->copy()->addMonths(2)->toDateString(),
                'requirements' => ['Transcript', 'Statement of purpose', 'Project portfolio (optional)'],
                'is_active' => true,
            ],
            [
                'title' => 'Arts & Culture Award',
                'description' => 'For students with excellence in arts, music, or cultural studies. Includes mentorship opportunities.',
                'deadline' => $now->copy()->addMonths(1)->toDateString(),
                'requirements' => ['Portfolio', 'Instructor recommendation'],
                'is_active' => true,
            ],
            [
                'title' => 'Closed Example Scholarship',
                'description' => 'An example scholarship that is no longer accepting applications.',
                'deadline' => $now->copy()->subDays(10)->toDateString(),
                'requirements' => ['N/A'],
                'is_active' => false,
            ],
        ];

        foreach ($samples as $s) {
            Scholarship::create([
                'title' => $s['title'],
                'description' => $s['description'],
                'deadline' => $s['deadline'],
                'requirements' => $s['requirements'],
                'is_active' => $s['is_active'],
            ]);
        }
    }
}
