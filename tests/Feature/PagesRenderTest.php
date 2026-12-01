<?php

use App\Models\Application;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Organizer;
use App\Models\Type;
use App\Models\User;
use App\Models\Vacancies;
use Illuminate\Support\Facades\Hash;

test('all public, user, organizer, and admin pages render cleanly without errors', function () {
    $category = Category::create(['name' => 'Technology', 'slug' => 'technology']);
    $type = Type::create(['name' => 'FullTime', 'slug' => 'fulltime']);
    Type::create(['name' => 'Volunteer', 'slug' => 'volunteer']);

    $admin = User::create([
        'first_name' => 'Admin',
        'email' => 'admin@render.test',
        'password' => Hash::make('password'),
        'role' => 0,
    ]);

    $user = User::create([
        'first_name' => 'User',
        'last_name' => 'Demo',
        'email' => 'user@render.test',
        'password' => Hash::make('password'),
        'address' => 'Bandung, Jawa Barat',
        'role' => 2,
    ]);

    $organizer = Organizer::create([
        'organization_name' => 'PT Render',
        'username' => 'ptrender',
        'phone_number' => '081234567890',
        'position' => 'HRD',
        'address' => 'Bandung',
        'email' => 'org@render.test',
        'password' => Hash::make('password'),
        'role' => 1,
    ]);

    $vacancy = Vacancies::create([
        'title' => 'Software Engineer',
        'category_id' => $category->id,
        'types_id' => $type->id,
        'salary' => 10000000,
        'numberofworker' => 2,
        'location' => 'Bandung',
        'description' => 'Build web apps.',
        'organizer_id' => $organizer->id,
        'status' => true,
    ]);

    $blog = Blog::create([
        'title' => 'Career Guide',
        'author' => 'Admin',
        'slug' => 'career-guide',
        'category_id' => $category->id,
        'description' => 'Guide content.',
    ]);

    $application = Application::create([
        'user_id' => $user->id,
        'vacancy_id' => $vacancy->id,
        'status' => 'interview',
        'interview_message' => 'Tuesday 10 AM',
    ]);

    // Public pages
    $this->get('/')->assertOk();
    $this->get('/search')->assertOk();
    $this->get("/search/vacancies/{$vacancy->id}")->assertOk();
    $this->get('/blogs')->assertOk();
    $this->get("/blog/{$blog->id}")->assertOk();
    $this->get('/about')->assertOk();
    $this->get('/term-condition')->assertOk();
    $this->get("/profile/{$user->id}")->assertOk();
    $this->get('/login')->assertOk();
    $this->get('/register')->assertOk();
    $this->get('/register-organizer')->assertOk();

    // User pages
    $this->actingAs($user, 'web');
    $this->get('/careers')->assertOk();
    $this->get("/career/{$application->id}")->assertOk();
    $this->get('/notifications')->assertOk();
    $this->get('/setting')->assertOk();
    $this->get('/edit-setting')->assertOk();
    $this->get('/change-password')->assertOk();

    // Organizer pages
    $this->app['auth']->forgetGuards();
    $this->actingAs($organizer, 'organizer');
    $this->get('/dashorg')->assertOk();
    $this->get('/create-vacancy')->assertOk();
    $this->get("/vacancies/{$vacancy->id}/edit")->assertOk();
    $this->get("/dashorg/see-applicants/{$vacancy->id}")->assertOk();
    $this->get('/dashorg/workers')->assertOk();
    $this->get('/dashorg/active-vacancies')->assertOk();
    $this->get('/dashorg/waiting')->assertOk();
    $this->get('/notifications')->assertOk();
    $this->get('/settingOrg')->assertOk();
    $this->get('/edit-organizer')->assertOk();
    $this->get('/change-password-org')->assertOk();

    // Admin pages
    $this->app['auth']->forgetGuards();
    $this->actingAs($admin, 'web');
    $this->get('/dashboard')->assertOk();
    $this->get('/dashboard/users')->assertOk();
    $this->get('/dashboard/create-user')->assertOk();
    $this->get("/dashboard/users/{$user->id}")->assertOk();
    $this->get("/dashboard/users/{$user->id}/edit")->assertOk();
    $this->get('/dashboard/organizer')->assertOk();
    $this->get('/dashboard/organizer/create')->assertOk();
    $this->get("/dashboard/organizer/{$organizer->id}")->assertOk();
    $this->get("/dashboard/organizer/{$organizer->id}/edit")->assertOk();
    $this->get('/dashboard/vacancies')->assertOk();
    $this->get("/dashboard/detail-vacancy/{$vacancy->id}")->assertOk();
    $this->get("/dashboard/vacancies/{$vacancy->id}/edit")->assertOk();
    $this->get('/dashboard/categories')->assertOk();
    $this->get('/dashboard/types')->assertOk();
    $this->get('/dashboard/blogs')->assertOk();
    $this->get('/dashboard/create-blog')->assertOk();
    $this->get("/dashboard/detail-blog/{$blog->id}")->assertOk();
    $this->get("/dashboard/blogs/{$blog->id}/edit")->assertOk();
});
