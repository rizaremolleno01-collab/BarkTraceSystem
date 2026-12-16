<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Department;
use App\Models\StudentEmployee;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RoleBasedAccessTest extends TestCase
{
    use DatabaseMigrations;

    protected User $admin;
    protected User $employee;
    protected User $student;
    protected Department $dept;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->admin = User::where('username', 'admin')->first();
        $this->employee = User::where('username', 'employee1')->first();
        $this->student = User::where('username', 'student1')->first();
        $this->dept = Department::first();
    }

    public function test_admin_can_perform_full_crud_on_users(): void
    {
        $this->actingAs($this->admin);

        // 1. Index
        $response = $this->get(route('users.index'));
        $response->assertStatus(200);
        $response->assertSee('Active User Accounts');

        // 2. Create form
        $response = $this->get(route('users.create'));
        $response->assertStatus(200);
        $response->assertSee('Add New User');

        // 3. Store
        $username = 'new_emp_' . uniqid();
        $studentId = 'EMP-' . uniqid();
        $response = $this->post(route('users.store'), [
            'username'      => $username,
            'password'      => 'secret123',
            'usertype'      => 'employee',
            'student_id'    => $studentId,
            'name'          => 'Robert',
            'last_name'     => 'Garcia',
            'middlename'    => 'Tan',
            'department_id' => $this->dept->id,
        ]);
        $response->assertRedirect(route('users.index'));

        $newUser = User::where('username', $username)->first();
        $this->assertNotNull($newUser);
        $this->assertEquals('employee', $newUser->usertype);
        $this->assertEquals(1, $newUser->status);

        // 4. Edit form
        $response = $this->get(route('users.edit', $newUser->userid));
        $response->assertStatus(200);
        $response->assertSee($username);

        // 5. Update
        $response = $this->post(route('users.update', $newUser->userid), [
            'username'      => $username,
            'usertype'      => 'employee',
            'student_id'    => $studentId,
            'name'          => 'Roberto',
            'last_name'     => 'Garcia',
            'middlename'    => 'Tan',
            'department_id' => $this->dept->id,
        ]);
        $response->assertRedirect(route('users.index'));
        $newUser->refresh();
        $this->assertEquals('Roberto', $newUser->studentEmployee->name);

        // 6. Remove (deactivate status = 0)
        $response = $this->post(route('users.remove', $newUser->userid));
        $response->assertRedirect(route('users.index'));
        $newUser->refresh();
        $this->assertEquals(0, $newUser->status);

        // 7. Archived list
        $response = $this->get(route('users.archived'));
        $response->assertStatus(200);
        $response->assertSee($username);

        // 8. Restore (status = 1)
        $response = $this->post(route('users.restore', $newUser->userid));
        $response->assertRedirect(route('users.archived'));
        $newUser->refresh();
        $this->assertEquals(1, $newUser->status);
    }

    public function test_admin_can_access_employee_list_module(): void
    {
        $this->actingAs($this->admin);

        $response = $this->get(route('employees.index'));
        $response->assertStatus(200);
        $response->assertSee('Employee Directory');
        $response->assertSee('Maria'); // seeded employee
        $response->assertSee('employee1');
    }

    public function test_student_home_displays_a_personal_welcome(): void
    {
        $this->actingAs($this->student)
            ->get(route('user.home'))
            ->assertOk()
            ->assertSee('Welcome back, Juan Dela Cruz');
    }

    public function test_non_admin_cannot_access_employee_list_module(): void
    {
        // Student cannot access
        $this->actingAs($this->student);
        $response = $this->get(route('employees.index'));
        $response->assertStatus(403);

        // Employee cannot access
        $this->actingAs($this->employee);
        $response = $this->get(route('employees.index'));
        $response->assertStatus(403);
    }

    public function test_non_admin_cannot_access_admin_reports(): void
    {
        $this->get(route('admin.reports'))
            ->assertRedirect(route('login'));
        $this->get(route('admin.reports.pdf'))
            ->assertRedirect(route('login'));

        $this->actingAs($this->student)
            ->get(route('admin.reports'))
            ->assertForbidden();
        $this->get(route('admin.reports.pdf'))
            ->assertForbidden();
    }

    public function test_non_admin_cannot_access_user_management_crud(): void
    {
        $this->actingAs($this->student);

        // Cannot view users list
        $this->get(route('users.index'))->assertStatus(403);

        // Cannot view create form
        $this->get(route('users.create'))->assertStatus(403);

        // Cannot store new user
        $this->post(route('users.store'), [
            'username' => 'hacked_admin',
            'password' => 'password',
            'usertype' => 'admin',
        ])->assertStatus(403);

        // Cannot edit another user
        $this->get(route('users.edit', $this->admin->userid))->assertStatus(403);

        // Cannot update another user
        $this->post(route('users.update', $this->admin->userid), [
            'username' => 'admin_hacked',
        ])->assertStatus(403);

        // Cannot remove user
        $this->post(route('users.remove', $this->admin->userid))->assertStatus(403);

        // Cannot restore user
        $this->post(route('users.restore', $this->admin->userid))->assertStatus(403);

        // Cannot view archived users
        $this->get(route('users.archived'))->assertStatus(403);
    }

    public function test_user_can_view_and_update_only_their_own_profile(): void
    {
        $this->actingAs($this->student);

        // 1. Can view own profile
        $response = $this->get(route('profile.edit'));
        $response->assertStatus(200);
        $response->assertSee('My Profile');
        $response->assertSee('student1');
        $response->assertSee('Juan');

        // 2. Can update own profile details
        $response = $this->post(route('profile.update'), [
            'username'      => 'student1_updated',
            'name'          => 'Juanito',
            'email'         => 'student1@example.test',
            'phone'         => '0000000002',
            'address'       => 'Cebu City',
            'student_id'    => 'STU-2026-001',
            'last_name'     => 'Dela Cruz',
            'middlename'    => 'Bautista',
            'department_id' => $this->dept->id,
        ]);
        $response->assertRedirect(route('profile.edit'));
        $response->assertSessionHas('success');

        $this->student->refresh();
        $this->assertEquals('student1_updated', $this->student->username);
        $this->assertEquals('Juanito', $this->student->studentEmployee->name);

        // 3. User cannot escalate privileges (usertype and status remain unchanged)
        $this->assertEquals('student', $this->student->usertype);
        $this->assertEquals(1, $this->student->status);
    }

    public function test_unauthenticated_guest_is_redirected_to_login(): void
    {
        $this->get(route('users.index'))->assertRedirect(route('login'));
        $this->get(route('employees.index'))->assertRedirect(route('login'));
        $this->get(route('profile.edit'))->assertRedirect(route('login'));
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_authenticated_users_are_redirected_to_their_role_dashboard_from_the_home_page(): void
    {
        $this->actingAs($this->admin);
        $this->get(route('home'))->assertRedirect(route('admin.dashboard'));

        $this->actingAs($this->student);
        $this->get(route('home'))->assertRedirect(route('user.home'));
    }

    public function test_legacy_home_path_routes_guests_and_admins_to_their_correct_home(): void
    {
        $this->get(route('user.home'))->assertRedirect(route('home'));

        $this->actingAs($this->admin)
            ->get(route('user.home'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_deactivated_user_is_logged_out_immediately_on_refresh(): void
    {
        // 1. Log in as active student
        $this->post(route('process_login'), [
            'username' => 'student1',
            'password' => 'password123',
        ])->assertRedirect(route('user.home'));
        $this->assertAuthenticatedAs($this->student);

        // Verify dashboard is accessible while active
        $this->get(route('dashboard'))->assertRedirect(route('user.home'));

        // 2. Mark user inactive (status = 0) directly in the database
        DB::table('users')
            ->where('userid', $this->student->userid)
            ->update(['status' => 0]);

        // 3. Simulate browser refresh on dashboard -> must log out and redirect to login
        $response = $this->get(route('dashboard'));
        $response->assertRedirect(route('login'));
        $response->assertSessionHas('danger');
        $this->assertGuest();

        // 4. Following redirect to /login shows the login page with no loop
        $loginPage = $this->get(route('login'));
        $loginPage->assertStatus(200);
        $this->assertGuest();
    }
}
