<?php

use App\Models\Category;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Organizer;
use App\Models\Skill;
use App\Models\Type;
use App\Models\User;
use App\Models\Vacancies;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

test('user can manage own experiences, educations, and skills and cannot alter others', function () {
    $owner = User::create([
        'first_name' => 'Owner',
        'email' => 'owner@test.local',
        'password' => Hash::make('password'),
        'role' => 2,
    ]);
    $other = User::create([
        'first_name' => 'Other',
        'email' => 'other@test.local',
        'password' => Hash::make('password'),
        'role' => 2,
    ]);

    $this->actingAs($owner, 'web')
        ->post('/profile/items/experiences', [
            'title' => 'Junior Dev',
            'company' => 'Acme Corp',
            'start_date' => '2023-01-01',
            'is_current' => 1,
        ])->assertRedirect();

    $exp = Experience::firstOrFail();

    $this->actingAs($owner, 'web')
        ->post('/profile/items/educations', [
            'institution' => 'UNPAS',
            'degree' => 'S1',
            'start_year' => 2020,
            'end_year' => 2024,
        ])->assertRedirect();

    $edu = Education::firstOrFail();

    $this->actingAs($owner, 'web')
        ->post('/profile/items/skills', ['name' => 'Laravel', 'level' => 'Advanced'])
        ->assertRedirect();

    $skill = Skill::firstOrFail();

    // Cross-user delete blocked
    $this->actingAs($other, 'web')->delete("/profile/items/experiences/{$exp->id}")->assertForbidden();
    $this->actingAs($other, 'web')->delete("/profile/items/educations/{$edu->id}")->assertForbidden();
    $this->actingAs($other, 'web')->delete("/profile/items/skills/{$skill->id}")->assertForbidden();

    // Owner delete succeeds
    $this->actingAs($owner, 'web')->delete("/profile/items/experiences/{$exp->id}")->assertRedirect();
    $this->actingAs($owner, 'web')->delete("/profile/items/educations/{$edu->id}")->assertRedirect();
    $this->actingAs($owner, 'web')->delete("/profile/items/skills/{$skill->id}")->assertRedirect();

    expect(Experience::count())->toBe(0);
    expect(Education::count())->toBe(0);
    expect(Skill::count())->toBe(0);
});

test('admin can manage categories, types, users, organizers, and vacancies', function () {
    $admin = User::create([
        'first_name' => 'Admin',
        'email' => 'admin@test.local',
        'password' => Hash::make('password'),
        'role' => 0,
    ]);

    $this->actingAs($admin, 'web')->post('/dashboard/categories', ['name' => 'Design'])->assertRedirect();
    $this->actingAs($admin, 'web')->post('/dashboard/types', ['name' => 'Internship'])->assertRedirect();

    $category = Category::where('slug', 'design')->firstOrFail();
    $type = Type::where('slug', 'internship')->firstOrFail();

    // Admin creates & updates user
    $this->actingAs($admin, 'web')->post('/dashboard/users', [
        'first_name' => 'NewUser',
        'email' => 'newuser@test.local',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 2,
    ])->assertRedirect('/dashboard/users');

    $createdUser = User::where('email', 'newuser@test.local')->firstOrFail();
    $this->actingAs($admin, 'web')->put("/dashboard/users/{$createdUser->id}", [
        'first_name' => 'UpdatedUser',
        'email' => 'newuser@test.local',
        'role' => 2,
    ])->assertRedirect('/dashboard/users');
    expect($createdUser->fresh()->first_name)->toBe('UpdatedUser');

    // Admin creates organizer & vacancy
    $this->actingAs($admin, 'web')->post('/dashboard/organizer', [
        'organization_name' => 'PT Admin Org',
        'username' => 'adminorg',
        'email' => 'adminorg@test.local',
        'phone_number' => '08123456789',
        'position' => 'Admin',
        'address' => 'Bandung',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect('/dashboard/organizer');

    $org = Organizer::where('username', 'adminorg')->firstOrFail();
    $vacancy = Vacancies::create([
        'title' => 'UI/UX Intern',
        'category_id' => $category->id,
        'types_id' => $type->id,
        'numberofworker' => 2,
        'description' => 'Design interfaces',
        'organizer_id' => $org->id,
        'status' => true,
    ]);

    // Deleting category in use is blocked
    $this->actingAs($admin, 'web')->delete("/dashboard/categories/{$category->id}")
        ->assertSessionHasErrors('error');
    expect(Category::find($category->id))->not->toBeNull();

    // Admin cannot delete self
    $this->actingAs($admin, 'web')->delete("/dashboard/users/{$admin->id}")
        ->assertSessionHasErrors('error');

    // Admin can toggle & delete vacancy
    $this->actingAs($admin, 'web')->post("/dashboard/vacancies/{$vacancy->id}/toggle-status")->assertRedirect();
    expect($vacancy->fresh()->status)->toBeFalse();

    $this->actingAs($admin, 'web')->delete("/dashboard/vacancies/{$vacancy->id}")->assertRedirect('/dashboard/vacancies');
    expect(Vacancies::find($vacancy->id))->toBeNull();
});

test('location search endpoint caches and returns autocomplete matches', function () {
    Http::fake([
        '*/provinces.json' => Http::response([
            ['id' => '32', 'name' => 'JAWA BARAT'],
            ['id' => '31', 'name' => 'DKI JAKARTA'],
        ], 200),
        '*/regencies/32.json' => Http::response([
            ['id' => '3273', 'name' => 'KOTA BANDUNG'],
        ], 200),
        '*/regencies/31.json' => Http::response([
            ['id' => '3171', 'name' => 'KOTA JAKARTA SELATAN'],
        ], 200),
    ]);

    $res = $this->getJson('/api/locations/search?q=bandung');
    $res->assertOk()
        ->assertJsonFragment(['label' => 'Kota Bandung, Jawa Barat']);
});
