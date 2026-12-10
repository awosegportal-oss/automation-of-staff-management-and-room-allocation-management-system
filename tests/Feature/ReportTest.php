<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\AccommodationCategory;
use App\Models\House;
use App\Models\Room;
use App\Models\User;
use App\Services\ReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => UserRole::SuperAdmin,
            'email_verified_at' => now(),
        ]);

        $category = AccommodationCategory::create(['name' => 'Standard']);

        $house = House::create([
            'accommodation_category_id' => $category->id,
            'name' => 'Test House',
            'location' => 'Jebba',
        ]);

        Room::create([
            'house_id' => $house->id,
            'number' => 'Room 1',
            'capacity' => 1,
            'status' => 'vacant',
        ]);
    }

    public function test_admin_can_view_reports_page(): void
    {
        $this->actingAs($this->admin);

        $response = $this->get('/admin/reports');
        $response->assertStatus(200);
        $response->assertSee('Accommodation Requests Report');
    }

    public function test_admin_can_generate_excel_report(): void
    {
        $this->actingAs($this->admin);

        $response = $this->get('/admin/reports/room_occupancy?format=xlsx');
        $response->assertStatus(200);
        $response->assertDownload();
    }

    public function test_admin_can_generate_pdf_report(): void
    {
        $this->actingAs($this->admin);

        $response = $this->get('/admin/reports/room_occupancy?format=pdf');
        $response->assertStatus(200);
        $response->assertDownload();
    }

    public function test_report_service_returns_all_types(): void
    {
        $service = app(ReportService::class);
        $definitions = $service->definitions();

        $this->assertCount(6, $definitions);
        $this->assertArrayHasKey('accommodation_requests', $definitions);
        $this->assertArrayHasKey('room_occupancy', $definitions);
        $this->assertArrayHasKey('audit_trail', $definitions);
    }

    public function test_staff_cannot_access_reports(): void
    {
        $staff = User::factory()->create([
            'role' => UserRole::Staff,
            'email_verified_at' => now(),
        ]);

        $this->actingAs($staff);

        $response = $this->get('/admin/reports');
        $response->assertStatus(403);
    }
}
