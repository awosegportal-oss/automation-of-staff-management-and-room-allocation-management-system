<?php

namespace Tests\Feature;

use App\Enums\AccommodationRequestStatus;
use App\Enums\UserRole;
use App\Models\AccommodationCategory;
use App\Models\AccommodationRequest;
use App\Models\Complaint;
use App\Models\House;
use App\Models\Room;
use App\Models\User;
use App\Services\AccommodationAllocationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $staff;
    protected AccommodationCategory $category;
    protected House $house;
    protected Room $room;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => UserRole::SuperAdmin,
            'email_verified_at' => now(),
        ]);

        $this->staff = User::factory()->create([
            'role' => UserRole::Staff,
            'email_verified_at' => now(),
        ]);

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
            'status' => 'vacant',
        ]);
    }

    public function test_admin_can_register_staff(): void
    {
        $this->actingAs($this->admin);

        $response = $this->post('/admin/users', [
            'name' => 'New Staff',
            'staff_id' => 'ST100',
            'email' => 'newstaff@test.com',
            'department' => 'Admin',
            'grade_level' => 'GL 08',
            'phone_number' => '08012345678',
            'gender' => 'Male',
            'location' => 'Jebba',
            'role' => UserRole::Staff->value,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['email' => 'newstaff@test.com']);
    }

    public function test_admin_can_view_all_requests(): void
    {
        $this->actingAs($this->admin);

        $response = $this->get('/admin/requests');
        $response->assertStatus(200);
    }

    public function test_admin_can_approve_request(): void
    {
        $request = AccommodationRequest::create([
            'user_id' => $this->staff->id,
            'accommodation_category_id' => $this->category->id,
            'preferred_location' => 'Jebba',
            'number_of_days' => 3,
            'purpose_of_visit' => 'Official',
            'check_in_date' => now()->addDays(2),
            'check_out_date' => now()->addDays(5),
            'status' => AccommodationRequestStatus::PendingApproval,
        ]);

        $this->actingAs($this->admin);

        $response = $this->put("/admin/requests/{$request->id}/status", [
            'status' => 'approved',
            'room_id' => $this->room->id,
            'admin_notes' => 'Approved.',
        ]);

        $response->assertRedirect(route('admin.requests.index'));
        $this->assertDatabaseHas('accommodation_requests', [
            'id' => $request->id,
            'status' => 'approved',
            'room_id' => $this->room->id,
        ]);
    }

    public function test_admin_can_reject_request(): void
    {
        $request = AccommodationRequest::create([
            'user_id' => $this->staff->id,
            'accommodation_category_id' => $this->category->id,
            'preferred_location' => 'Jebba',
            'number_of_days' => 2,
            'purpose_of_visit' => 'Meeting',
            'check_in_date' => '2026-07-01',
            'check_out_date' => '2026-07-03',
            'status' => AccommodationRequestStatus::PendingApproval,
        ]);

        $this->actingAs($this->admin);

        $response = $this->put("/admin/requests/{$request->id}/status", [
            'status' => 'rejected',
            'rejection_reason' => 'No rooms available.',
        ]);

        $response->assertRedirect(route('admin.requests.index'));
        $this->assertDatabaseHas('accommodation_requests', [
            'id' => $request->id,
            'status' => 'rejected',
        ]);
    }

    public function test_admin_can_update_complaint_status(): void
    {
        $complaint = Complaint::create([
            'user_id' => $this->staff->id,
            'location' => 'Jebba',
            'category' => 'Plumbing',
            'priority' => 'medium',
            'description' => 'Test complaint',
            'status' => 'open',
        ]);

        $this->actingAs($this->admin);

        $response = $this->put("/admin/complaints/{$complaint->id}", [
            'status' => 'resolved',
            'resolution' => 'Fixed the leak.',
        ]);

        $response->assertRedirect(route('admin.complaints.index'));
        $this->assertDatabaseHas('complaints', [
            'id' => $complaint->id,
            'status' => 'resolved',
        ]);
    }

    public function test_staff_cannot_approve_requests(): void
    {
        $this->actingAs($this->staff);

        $response = $this->get('/admin/requests');
        $response->assertStatus(403);
    }

    public function test_room_prevents_double_allocation(): void
    {
        // Create first approved request for the room
        AccommodationRequest::create([
            'user_id' => $this->staff->id,
            'house_id' => $this->house->id,
            'room_id' => $this->room->id,
            'preferred_location' => 'Jebba',
            'number_of_days' => 5,
            'purpose_of_visit' => 'First',
            'check_in_date' => '2026-07-01',
            'check_out_date' => '2026-07-06',
            'status' => AccommodationRequestStatus::Approved,
        ]);

        // Create another request for same dates
        $secondRequest = AccommodationRequest::create([
            'user_id' => $this->staff->id,
            'accommodation_category_id' => $this->category->id,
            'preferred_location' => 'Jebba',
            'number_of_days' => 3,
            'purpose_of_visit' => 'Second',
            'check_in_date' => '2026-07-02',
            'check_out_date' => '2026-07-05',
            'status' => AccommodationRequestStatus::PendingApproval,
        ]);

        $this->actingAs($this->admin);

        $service = app(AccommodationAllocationService::class);
        $available = $service->availableRooms($secondRequest);
        $this->assertFalse($available->contains('id', $this->room->id));
    }

    public function test_admin_can_create_category(): void
    {
        $this->actingAs($this->admin);

        $response = $this->post('/admin/categories', [
            'name' => 'Executive Suite',
            'description' => 'High-end rooms',
            'is_active' => true,
        ]);

        $response->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('accommodation_categories', ['name' => 'Executive Suite']);
    }

    public function test_admin_can_create_room(): void
    {
        $this->actingAs($this->admin);

        $response = $this->post('/admin/rooms', [
            'house_id' => $this->house->id,
            'number' => 'Room 5',
            'capacity' => 2,
            'status' => 'vacant',
        ]);

        $response->assertRedirect(route('admin.rooms.index'));
        $this->assertDatabaseHas('rooms', ['number' => 'Room 5', 'house_id' => $this->house->id]);
    }
}
