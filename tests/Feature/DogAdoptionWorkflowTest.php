<?php

namespace Tests\Feature;

use App\Models\AdoptionRequest;
use App\Models\Dog;
use App\Models\ImpoundRecord;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DogAdoptionWorkflowTest extends TestCase
{
    use DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_registration_creates_a_regular_user_even_if_admin_role_is_submitted(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Jamie Foster',
            'username' => 'jamiefoster',
            'email' => 'jamie@example.test',
            'phone' => '555-0101',
            'address' => '12 Main Street',
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
            'role' => 'admin',
            'usertype' => 'admin',
        ]);

        $response->assertRedirect(route('user.home'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'username' => 'jamiefoster',
            'email' => 'jamie@example.test',
            'role' => 'user',
            'usertype' => 'student',
        ]);
    }

    public function test_user_can_login_with_email_and_logout(): void
    {
        $user = User::factory()->create(['email' => 'login@example.test']);

        $this->post(route('process_login'), [
            'username' => 'login@example.test',
            'password' => 'password',
        ])->assertRedirect(route('user.home'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_admin_can_create_update_and_delete_a_dog(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $this->actingAs($admin);

        $this->post(route('dogs.store'), $this->dogInput())
            ->assertRedirect(route('dogs.index'));

        $dog = Dog::where('dog_name', 'Milo')->firstOrFail();
        $this->assertDatabaseHas('dogs', [
            'id' => $dog->id,
            'breed' => 'Aspin',
            'dog_status' => 'available',
        ]);

        $this->post(route('dogs.update', $dog->id), $this->dogInput([
            'dog_name' => 'Milo Jr.',
            'dog_status' => 'impounded',
        ]))->assertRedirect(route('dogs.index'));

        $this->assertDatabaseHas('dogs', [
            'id' => $dog->id,
            'dog_name' => 'Milo Jr.',
            'dog_status' => 'impounded',
        ]);

        $this->delete(route('dogs.destroy', $dog->id))->assertRedirect(route('dogs.index'));
        $this->assertDatabaseMissing('dogs', ['id' => $dog->id]);
    }

    public function test_admin_can_upload_and_replace_a_dog_photo(): void
    {
        Storage::fake('public');
        $admin = User::where('username', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('dogs.store'), $this->dogInput([
                'image' => UploadedFile::fake()->image('milo.png'),
            ]))
            ->assertRedirect(route('dogs.index'));

        $dog = Dog::where('dog_name', 'Milo')->firstOrFail();
        $firstImagePath = $dog->image;
        $this->assertNotEmpty($firstImagePath);
        Storage::disk('public')->assertExists($firstImagePath);

        $this->get(route('dogs.edit', $dog))
            ->assertOk()
            ->assertSee('storage/'.$firstImagePath);

        $this->get(route('dogs.index'))
            ->assertOk()
            ->assertSee('storage/'.$firstImagePath)
            ->assertSee('Dog sticker for Mochi', false);

        $this->post(route('dogs.update', $dog), $this->dogInput([
            'image' => UploadedFile::fake()->image('milo-updated.jpg'),
        ]))->assertRedirect(route('dogs.index'));

        $dog->refresh();
        $this->assertNotSame($firstImagePath, $dog->image);
        Storage::disk('public')->assertExists($dog->image);
        Storage::disk('public')->assertMissing($firstImagePath);
    }

    public function test_admin_can_upload_a_dog_photo_larger_than_five_megabytes(): void
    {
        Storage::fake('public');
        $admin = User::where('username', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('dogs.store'), $this->dogInput([
                'image' => UploadedFile::fake()->image('milo-large.jpg')->size(6 * 1024),
            ]))
            ->assertRedirect(route('dogs.index'));

        $dog = Dog::where('dog_name', 'Milo')->firstOrFail();
        $this->assertNotEmpty($dog->image);
        Storage::disk('public')->assertExists($dog->image);
    }

    public function test_invalid_dog_photo_is_rejected_without_creating_a_dog(): void
    {
        Storage::fake('public');
        $admin = User::where('username', 'admin')->firstOrFail();

        $response = $this->actingAs($admin)
            ->from(route('dogs.create'))
            ->post(route('dogs.store'), $this->dogInput([
                'image' => UploadedFile::fake()->create('not-an-image.txt', 10, 'text/plain'),
            ]));

        $response->assertRedirect(route('dogs.create'))
            ->assertSessionHasErrors('image');
        $this->assertDatabaseMissing('dogs', ['dog_name' => 'Milo']);
        $this->assertSame([], Storage::disk('public')->allFiles('dogs'));
    }

    public function test_admin_can_create_update_and_delete_a_registered_user(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $this->actingAs($admin);

        $this->post(route('users.store'), [
            'name' => 'Casey Green',
            'username' => 'caseygreen',
            'email' => 'casey@example.test',
            'phone' => '555-0110',
            'address' => '15 Main Street',
            'password' => 'secure-password',
            'role' => 'user',
        ])->assertRedirect(route('users.index'));

        $user = User::where('username', 'caseygreen')->firstOrFail();

        $this->post(route('users.update', $user->userid), [
            'name' => 'Casey Green Updated',
            'username' => 'caseygreen',
            'email' => 'casey@example.test',
            'phone' => '555-0111',
            'address' => '16 Main Street',
            'role' => 'user',
        ])->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', [
            'userid' => $user->userid,
            'name' => 'Casey Green Updated',
            'phone' => '555-0111',
        ]);

        $this->delete(route('users.destroy', $user->userid))->assertRedirect(route('users.index'));
        $this->assertDatabaseMissing('users', ['userid' => $user->userid]);
    }

    public function test_regular_user_cannot_manage_dogs_or_adoption_requests(): void
    {
        $user = User::factory()->create();
        $dog = $this->availableDog();

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->get(route('dogs.qr-code', $dog))->assertForbidden();
        $this->post(route('dogs.store'), $this->dogInput())->assertForbidden();
        $this->get(route('adoptions.admin.index'))->assertForbidden();
        $this->post(route('adoptions.approve', AdoptionRequest::create([
            'user_id' => $user->userid,
            'dog_id' => $dog->id,
            'applicant_name' => $user->name,
            'email' => $user->email,
            'contact_number' => '555-0102',
            'address' => '13 Main Street',
            'reason' => 'I can provide a safe home.',
            'status' => AdoptionRequest::STATUS_PENDING,
        ])))->assertForbidden();
    }

    public function test_adoption_application_is_unique_and_approval_updates_dog_and_conflicting_requests(): void
    {
        $dog = $this->availableDog();
        $applicant = User::factory()->create(['name' => 'Taylor Reed']);
        $otherApplicant = User::factory()->create(['name' => 'Morgan Lane']);

        $this->actingAs($applicant)
            ->post(route('adoptions.store', $dog), $this->applicationInput($applicant))
            ->assertRedirect(route('adoptions.mine'));

        $this->post(route('adoptions.store', $dog), $this->applicationInput($applicant))
            ->assertSessionHas('danger');

        $this->assertSame(
            1,
            AdoptionRequest::where('user_id', $applicant->userid)
                ->where('dog_id', $dog->id)
                ->count(),
        );

        $this->actingAs($otherApplicant)
            ->post(route('adoptions.store', $dog), $this->applicationInput($otherApplicant))
            ->assertRedirect(route('adoptions.mine'));

        $firstRequest = AdoptionRequest::where('user_id', $applicant->userid)->firstOrFail();
        $secondRequest = AdoptionRequest::where('user_id', $otherApplicant->userid)->firstOrFail();
        $admin = User::where('username', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('adoptions.approve', $firstRequest))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('adoption_requests', [
            'id' => $firstRequest->id,
            'status' => AdoptionRequest::STATUS_APPROVED,
        ]);
        $this->assertDatabaseHas('adoption_requests', [
            'id' => $secondRequest->id,
            'status' => AdoptionRequest::STATUS_REJECTED,
        ]);
        $this->assertDatabaseHas('dogs', [
            'id' => $dog->id,
            'dog_status' => 'adopted',
        ]);

        $this->actingAs($otherApplicant)
            ->post(route('adoptions.store', $dog), $this->applicationInput($otherApplicant))
            ->assertSessionHas('danger');
        $this->get(route('dogs.public-show', $dog))->assertNotFound();
    }

    public function test_user_can_submit_another_application_after_a_request_is_rejected(): void
    {
        $dog = $this->availableDog();
        $applicant = User::factory()->create();
        $applicationInput = $this->applicationInput($applicant);
        $applicationInput['contact_number'] = str_repeat('5', 50);

        $this->actingAs($applicant)
            ->post(route('adoptions.store', $dog), $applicationInput)
            ->assertRedirect(route('adoptions.mine'));

        $adoptionRequest = AdoptionRequest::where('user_id', $applicant->userid)->firstOrFail();
        $admin = User::where('username', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('adoptions.reject', $adoptionRequest))
            ->assertSessionHas('success');

        $this->actingAs($applicant)
            ->post(route('adoptions.store', $dog), $applicationInput)
            ->assertRedirect(route('adoptions.mine'));

        $this->assertSame(
            2,
            AdoptionRequest::where('user_id', $applicant->userid)
                ->where('dog_id', $dog->id)
                ->count(),
        );
        $this->assertDatabaseHas('adoption_requests', [
            'id' => $adoptionRequest->id,
            'status' => AdoptionRequest::STATUS_REJECTED,
        ]);
        $this->assertDatabaseHas('adoption_requests', [
            'user_id' => $applicant->userid,
            'status' => AdoptionRequest::STATUS_PENDING,
        ]);
    }

    public function test_admin_can_create_edit_and_delete_impound_records(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $dog = Dog::create([
            'dog_name' => 'Luna',
            'breed' => 'Mixed',
            'color' => 'White',
            'gender' => 'Female',
            'date_impounded' => '2026-12-01',
            'location_found' => 'Central Park',
            'dog_status' => 'impounded',
            'capture_location' => 'Central Park',
            'apprehension_date' => '2026-12-01',
        ]);

        $this->actingAs($admin)
            ->post(route('impounds.store'), [
                'dog_id' => $dog->id,
                'dog_name' => 'Luna',
                'date_impounded' => '2026-12-02',
                'location_found' => 'Central Park',
                'reason_for_impoundment' => 'Found without an owner.',
                'remarks' => 'Checked by shelter staff.',
            ])
            ->assertRedirect(route('impounds.index'));

        $record = ImpoundRecord::where('dog_id', $dog->id)->firstOrFail();
        $this->assertDatabaseHas('impound_records', [
            'id' => $record->id,
            'dog_id' => $dog->id,
            'reason_for_impoundment' => 'Found without an owner.',
        ]);

        $this->put(route('impounds.update', $record), [
            'dog_id' => $dog->id,
            'dog_name' => 'Luna',
            'date_impounded' => '2026-12-03',
            'location_found' => 'West Park',
            'reason_for_impoundment' => 'Updated reason.',
            'remarks' => 'Updated remarks.',
        ])->assertRedirect(route('impounds.index'));

        $this->assertDatabaseHas('impound_records', [
            'id' => $record->id,
            'location_found' => 'West Park',
        ]);

        $this->delete(route('impounds.destroy', $record))->assertRedirect(route('impounds.index'));
        $this->assertDatabaseMissing('impound_records', ['id' => $record->id]);
    }

    public function test_admin_can_view_a_generated_qr_code_for_a_dog(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $dog = $this->availableDog();

        $response = $this->actingAs($admin)
            ->get(route('dogs.qr-code', $dog));

        $response->assertOk()
            ->assertHeader('Content-Type', 'image/svg+xml')
            ->assertSee('<svg', false);
    }

    /**
     * @return array<string, mixed>
     */
    private function dogInput(array $overrides = []): array
    {
        return array_replace([
            'dog_name' => 'Milo',
            'breed' => 'Aspin',
            'age' => 3,
            'gender' => 'Male',
            'color' => 'Brown',
            'date_impounded' => '2026-12-01',
            'location_found' => 'Central Park',
            'description' => 'Friendly and calm.',
            'dog_status' => 'available',
        ], $overrides);
    }

    /**
     * @return array<string, mixed>
     */
    private function applicationInput(User $user): array
    {
        return [
            'applicant_name' => $user->name,
            'email' => $user->email,
            'contact_number' => '555-0103',
            'address' => '14 Main Street',
            'reason' => 'I can provide a loving home.',
        ];
    }

    private function availableDog(): Dog
    {
        return Dog::create([
            'dog_name' => 'Buddy',
            'breed' => 'Mixed',
            'color' => 'Golden',
            'gender' => 'Male',
            'date_impounded' => '2026-12-01',
            'location_found' => 'City Center',
            'dog_status' => 'available',
            'capture_location' => 'City Center',
            'apprehension_date' => '2026-12-01',
        ]);
    }
}
