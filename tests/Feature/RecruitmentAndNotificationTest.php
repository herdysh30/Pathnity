<?php

use App\Models\Application;
use App\Models\Category;
use App\Models\Organizer;
use App\Models\Type;
use App\Models\User;
use App\Models\Vacancies;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

function createRecruitmentFixtures(): array
{
    $category = Category::create(['name' => 'Technology', 'slug' => 'technology']);
    $type = Type::create(['name' => 'FullTime', 'slug' => 'fulltime']);

    $organizerA = Organizer::create([
        'organization_name' => 'Org A',
        'username' => 'org_a',
        'phone_number' => '081111111111',
        'position' => 'HRD',
        'address' => 'Bandung',
        'email' => 'orga@test.local',
        'password' => Hash::make('password'),
        'role' => 1,
    ]);

    $organizerB = Organizer::create([
        'organization_name' => 'Org B',
        'username' => 'org_b',
        'phone_number' => '082222222222',
        'position' => 'Manager',
        'address' => 'Jakarta',
        'email' => 'orgb@test.local',
        'password' => Hash::make('password'),
        'role' => 1,
    ]);

    $userA = User::create([
        'first_name' => 'Andi',
        'last_name' => 'Pratama',
        'email' => 'andi@test.local',
        'password' => Hash::make('password'),
        'role' => 2,
    ]);

    $userB = User::create([
        'first_name' => 'Citra',
        'email' => 'citra@test.local',
        'password' => Hash::make('password'),
        'role' => 2,
    ]);

    return compact('category', 'type', 'organizerA', 'organizerB', 'userA', 'userB');
}

test('full recruitment and notification lifecycle works end to end', function () {
    Storage::fake('public');
    $fx = createRecruitmentFixtures();

    // Organizer A creates vacancy
    $this->actingAs($fx['organizerA'], 'organizer')
        ->post('/vacancies', [
            'title' => 'Backend Engineer',
            'category_id' => $fx['category']->id,
            'types_id' => $fx['type']->id,
            'salary' => 12000000,
            'numberofworker' => 2,
            'location' => 'Bandung, Jawa Barat',
            'description' => 'Build reliable APIs with Laravel.',
        ])
        ->assertRedirect('/dashorg');

    $vacancy = Vacancies::firstOrFail();
    expect($vacancy->title)->toBe('Backend Engineer');

    // User A applies once, duplicate apply is blocked
    $this->app['auth']->forgetGuards();
    $this->actingAs($fx['userA'], 'web')
        ->post("/vacancies/{$vacancy->id}/apply", [
            'cover_letter' => 'I am excited to join.',
            'resume' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
        ])
        ->assertSessionHas('success');

    $this->actingAs($fx['userA'], 'web')
        ->post("/vacancies/{$vacancy->id}/apply", ['cover_letter' => 'Again'])
        ->assertSessionHasErrors('error');

    $application = Application::firstOrFail();
    expect($fx['organizerA']->fresh()->unreadNotifications()->count())->toBe(1);

    // Organizer A sets interview -> User A receives notification
    $this->app['auth']->forgetGuards();
    $this->actingAs($fx['organizerA'], 'organizer')
        ->post("/applicants/{$application->id}/interview", [
            'interview_message' => 'Monday at 10 AM via Meet.',
        ])
        ->assertSessionHas('success');

    expect($application->fresh()->status)->toBe('interview');
    expect($fx['userA']->fresh()->unreadNotifications()->count())->toBe(1);

    // Organizer A accepts applicant -> User A receives second notification
    $this->actingAs($fx['organizerA'], 'organizer')
        ->post("/applicants/{$application->id}/accept", [
            'accept_message' => 'Welcome aboard!',
        ])
        ->assertSessionHas('success');

    expect($application->fresh()->status)->toBe('accepted');
    expect($fx['userA']->fresh()->unreadNotifications()->count())->toBe(2);

    // User A marks one notification as read, then all
    $this->app['auth']->forgetGuards();
    $firstNotif = $fx['userA']->notifications()->firstOrFail();
    $this->actingAs($fx['userA'], 'web')
        ->post("/notifications/{$firstNotif->id}/read")
        ->assertRedirect();
    expect($fx['userA']->fresh()->unreadNotifications()->count())->toBe(1);

    $this->actingAs($fx['userA'], 'web')
        ->post('/notifications/read-all')
        ->assertRedirect();
    expect($fx['userA']->fresh()->unreadNotifications()->count())->toBe(0);

    // Organizer A fires worker -> User A receives fired notification
    $this->app['auth']->forgetGuards();
    $this->actingAs($fx['organizerA'], 'organizer')
        ->put("/dashorg/workers/{$application->id}/fire")
        ->assertSessionHas('success');

    expect($application->fresh()->status)->toBe('fired');
    expect($fx['userA']->fresh()->unreadNotifications()->count())->toBe(1);
});

test('cross-organizer and cross-user ownership checks return 403', function () {
    $fx = createRecruitmentFixtures();

    $vacancy = Vacancies::create([
        'title' => 'Frontend Dev',
        'category_id' => $fx['category']->id,
        'types_id' => $fx['type']->id,
        'salary' => 9000000,
        'numberofworker' => 1,
        'description' => 'Vue and Tailwind',
        'organizer_id' => $fx['organizerA']->id,
        'status' => true,
    ]);

    $application = Application::create([
        'user_id' => $fx['userA']->id,
        'vacancy_id' => $vacancy->id,
        'status' => 'pending',
    ]);

    // Organizer B cannot edit, toggle, delete, or change applicant status on Organizer A's vacancy
    $this->actingAs($fx['organizerB'], 'organizer')
        ->put("/vacancies/{$vacancy->id}", [
            'title' => 'Hijacked',
            'category_id' => $fx['category']->id,
            'types_id' => $fx['type']->id,
            'numberofworker' => 1,
            'description' => 'Hack',
        ])->assertForbidden();

    $this->actingAs($fx['organizerB'], 'organizer')
        ->post("/vacancies/{$vacancy->id}/toggle-status")
        ->assertForbidden();

    $this->actingAs($fx['organizerB'], 'organizer')
        ->delete("/vacancies/{$vacancy->id}")
        ->assertForbidden();

    $this->actingAs($fx['organizerB'], 'organizer')
        ->post("/applicants/{$application->id}/interview", ['interview_message' => 'Hack'])
        ->assertForbidden();

    // User B cannot view User A's career detail
    $this->actingAs($fx['userB'], 'web')
        ->get("/career/{$application->id}")
        ->assertForbidden();
});
