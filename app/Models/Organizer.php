<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class Organizer extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'organization_name',
        'username',
        'phone_number',
        'website',
        'position',
        'tax_id',
        'address',
        'description',
        'email',
        'password',
        'avatar',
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
            'password' => 'hashed',
        ];
    }

    public function vacancies(): HasMany
    {
        return $this->hasMany(Vacancies::class, 'organizer_id');
    }

    public function applications(): HasManyThrough
    {
        return $this->hasManyThrough(
            Application::class,
            Vacancies::class,
            'organizer_id',
            'vacancy_id',
            'id',
            'id'
        );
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
}
