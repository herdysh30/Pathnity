<?php

use App\Models\Organizer;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('user can register and login and logout', function () {
    $response = $this->post('/register', [
        'first_name' => 'Budi',
        'last_name' => 'Santoso',
        'gender' => 'Male',
        'phone_number' => '081234567890',
        'birth_date' => '2000-01-15',
        'province' => 'Jawa Barat',
        'regency' => 'Kota Bandung',
        'district' => 'Sukasari',
        'email' => 'budi@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertRedirect('/login');
    $this->assertDatabaseHas('users', [
        'email' => 'budi@example.com',
        'role' => 2,
    ]);

    $login = $this->post('/login', [
        'email' => 'budi@example.com',
        'password' => 'password123',
    ]);
    $login->assertRedirect('/');
    $this->assertAuthenticated('web');

    $logout = $this->post('/logout');
    $logout->assertRedirect('/');
    $this->assertGuest('web');
});

test('organizer can register and login and logout', function () {
    $response = $this->post('/register-organizer', [
        'organization_name' => 'PT Maju Terus',
        'username' => 'majuterus',
        'phone_number' => '081298765432',
        'position' => 'HRD',
        'website' => 'https://majuterus.test',
        'tax_id' => '01.111.222.3-444.000',
        'province' => 'DKI Jakarta',
        'regency' => 'Jakarta Selatan',
        'district' => 'Setiabudi',
        'address_details' => 'Jl. Sudirman No 1',
        'email' => 'hr@majuterus.test',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertRedirect('/login');
    $this->assertDatabaseHas('organizers', [
        'email' => 'hr@majuterus.test',
        'username' => 'majuterus',
        'tax_id' => '01.111.222.3-444.000',
        'role' => 1,
    ]);

    $login = $this->post('/login', [
        'email' => 'hr@majuterus.test',
        'password' => 'password123',
    ]);
    $login->assertRedirect('/dashorg');
    $this->assertAuthenticated('organizer');

    $this->post('/logout')->assertRedirect('/');
    $this->assertGuest('organizer');
});

test('admin login redirects to dashboard and non-admin is blocked from dashboard', function () {
    $admin = User::create([
        'first_name' => 'Super',
        'email' => 'admin@test.local',
        'password' => Hash::make('password'),
        'role' => 0,
    ]);

    $regular = User::create([
        'first_name' => 'Regular',
        'email' => 'user@test.local',
        'password' => Hash::make('password'),
        'role' => 2,
    ]);

    $this->actingAs($regular, 'web')
        ->get('/dashboard')
        ->assertRedirect('/');

    $this->post('/logout');

    $this->post('/login', [
        'email' => 'admin@test.local',
        'password' => 'password',
    ])->assertRedirect('/dashboard');
});
