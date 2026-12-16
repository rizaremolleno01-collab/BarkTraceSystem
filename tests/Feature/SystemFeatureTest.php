<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Department;
use App\Models\Dog;
use App\Models\AdoptionRequest;
use App\Models\ImpoundRecord;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class SystemFeatureTest extends TestCase
{
    use DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_schema_columns(): void
    {
        $userColumns = Schema::getColumnListing('users');
        foreach (['userid', 'username', 'password', 'usertype', 'status', 'name', 'email', 'phone', 'address', 'role', 'remember_token'] as $column) {
            $this->assertContains($column, $userColumns);
        }

        $this->assertEqualsCanonicalizing(
            ['id', 'department_id', 'college', 'description', 'created_at', 'updated_at'],
            Schema::getColumnListing('departments')
        );

        $this->assertEqualsCanonicalizing(
            ['id', 'userid', 'student_id', 'name', 'last_name', 'middlename', 'department_id', 'created_at', 'updated_at'],
            Schema::getColumnListing('student_employees')
        );

        $dogColumns = Schema::getColumnListing('dogs');
        foreach (['id', 'qr_code', 'dog_name', 'breed', 'age', 'gender', 'color', 'image', 'date_impounded', 'location_found', 'description', 'dog_status', 'status'] as $column) {
            $this->assertContains($column, $dogColumns);
        }
    }

    public function test_database_seeder_populates_each_sample_module(): void
    {
        $this->assertDatabaseHas('dogs', ['qr_code' => 'DOG-DEMO-001']);
        $this->assertDatabaseHas('impound_records', ['dog_name' => 'Shadow']);
        $this->assertDatabaseHas('adoption_requests', [
            'user_id' => User::where('username', 'student1')->value('userid'),
            'dog_id' => Dog::where('qr_code', 'DOG-DEMO-001')->value('id'),
            'status' => AdoptionRequest::STATUS_PENDING,
        ]);
        $this->assertDatabaseHas('adoption_requests', [
            'status' => AdoptionRequest::STATUS_APPROVED,
        ]);
        $this->assertDatabaseHas('adoption_requests', [
            'status' => AdoptionRequest::STATUS_REJECTED,
        ]);
    }

    public function test_public_welcome_page_shows_seeded_dogs_and_adoption_entry_points(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Welcome to BarkTrace')
            ->assertSee('Find your person.')
            ->assertSee('Mochi')
            ->assertSee('Create an account')
            ->assertSee('Log in')
            ->assertDontSee('ADMINISTRATION')
            ->assertDontSee('Signed in as');
    }

    public function test_destructive_actions_use_the_floating_confirmation_modal(): void
    {
        $this->actingAs(User::where('username', 'admin')->first());

        $this->get(route('users.index'))
            ->assertOk()
            ->assertSee('action-confirmation-modal')
            ->assertSee('data-confirm-message')
            ->assertSee('Permanently delete this account?');

        $this->get(route('impounds.index'))
            ->assertOk()
            ->assertSee('action-confirmation-modal')
            ->assertSee('data-confirm-message')
            ->assertSee('Delete this impound record?');

        $this->get(route('dogs.index'))
            ->assertOk()
            ->assertSee('action-confirmation-modal')
            ->assertSee('Delete this dog record?')
            ->assertSee('Archive this dog record?');
    }

    public function test_dog_routes_and_crud(): void
    {
        $admin = User::where('username', 'admin')->first();
        $this->actingAs($admin);

        // 1. Index
        $response = $this->get(route('dogs.index'));
        $response->assertStatus(200);
        $response->assertSee('BarkTrace');
        $response->assertSee('QR Code');
        $response->assertSee('DOG-DEMO-001');

        // 2. Create form
        $response = $this->get(route('dogs.create'));
        $response->assertStatus(200);
        $response->assertSee('Add New Dog');

        // 3. Store
        $response = $this->post(route('dogs.store'), [
            'dog_name'          => 'Pug',
            'breed'             => 'Pug',
            'age'               => 2,
            'gender'            => 'Female',
            'color'             => 'Fawn',
            'date_impounded'    => '2026-11-16',
            'location_found'    => 'Central Plaza',
            'dog_status'        => 'impounded',
            'description'       => 'Friendly dog.',
        ]);
        $response->assertRedirect(route('dogs.index'));

        $dog = Dog::where('breed', 'Pug')->first();
        $this->assertNotNull($dog);
        $this->assertEquals(1, $dog->status);
        $this->assertStringStartsWith('BT-', $dog->qr_code);

        // 4. Edit form
        $response = $this->get(route('dogs.edit', $dog->id));
        $response->assertStatus(200);
        $response->assertSee('Pug');

        // 5. Update
        $response = $this->post(route('dogs.update', $dog->id), [
            'dog_name'          => 'Pug Mix',
            'breed'             => 'Pug Mix',
            'age'               => 2,
            'gender'            => 'Female',
            'color'             => 'Fawn and Black',
            'date_impounded'    => '2026-11-16',
            'location_found'    => 'Central Plaza North',
            'dog_status'        => 'available',
            'description'       => 'Friendly dog.',
        ]);
        $response->assertRedirect(route('dogs.index'));
        $dog->refresh();
        $this->assertEquals('Pug Mix', $dog->breed);

        // 6. Remove (set status = 0)
        $response = $this->post(route('dogs.remove', $dog->id));
        $response->assertRedirect(route('dogs.index'));
        $dog->refresh();
        $this->assertEquals(0, $dog->status);

        // 7. Archived view
        $response = $this->get(route('dogs.archived'));
        $response->assertStatus(200);
        $response->assertSee('Pug Mix');

        // 8. Restore (set status = 1)
        $response = $this->post(route('dogs.restore', $dog->id));
        $response->assertRedirect(route('dogs.index'));
        $dog->refresh();
        $this->assertEquals(1, $dog->status);
    }

    public function test_user_management_and_relationships(): void
    {
        $admin = User::where('username', 'admin')->first();
        $this->actingAs($admin);

        $dept = Department::where('department_id', 'CIDS')->first();
        $this->assertNotNull($dept);

        // 1. Index
        $response = $this->get(route('users.index'));
        $response->assertStatus(200);
        $response->assertSee('Active User Accounts');

        // 2. Create form
        $response = $this->get(route('users.create'));
        $response->assertStatus(200);
        $response->assertSee('CIDS');

        // 3. Store
        $username = 'teststudent_' . uniqid();
        $studentId = 'STU-' . uniqid();
        $response = $this->post(route('users.store'), [
            'username'      => $username,
            'password'      => 'password123',
            'usertype'      => 'student',
            'student_id'    => $studentId,
            'name'          => 'Ana',
            'last_name'     => 'Santos',
            'middlename'    => 'Cruz',
            'department_id' => $dept->id,
        ]);
        $response->assertRedirect(route('users.index'));

        $user = User::where('username', $username)->first();
        $this->assertNotNull($user);
        $this->assertEquals(1, $user->status);
        $this->assertEquals('student', $user->usertype);

        // Test relationships
        $this->assertNotNull($user->studentEmployee);
        $this->assertEquals($studentId, $user->studentEmployee->student_id);
        $this->assertEquals('Ana', $user->studentEmployee->name);
        $this->assertEquals('Santos', $user->studentEmployee->last_name);
        $this->assertEquals('Cruz', $user->studentEmployee->middlename);
        $this->assertEquals($dept->id, $user->studentEmployee->department->id);
        $this->assertEquals('CIDS', $user->studentEmployee->department->department_id);

        // 4. Edit form
        $response = $this->get(route('users.edit', $user->userid));
        $response->assertStatus(200);
        $response->assertSee($username);

        // 5. Update
        $response = $this->post(route('users.update', $user->userid), [
            'username'      => $username,
            'usertype'      => 'employee',
            'student_id'    => $studentId,
            'name'          => 'Ana Marie',
            'last_name'     => 'Santos',
            'middlename'    => 'Cruz',
            'department_id' => $dept->id,
        ]);
        $response->assertRedirect(route('users.index'));
        $user->refresh();
        $this->assertEquals('employee', $user->usertype);
        $this->assertEquals('Ana Marie', $user->studentEmployee->name);

        // 6. Remove (set status = 0)
        $response = $this->post(route('users.remove', $user->userid));
        $response->assertRedirect(route('users.index'));
        $user->refresh();
        $this->assertEquals(0, $user->status);

        // 7. Archived view
        $response = $this->get(route('users.archived'));
        $response->assertStatus(200);
        $response->assertSee($username);

        // 8. Restore (set status = 1)
        $response = $this->post(route('users.restore', $user->userid));
        $response->assertRedirect(route('users.archived'));
        $user->refresh();
        $this->assertEquals(1, $user->status);
    }

    public function test_login_controller_authentication(): void
    {
        // 1. Active Admin Login
        $response = $this->post(route('process_login'), [
            'username' => 'admin',
            'password' => 'admin123',
        ]);
        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();

        // Logout
        $this->post(route('logout'));
        $this->assertGuest();

        // 2. Block Deactivated User (status = 0)
        $inactiveUsername = 'blocked_user_' . uniqid();
        $inactive = User::create([
            'username' => $inactiveUsername,
            'password' => Hash::make('password123'),
            'usertype' => 'student',
            'status'   => 0,
        ]);

        $response = $this->post(route('process_login'), [
            'username' => $inactiveUsername,
            'password' => 'password123',
        ]);
        $response->assertSessionHas('danger');
        $this->assertGuest();

        // 3. Invalid credentials
        $response = $this->post(route('process_login'), [
            'username' => 'admin',
            'password' => 'wrongpassword',
        ]);
        $response->assertSessionHas('danger');
        $this->assertGuest();

        // Clean up
        $inactive->delete();
    }
}
