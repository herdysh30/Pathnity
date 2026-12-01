<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'last_name',
        'username',
        'email',
        'password',
        'gender',
        'phone_number',
        'address',
        'headline',
        'birth_date',
        'avatar',
        'cover_image',
        'auth_provider',
        'auth_provider_id',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'birth_date' => 'date',
            'password' => 'hashed',
        ];
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function experiences(): HasMany
    {
        return $this->hasMany(Experience::class)->orderByDesc('is_current')->orderByDesc('start_date');
    }

    public function educations(): HasMany
    {
        return $this->hasMany(Education::class)->orderByDesc('start_year');
    }

    public function skills(): HasMany
    {
        return $this->hasMany(Skill::class)->orderBy('name');
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function getAvatarUrlAttribute(): string
    {
        $avatar = $this->avatar;
        if (!$avatar) {
            return asset('img/profile/avatar_default.png');
        }
        if (filter_var($avatar, FILTER_VALIDATE_URL)) {
            return $avatar;
        }
        if (Storage::disk('public')->exists($avatar)) {
            return asset('storage/' . $avatar);
        }
        if (file_exists(public_path($avatar))) {
            return asset($avatar);
        }

        return asset('img/profile/avatar_default.png');
    }

    public function getCoverUrlAttribute(): string
    {
        $cover = $this->cover_image;
        if ($cover && Storage::disk('public')->exists($cover)) {
            return asset('storage/' . $cover);
        }

        return asset('img/background/background.jpeg');
    }
}
