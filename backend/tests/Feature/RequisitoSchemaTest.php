<?php

namespace Tests\Feature;

use App\Models\Goal;
use App\Models\Requirement;
use App\Models\RequirementSource;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RequisitoSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_populates_normalized_tables_and_relationships(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('goals', 5);
        $this->assertDatabaseCount('requirements', 14);
        $this->assertDatabaseCount('requirement_sources', 2);
        $this->assertDatabaseCount('requirement_source_links', 2);

        // Verify authentic starter parent-child and M:N Eloquent relationships
        $firstJob = Goal::where('slug', 'first-job')->with('requirements.sources')->firstOrFail();
        $this->assertFalse($firstJob->is_demo);
        $this->assertSame('unverified', $firstJob->verification_status);
        $this->assertCount(1, $firstJob->requirements);

        $birthCert = $firstJob->requirements->first();
        $this->assertSame('first-job-birth-certificate', $birthCert->slug);
        $this->assertSame(['employerRequestedBirthCertificate' => 'yes'], $birthCert->condition_rules);
        $this->assertSame($firstJob->id, $birthCert->goal->id);
        $this->assertCount(1, $birthCert->sources);
        $this->assertSame('ra11261-first-time-jobseekers-act', $birthCert->sources->first()->source_key);

        // Verify reverse M:N relationship from RequirementSource to Requirement
        $choSource = RequirementSource::where('source_key', 'davao-cho-health-card-2026')
            ->with('requirements')
            ->firstOrFail();
        $this->assertCount(1, $choSource->requirements);
        $this->assertSame('health-card-chest-x-ray', $choSource->requirements->first()->slug);

        // Verify civic truthfulness rule: zero synthetic demo rows are marked verified
        $this->assertSame(
            0,
            Goal::where('is_demo', true)->where('verification_status', 'verified')->count()
        );
        $this->assertSame(
            0,
            Requirement::where('is_demo', true)
                ->where(fn ($q) => $q->where('verification_status', 'verified')->orWhereNotNull('last_verified_at'))
                ->count()
        );
    }
}
