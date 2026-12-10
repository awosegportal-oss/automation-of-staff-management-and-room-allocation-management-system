<?php

namespace Tests\Feature;

use App\Enums\AccommodationRequestStatus;
use App\Enums\ComplaintPriority;
use App\Enums\ComplaintStatus;
use App\Enums\RoomStatus;
use App\Enums\UserRole;
use App\Models\AccommodationCategory;
use App\Models\AccommodationRequest;
use App\Models\Complaint;
use App\Models\House;
use App\Models\Room;
use App\Models\User;
use App\Services\AccommodationAllocationService;
use App\Services\ComplaintService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffTest extends TestCase
{
    use RefreshDatabase;

    protected User $staff;
    protected AccommodationCategory $category;
    protected House $house;
    protected Room $room;

    protected function setUp(): void
    {
        parent::setUp();

        $this->staff = User::factory()->create(['role' => UserRole::Staff, 'email_verified_at' => now()]);

        $this->category = AccommodationCategory::create(['name' => 'Standard']);

        $this->house = House::create([
            'accommodation_category_id' => $this->category->id,
            'name' => 'Test House',
            'location' => 'Jebba',
        ]);

        $this->room = Room::create([
            'house_id' => $this->house->id,
            'number' => 'Room 1',
            'capacity' => 1,
            'status' => RoomStatus::Vacant,
        ]);
    }

    public function test_staff_can_submit_accommodation_request(): void
    {
        $this->actingAs($this->staff);

        $response = $this->post('/staff/requests', [
            'accommodation_category_id' => $this->category->id,
            'preferred_location' => 'Jebba',
            'number_of_days' => 3,
            'purpose_of_visit' => 'Official assignment',
            'check_in_date' => now()->addDays(2)->format('Y-m-d'),
            'check_out_date' => now()->addDays(5)->format('Y-m-d'),
        ]);

        $response->assertRedirect(route('staff.requests.index'));
        $this->assertDatabaseHas('accommodation_requests', [
            'user_id' => $this->staff->id,
            'status' => 'pending_approval',
        ]);
    }

    public function test_staff_can_view_own_requests(): void
    {
        $this->actingAs($this->staff);

        AccommodationRequest::create([
            'user_id' => $this->staff->id,
            'preferred_location' => 'Jebba',
            'number_of_days' => 2,
            'purpose_of_visit' => 'Meeting',
            'check_in_date' => '2026-07-01',
            'check_out_date' => '2026-07-03',
            'status' => AccommodationRequestStatus::PendingApproval,
        ]);

        $response = $this->get('/staff/requests');
        $response->assertStatus(200);
        $response->assertSee('Jebba');
    }

    public function test_staff_cannot_view_other_users_requests(): void
    {
        $otherUser = User::factory()->create(['role' => UserRole::Staff]);
        $req = AccommodationRequest::create([
            'user_id' => $otherUser->id,
            'preferred_location' => 'Jebba',
            'number_of_days' => 2,
            'purpose_of_visit' => 'Meeting',
            'check_in_date' => '2026-07-01',
            'check_out_date' => '2026-07-03',
            'status' => AccommodationRequestStatus::PendingApproval,
        ]);

        $this->actingAs($this->staff);
        $response = $this->get("/staff/requests/{$req->id}");
        $response->assertStatus(403);
    }

    public function test_staff_can_submit_complaint(): void
    {
        $this->actingAs($this->staff);

        $response = $this->post('/staff/complaints', [
            'location' => 'Jebba',
            'category' => 'Plumbing',
            'priority' => ComplaintPriority::High->value,
            'description' => 'Water leak in room',
        ]);

        $response->assertRedirect(route('staff.complaints.index'));
        $this->assertDatabaseHas('complaints', [
            'user_id' => $this->staff->id,
            'status' => 'open',
        ]);
    }

    public function test_staff_can_view_own_complaints(): void
    {
        $this->actingAs($this->staff);

        Complaint::create([
            'user_id' => $this->staff->id,
            'location' => 'Jebba',
            'category' => 'Electricity',
            'priority' => ComplaintPriority::Medium,
            'description' => 'No power',
            'status' => ComplaintStatus::Open,
        ]);

        $response = $this->get('/staff/complaints');
        $response->assertStatus(200);
        $response->assertSee('Electricity');
    }

    public function test_staff_cannot_access_admin_routes(): void
    {
        $this->actingAs($this->staff);

        $response = $this->get('/admin/users');
        $response->assertStatus(403);
    }

    public function test_accommodation_request_validation_requires_fields(): void
    {
        $this->actingAs($this->staff);

        $response = $this->post('/staff/requests', []);
        $response->assertSessionHasErrors(['accommodation_category_id', 'preferred_location', 'number_of_days', 'purpose_of_visit', 'check_in_date', 'check_out_date']);
    }
}
