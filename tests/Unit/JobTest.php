<?php

namespace Tests\Unit;

use App\Models\Employer;
use App\Models\Job;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class JobTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that a job belongs to an employer.
     */
    public function test_it_belongs_to_an_employer(): void
    {
        // Arrange
        $employer = Employer::factory()->create();
        $job = Job::factory()->create([
            'employer_id' => $employer->id
        ]);

        // Assert
        $this->assertTrue($job->employer->is($employer));
    }

    public function test_can_have_tags(): void{

        $job = Job::factory()->create();
        $job->tag('Featured');
        
        $this->assertCount(1, $job->tags);
    }
}
