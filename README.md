++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
# Staff Accommodation and Room Allocation Management System (SAMS)
MAINSTREAM ENERGY SOLUTIONS LIMITED, KAINJI / JEBBA HYDRO POWER PLANT

## Live Application

Access the SAMS application using the link below:

**[Click here to access SAMS Login Page](https://meslaccomodation.dahstack.com/login)**

## Project Description

SAMS is a web-based application designed to automate staff accommodation requests, room allocation, occupancy tracking and accommodation record management.

## Technologies Used

- HTML
- CSS
- JavaScript
- PHP
- MySQL
- GitHub for version control
+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
  # automation-of-staff-accommodation-and-room-allocation-management-system
Automation of staff management and room allocation management system. A case study of Kainji and Jebba Hydro Power Plant.
This is the readme file PHASE 1 – Project Setup

Tasks:

* Create Laravel project.
* Configure environment.
* Install Breeze.
* Configure database.
* Install Spatie Permission.
* Install Activity Log package.
* Configure queues.

Deliverables:

* Authentication working.
* Roles seeded.

⸻

PHASE 2 – Database Design

Tables:

users
staff
departments
buildings
rooms
accommodation_requests
allocations
complaints
notifications
activity_logs

⸻

users

Fields:

* id
* name
* email
* password
* role
* timestamps

⸻

staff

Fields:

* id
* user_id
* staff_number
* department_id
* designation
* employment_status
* gender
* phone
* location
* timestamps

⸻

departments

Fields:

* id
* name

⸻

buildings

Fields:

* id
* name
* location

⸻

rooms

Fields:

* id
* building_id
* room_number
* floor
* room_type
* capacity
* occupancy
* status

Statuses:

* Available
* Occupied
* Reserved
* Maintenance

⸻

accommodation_requests

Fields:

* id
* staff_id
* preferred_location
* reason
* check_in_date
* check_out_date
* purpose
* status
* reviewed_by
* reviewed_at
* remarks
* timestamps

Statuses:

* Pending
* Approved
* Rejected
* Allocated

⸻

allocations

Fields:

* id
* staff_id
* room_id
* request_id
* allocation_date
* end_date
* allocated_by
* status
* timestamps

Statuses:

* Active
* Transferred
* Completed

⸻

complaints

Fields:

* id
* staff_id
* location
* priority
* category
* complaint
* status
* resolved_at
* resolved_by

Priority:

* Low
* Medium
* High

Status:

* Open
* In Progress
* Resolved

⸻

PHASE 3 – Staff Module

Features:

* Register staff.
* Edit staff details.
* Search staff.
* View staff profile.
* Activate/deactivate staff.

Acceptance Criteria:

* Staff can be created.
* Staff records searchable.

⸻

PHASE 4 – Room Management Module

Features:

* Create rooms.
* Edit rooms.
* Delete rooms.
* View room occupancy.
* Filter rooms.

Validation Rules:

* Room number unique per building.
* Capacity must be greater than zero.

Acceptance Criteria:

* Rooms accurately track occupancy.

⸻

PHASE 5 – Accommodation Request Module

Workflow:

Staff Login
↓

Submit Request
↓

System Validates Request
↓

Request Status = Pending
↓

Accommodation Manager Reviews
↓

Approve / Reject
↓

Notify Staff

Validation:

* Staff must not have active allocation.
* Check-in date required.
* Check-out date required.

Acceptance Criteria:

* Requests tracked successfully.

⸻

PHASE 6 – Room Allocation Engine

Allocation Algorithm:

1. Receive approved request.
2. Retrieve available rooms.
3. Filter by:
    * location
    * room type
    * availability.
4. Select room with free capacity.
5. Create allocation record.
6. Increment room occupancy.
7. Update request status.
8. Notify staff.
9. Log activity.
