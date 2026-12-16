<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Dog;
use App\Models\ImpoundRecord;
use App\Models\AdoptionRequest;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\DatabaseMigrations;

class DashboardViewTest extends TestCase
{
    use DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_dashboard_displays_live_dog_and_user_statistics(): void
    {
        $admin = User::where('username', 'admin')->first();
        $this->actingAs($admin);

        $response = $this->get(route('admin.dashboard'));
        $response->assertStatus(200);

        $response->assertOk();
        $response->assertSee('Welcome back, Super Admin');
        $response->assertSee('BarkTrace Dog Adoption System');
        $response->assertSee('ADMINISTRATION');
        $response->assertSee('Dashboard');
        $response->assertSee('Dog Management');
        $response->assertSee('Impound Records');
        $response->assertSee('Adoption Requests');
        $response->assertSee('User Management');
        $response->assertSee('Total Dogs');
        $response->assertSee('Impounded Dogs');
        $response->assertSee('Available Dogs');
        $response->assertSee('Adopted Dogs');
        $response->assertSee('Pending Adoption Requests');
        $response->assertSee('Total Users');
    }

    public function test_admin_can_view_a_monthly_summary_report(): void
    {
        $this->travelTo('2010-03-10 12:00:00');
        $admin = User::where('username', 'admin')->firstOrFail();
        $student = User::where('username', 'student1')->firstOrFail();
        $dog = $this->createReportDog('March Dog', '2010-03-10 12:00:00');
        $this->createReportDog('February Dog', '2010-02-28 12:00:00');
        $this->createReportImpound($dog, '2010-03-11');
        $this->createReportApplication($dog, $student, AdoptionRequest::STATUS_PENDING, '2010-03-10 13:00:00');
        $this->createReportApplication($dog, $student, AdoptionRequest::STATUS_APPROVED, '2010-03-15 13:00:00');

        $response = $this->actingAs($admin)
            ->get(route('admin.reports', ['period' => 'month', 'date' => '2010-03-10']));

        $response->assertOk()
            ->assertSee('Monthly Summary')
            ->assertSee('March 01, 2010')
            ->assertSee('March 31, 2010')
            ->assertViewHas('totalDogsAdded', 1)
            ->assertViewHas('totalImpoundRecords', 1)
            ->assertViewHas('totalApplications', 2)
            ->assertViewHas('pendingApplications', 1)
            ->assertViewHas('approvedApplications', 1)
            ->assertViewHas('rejectedApplications', 0);
    }

    public function test_admin_can_view_a_weekly_summary_report(): void
    {
        $this->travelTo('2010-03-10 12:00:00');
        $admin = User::where('username', 'admin')->firstOrFail();
        $student = User::where('username', 'student1')->firstOrFail();
        $dog = $this->createReportDog('This Week Dog', '2010-03-10 12:00:00');
        $this->createReportDog('Previous Week Dog', '2010-03-07 12:00:00');
        $this->createReportImpound($dog, '2010-03-11');
        $this->createReportApplication($dog, $student, AdoptionRequest::STATUS_PENDING, '2010-03-12 13:00:00');

        $response = $this->actingAs($admin)
            ->get(route('admin.reports', ['period' => 'week', 'date' => '2010-03-10']));

        $response->assertOk()
            ->assertSee('Weekly Summary')
            ->assertSee('March 08, 2010')
            ->assertSee('March 14, 2010')
            ->assertViewHas('totalDogsAdded', 1)
            ->assertViewHas('totalImpoundRecords', 1)
            ->assertViewHas('totalApplications', 1)
            ->assertViewHas('pendingApplications', 1);
    }

    public function test_admin_can_download_a_pdf_summary_report(): void
    {
        $this->travelTo('2010-03-10 12:00:00');
        $admin = User::where('username', 'admin')->firstOrFail();

        $response = $this->actingAs($admin)
            ->get(route('admin.reports.pdf', ['period' => 'month', 'date' => '2010-03-10']));

        $response->assertDownload('barktrace-month-report-2010-03-10.pdf')
            ->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }

    public function test_report_filters_reject_an_unknown_period_or_invalid_date(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.reports', ['period' => 'year', 'date' => 'not-a-date']))
            ->assertSessionHasErrors(['period', 'date']);
    }

    private function createReportDog(string $name, string $createdAt): Dog
    {
        $dog = Dog::create([
            'dog_name' => $name,
            'breed' => 'Mixed',
            'color' => 'Brown',
            'gender' => 'Unknown',
            'date_impounded' => '2010-03-01',
            'location_found' => 'Cebu City',
            'dog_status' => 'impounded',
            'capture_location' => 'Cebu City',
            'apprehension_date' => '2010-03-01',
        ]);
        $dog->forceFill(['created_at' => $createdAt])->save();

        return $dog;
    }

    private function createReportImpound(Dog $dog, string $date): void
    {
        ImpoundRecord::create([
            'dog_id' => $dog->id,
            'dog_name' => $dog->dog_name,
            'date_impounded' => $date,
            'location_found' => 'Cebu City',
            'reason_for_impoundment' => 'Report test record.',
        ]);
    }

    private function createReportApplication(Dog $dog, User $student, string $status, string $createdAt): void
    {
        $application = AdoptionRequest::create([
            'user_id' => $student->userid,
            'dog_id' => $dog->id,
            'applicant_name' => $student->full_name,
            'email' => $student->email,
            'contact_number' => '555-0199',
            'address' => 'Cebu City',
            'reason' => 'Report test application.',
            'status' => $status,
        ]);
        $application->forceFill(['created_at' => $createdAt])->save();
    }
}
