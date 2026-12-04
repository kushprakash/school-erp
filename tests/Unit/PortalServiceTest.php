<?php

namespace Tests\Unit;

use App\Http\Controllers\Api\School\PortalApiController;
use App\Models\School;
use App\Services\FeeCalculationService;
use App\Services\PortalBirthdayService;
use Tests\TestCase;

class PortalServiceTest extends TestCase
{
    public function test_portal_birthday_service_resolves_valid_school_timezone(): void
    {
        $service = new PortalBirthdayService();
        $school = new School(['school_code' => 'TEST1', 'school_name' => 'Test School']);

        $this->assertSame('Asia/Kolkata', $service->resolveSchoolTimezone($school, []));
        $this->assertSame('America/New_York', $service->resolveSchoolTimezone($school, ['timezone' => 'America/New_York']));
        $this->assertSame('Asia/Kolkata', $service->resolveSchoolTimezone($school, ['timezone' => 'Invalid/Timezone']));
    }

    public function test_portal_achievements_strictly_reflect_real_metrics(): void
    {
        $controller = new PortalApiController(new FeeCalculationService(), new PortalBirthdayService());
        $method = new \ReflectionMethod($controller, 'buildAchievements');
        $method->setAccessible(true);

        // Low/empty records yield zero fake badges
        $emptyBadges = $method->invoke(
            $controller,
            ['overall_summary' => ['percentage' => 60, 'total' => 2]],
            ['summary' => ['overall_percentage' => 55, 'latest_class_rank' => 8, 'improvement_delta' => 1], 'subject_performance' => []],
            ['summary' => ['completion_pct' => 50, 'total' => 4]]
        );
        $this->assertCount(0, $emptyBadges);

        // Qualifying records unlock exact corresponding badges
        $earned = $method->invoke(
            $controller,
            ['overall_summary' => ['percentage' => 95, 'total' => 20]],
            [
                'summary' => ['overall_percentage' => 89, 'latest_class_rank' => 2, 'improvement_delta' => 6.5],
                'subject_performance' => [['subject_id' => 1, 'subject' => 'Mathematics', 'average_percentage' => 94]],
            ],
            ['summary' => ['completion_pct' => 90, 'total' => 5]]
        );

        $keys = array_column($earned, 'key');
        $this->assertContains('attendance_champion', $keys);
        $this->assertContains('academic_excellence', $keys);
        $this->assertContains('top_performer', $keys);
        $this->assertContains('homework_star', $keys);
        $this->assertContains('monthly_star', $keys);
        $this->assertContains('subject_master_1', $keys);
    }

    public function test_portal_endpoints_require_authentication_and_validate_login(): void
    {
        $this->withoutMiddleware(\App\Http\Middleware\TenantDatabaseResolver::class);

        $this->postJson('/api/portal/login', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['login_type', 'identifier', 'password']);

        $this->getJson('/api/portal/me')->assertStatus(401);
        $this->getJson('/api/portal/dashboard')->assertStatus(401);
        $this->postJson('/api/portal/leaves', [])->assertStatus(401);
        $this->postJson('/api/portal/complaints', [])->assertStatus(401);
        $this->postJson('/api/portal/notifications/read', [])->assertStatus(401);
        $this->getJson('/api/portal/receipt/1')->assertStatus(401);
        $this->getJson('/api/portal/report-card/1')->assertStatus(401);

        $this->getJson('/api/school/attendance/student-leaves')->assertStatus(401);
        $this->getJson('/api/school/attendance/holidays')->assertStatus(401);
    }
}
