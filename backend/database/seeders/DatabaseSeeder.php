<?php

namespace Database\Seeders;

use App\Models\Goal;
use App\Models\Requirement;
use App\Models\RequirementSource;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed REQUISITO's normalized database in strict parent-to-child FK order.
     *
     * Civic truthfulness rule:
     * - Starter records mirror src/data/*.json verbatim (preserving `unverified` status).
     * - Factory records are explicitly marked `is_demo = true` and `unverified`.
     */
    public function run(): void
    {
        // 1. Seed authentic REQUISITO reference parent records (goals)
        $firstJob = Goal::updateOrCreate(
            ['slug' => 'first-job'],
            [
                'title' => 'First Job',
                'description' => 'Prepare for employer onboarding and understand which registration steps depend on your employment status.',
                'category' => 'Employment and career',
                'audience' => 'Students, fresh graduates, and first-time employees. Employer requests and government registration steps depend on the role and employment arrangement.',
                'agency' => 'Employers and relevant government agencies',
                'verification_status' => 'unverified',
                'is_demo' => false,
                'is_sample' => false,
            ]
        );

        $healthCard = Goal::updateOrCreate(
            ['slug' => 'davao-city-health-card'],
            [
                'title' => 'Davao City Health Card',
                'description' => 'Review the health-card requirements reported in a City Health Office announcement and confirm the current process.',
                'category' => 'Employment and career',
                'audience' => 'Workers in Davao City, subject to confirmation of the current health-card rules and occupational category.',
                'agency' => 'Davao City City Health Office',
                'verification_status' => 'unverified',
                'is_demo' => false,
                'is_sample' => false,
            ]
        );

        // 2. Seed authentic REQUISITO reference source citations (M:N parent)
        $ra11261 = RequirementSource::updateOrCreate(
            ['source_key' => 'ra11261-first-time-jobseekers-act'],
            [
                'agency' => 'Congress of the Philippines / Official Gazette',
                'title' => 'Republic Act No. 11261 — First Time Jobseekers Assistance Act',
                'url' => 'https://www.officialgazette.gov.ph/2019/04/10/republic-act-no-11261/',
                'evidence_type' => 'Official Gazette publication page and linked PDF; article metadata reviewed',
                'statement_date' => '2019-04-10',
                'effective_date' => null,
                'last_checked_at' => '2026-10-26',
                'verification_status' => 'unverified',
                'limitations' => 'Official Gazette article metadata reviewed; independent reviewer must inspect the full official PDF before approval.',
            ]
        );

        $choSource = RequirementSource::updateOrCreate(
            ['source_key' => 'davao-cho-health-card-2026'],
            [
                'agency' => 'Davao City Information Office / City Health Office',
                'title' => 'Health card issuance starts January 7',
                'url' => 'https://davaocity.gov.ph/health/health-card-issuance-starts-january-7/',
                'evidence_type' => 'dated official announcement',
                'statement_date' => '2026-01-06',
                'effective_date' => '2026-01-07',
                'last_checked_at' => '2026-10-26',
                'verification_status' => 'unverified',
                'limitations' => 'Dated announcement, not current confirmation; current requirements, fees, and schedules require two-person review.',
            ]
        );

        // 3. Seed dependent child records (requirements) referencing valid goal_id FKs
        $birthCert = Requirement::updateOrCreate(
            ['slug' => 'first-job-birth-certificate'],
            [
                'goal_id' => $firstJob->id,
                'title' => 'Birth certificate',
                'description' => 'Employer-dependent document request. This catalog has no evidence that a birth certificate is required for every first job.',
                'notes' => 'Keep this item only if your employer requests it, and confirm the accepted issuing authority and format before ordering.',
                'guide_instructions' => 'A birth certificate is not confirmed as a universal first-job requirement. Ask your employer which issuing authority and format it accepts before ordering.',
                'requirement_type' => 'conditional',
                'copies' => null,
                'validity_months' => null,
                'time_sensitive' => false,
                'source_url' => $ra11261->url,
                'application_url' => null,
                'verification_status' => 'unverified',
                'last_verified_at' => null,
                'revision' => 5,
                'condition_rules' => ['employerRequestedBirthCertificate' => 'yes'],
                'is_demo' => false,
            ]
        );

        $chestXray = Requirement::updateOrCreate(
            ['slug' => 'health-card-chest-x-ray'],
            [
                'goal_id' => $healthCard->id,
                'title' => 'Chest x-ray',
                'description' => 'A chest x-ray is listed as a health card requirement.',
                'notes' => 'A January 2026 City Health Office announcement lists this with a six-month validity window. Confirm current requirements with the City Health Office.',
                'guide_instructions' => 'Confirm the current requirement, accepted providers, and acceptable result format with the City Health Office before arranging or paying for a test.',
                'requirement_type' => 'mandatory',
                'copies' => null,
                'validity_months' => 6,
                'time_sensitive' => true,
                'source_url' => $choSource->url,
                'application_url' => null,
                'verification_status' => 'unverified',
                'last_verified_at' => null,
                'revision' => 1,
                'condition_rules' => ['workLocationDavao' => 'yes'],
                'is_demo' => false,
            ]
        );

        // 4. Attach M:N source citation links safely (idempotent pivot insert)
        $birthCert->sources()->syncWithoutDetaching([$ra11261->id]);
        $chestXray->sources()->syncWithoutDetaching([$choSource->id]);

        // 5. Generate clearly labeled synthetic demonstration test rows via Model Factories
        Goal::factory()
            ->count(3)
            ->has(Requirement::factory()->count(4), 'requirements')
            ->create();
    }
}
