<?php

namespace Database\Seeders;

use App\Enums\PortalRole;
use App\Models\AcademicArea;
use App\Models\FacultyProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class DemoFacultySeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        $staff = User::where('email', DemoAccountSeeder::STAFF_EMAIL)->first();
        $portraitDirectory = database_path('seeders/portraits');
        $portraits = File::glob($portraitDirectory.'/*.jpg');

        foreach ($this->profiles() as $sample) {
            $profile = DB::transaction(function () use ($sample, $staff) {
                $area = AcademicArea::where('slug', $sample['area'])->firstOrFail();
                $profile = FacultyProfile::withTrashed()->firstOrCreate(
                    ['slug' => $sample['slug']],
                    [
                        'user_id' => $sample['slug'] === 'demo-meera-iyer' && $staff?->hasRole(PortalRole::Faculty) && ! $staff->facultyProfile()->withTrashed()->exists() ? $staff->id : null,
                        'academic_area_id' => $area->id,
                        'name' => $sample['name'],
                        'sort_name' => Str::after($sample['name'], 'Dr. '),
                        'email' => $sample['email'],
                        'designation' => $sample['designation'],
                        'brief_profile' => $sample['bio'],
                        'is_active' => true,
                        'published_at' => now(),
                    ],
                );

                if ($sample['slug'] === 'demo-meera-iyer' && $staff && $profile->user_id !== $staff->id) {
                    $profile->forceFill(['user_id' => $staff->id])->save();
                }

                if ($profile->wasRecentlyCreated) {
                    $this->seedDetails($profile, $sample);
                }

                return $profile;
            });

            if ($portraits === [] || $profile->trashed() || $profile->email !== $sample['email'] || $profile->currentPhoto()) {
                continue;
            }

            $matchingPortrait = $portraitDirectory.'/'.$sample['slug'].'.jpg';
            $portrait = is_file($matchingPortrait) ? $matchingPortrait : Arr::random($portraits);

            $profile->addMedia($portrait)->preservingOriginal()->toMediaCollection(
                FacultyProfile::PHOTO_COLLECTION,
                FacultyProfile::PHOTO_DISK,
            );
        }
    }

    private function seedDetails(FacultyProfile $profile, array $sample): void
    {
        foreach ($sample['education'] as $order => [$degree, $field, $institution, $year]) {
            $profile->qualifications()->create([
                'degree' => $degree,
                'field_of_study' => $field,
                'institution' => $institution,
                'completion_year' => $year,
                'sort_order' => $order,
            ]);
        }

        foreach ($sample['interests'] as $order => $interest) {
            $profile->researchInterests()->create([
                'name' => $interest,
                'normalized_name' => Str::lower($interest),
                'sort_order' => $order,
            ]);
        }

        foreach ($sample['experience'] as $order => [$title, $institution, $department, $start, $end, $description]) {
            $profile->experiences()->create([
                'job_title' => $title,
                'institution' => $institution,
                'department' => $department,
                'start_date' => $start,
                'end_date' => $end,
                'is_current' => $end === null,
                'description' => $description,
                'sort_order' => $order,
            ]);
        }
    }

    private function profiles(): array
    {
        return [
            [
                'slug' => 'demo-meera-iyer',
                'name' => 'Dr. Meera Iyer',
                'email' => 'meera.iyer@example.test',
                'area' => 'information-systems',
                'designation' => 'Associate Professor',
                'bio' => 'Dr. Iyer studies how public agencies design and evaluate digital services. Her work combines usability research and field studies, and she teaches data visualization and human-computer interaction.',
                'education' => [
                    ['PhD', 'Information Systems', 'Western Lakes University', 2016],
                    ['MSc', 'Computer Science', 'Meridian Technical University', 2010],
                ],
                'interests' => ['Human-computer interaction', 'Digital public services', 'Accessible data visualization'],
                'experience' => [
                    ['Associate Professor', 'Northstar Institute', 'Information Systems', '2021-07-01', null, 'Teaches graduate courses in data visualization and supervises service-design projects.'],
                    ['Assistant Professor', 'Western Lakes University', 'Computing', '2016-08-01', '2021-06-30', 'Coordinated a usability lab and evaluated accessibility in community services.'],
                ],
            ],
            [
                'slug' => 'demo-dev-malhotra',
                'name' => 'Dr. Dev Malhotra',
                'email' => 'dev.malhotra@example.test',
                'area' => 'economics',
                'designation' => 'Professor',
                'bio' => 'Dr. Malhotra researches labour markets and urban transport, with a focus on how commuting costs shape access to employment. He teaches applied econometrics and public economics.',
                'education' => [
                    ['PhD', 'Economics', 'Eastbridge University', 2009],
                    ['MA', 'Economics', 'Western Lakes University', 2004],
                ],
                'interests' => ['Labour economics', 'Urban mobility', 'Applied econometrics'],
                'experience' => [
                    ['Professor', 'Northstar Institute', 'Economics', '2019-07-01', null, 'Leads a graduate policy seminar and mentors students working with city-level datasets.'],
                    ['Research Economist', 'Harbour Policy Centre', 'Urban Policy', '2009-09-01', '2019-06-30', 'Designed evaluations of transport access and employment programmes.'],
                ],
            ],
            [
                'slug' => 'demo-leena-fernandes',
                'name' => 'Dr. Leena Fernandes',
                'email' => 'leena.fernandes@example.test',
                'area' => 'organizational-behaviour',
                'designation' => 'Assistant Professor',
                'bio' => 'Dr. Fernandes examines how teams learn from setbacks and how managers support employee voice. In class she uses interviews and workplace simulations to connect organisational research with everyday decisions.',
                'education' => [
                    ['PhD', 'Organisational Psychology', 'Meridian Technical University', 2020],
                    ['MA', 'Psychology', 'Eastbridge University', 2014],
                ],
                'interests' => ['Team learning', 'Employee voice', 'Psychological safety'],
                'experience' => [
                    ['Assistant Professor', 'Northstar Institute', 'Organizational Behaviour', '2022-07-01', null, 'Teaches organisational behaviour and advises student research on team dynamics.'],
                    ['Postdoctoral Fellow', 'Western Lakes University', 'Work and Organisations', '2020-08-01', '2022-06-30', 'Studied how cross-functional teams share feedback after project reviews.'],
                ],
            ],
            ...$this->additionalProfiles(),
        ];
    }

    private function additionalProfiles(): array
    {
        $roster = [
            ['Ananya Rao', 'economics', 'Associate Professor', 'Applied Economics', 2015, 'household saving', 'consumer credit', 'how irregular income affects saving and borrowing decisions'],
            ['Arjun Menon', 'economics', 'Assistant Professor', 'Development Economics', 2020, 'rural labour markets', 'programme evaluation', 'how seasonal employment programmes affect household earnings'],
            ['Kavya Sen', 'economics', 'Professor', 'Public Economics', 2011, 'municipal finance', 'fiscal decentralisation', 'how local governments fund and deliver public services'],
            ['Nikhil Das', 'economics', 'Assistant Professor', 'Environmental Economics', 2021, 'energy demand', 'carbon pricing', 'how energy tariffs influence household consumption'],
            ['Zoya Sheikh', 'economics', 'Associate Professor', 'International Economics', 2016, 'trade policy', 'supply chains', 'how small exporters adjust to changes in trade costs'],
            ['Aditi Kapoor', 'finance-and-accounting', 'Associate Professor', 'Accounting', 2015, 'financial disclosure', 'corporate governance', 'how annual report disclosures influence investor decisions'],
            ['Dhruv Shah', 'finance-and-accounting', 'Assistant Professor', 'Finance', 2021, 'household finance', 'financial inclusion', 'how first-time investors choose among savings products'],
            ['Farah Ali', 'finance-and-accounting', 'Professor', 'Corporate Finance', 2010, 'capital structure', 'credit risk', 'how companies adjust borrowing when credit conditions tighten'],
            ['Mihir Kulkarni', 'finance-and-accounting', 'Associate Professor', 'Management Accounting', 2017, 'performance measurement', 'cost allocation', 'how managers use budget information to make operating decisions'],
            ['Sonal Desai', 'finance-and-accounting', 'Assistant Professor', 'Financial Economics', 2022, 'market liquidity', 'asset pricing', 'how trading conditions change around major company announcements'],
            ['Ishaan Pillai', 'information-systems', 'Assistant Professor', 'Information Systems', 2020, 'data quality', 'workflow design', 'how organisations detect and resolve problems in shared data'],
            ['Naina Sethi', 'information-systems', 'Associate Professor', 'Human-Computer Interaction', 2016, 'inclusive design', 'user research', 'how interface design affects access to online services'],
            ['Rohan Dutta', 'information-systems', 'Professor', 'Computer Science', 2009, 'data governance', 'information architecture', 'how institutions organise data for reuse across departments'],
            ['Tara Krishnan', 'information-systems', 'Assistant Professor', 'Information Management', 2023, 'digital records', 'process automation', 'how teams redesign paper-based administrative workflows'],
            ['Avni Bhat', 'marketing', 'Associate Professor', 'Marketing', 2016, 'consumer choice', 'pricing', 'how shoppers compare subscription offers and one-time purchases'],
            ['Kabir Anand', 'marketing', 'Assistant Professor', 'Marketing Analytics', 2021, 'marketing experiments', 'customer retention', 'how teams measure the effects of customer retention campaigns'],
            ['Maya Roy', 'marketing', 'Professor', 'Consumer Behaviour', 2010, 'brand trust', 'consumer decision-making', 'how consumers decide whether to trust product claims'],
            ['Samir Ahmed', 'marketing', 'Associate Professor', 'Marketing Strategy', 2015, 'retail strategy', 'sales channels', 'how retailers coordinate online and in-store services'],
            ['Vidya Nair', 'marketing', 'Assistant Professor', 'Marketing', 2022, 'service quality', 'customer feedback', 'how service teams turn customer feedback into practical improvements'],
            ['Diya Thomas', 'organizational-behaviour', 'Assistant Professor', 'Organisational Psychology', 2022, 'workplace wellbeing', 'job design', 'how teams manage workload during periods of rapid change'],
            ['Harish Verma', 'organizational-behaviour', 'Professor', 'Organisational Behaviour', 2008, 'leadership development', 'organisational change', 'how managers build trust when leading organisational change'],
            ['Ritu Joshi', 'organizational-behaviour', 'Associate Professor', 'Industrial Relations', 2015, 'workplace negotiation', 'employee participation', 'how employee consultation shapes decisions about workplace practices'],
        ];

        return array_map(function (array $entry): array {
            [$name, $area, $designation, $field, $year, $interest, $secondInterest, $research] = $entry;
            $slug = Str::slug($name);
            $joined = ($year + 2).'-07-01';

            return [
                'slug' => 'demo-'.$slug,
                'name' => 'Dr. '.$name,
                'email' => str_replace('-', '.', $slug).'@example.test',
                'area' => $area,
                'designation' => $designation,
                'bio' => 'Dr. '.Str::afterLast($name, ' ')." studies {$research}. Their teaching covers {$interest} and {$secondInterest}.",
                'education' => [
                    ['PhD', $field, 'Eastbridge University', $year],
                ],
                'interests' => [Str::ucfirst($interest), Str::ucfirst($secondInterest)],
                'experience' => [
                    [$designation, 'Northstar Institute', null, $joined, null, "Teaches {$interest} and supervises student research in {$secondInterest}."],
                    ['Research Fellow', 'Eastbridge University', null, $year.'-07-01', ($year + 2).'-06-30', "Conducted research on {$research}."],
                ],
            ];
        }, $roster);
    }
}
