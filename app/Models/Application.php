<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Application extends Model
{
    use HasFactory;

    public const STATUSES = [
        'pending',
        'interview',
        'accepted',
        'rejected',
        'interview-rejected',
        'fired',
    ];

    protected $fillable = [
        'user_id',
        'vacancy_id',
        'cover_letter',
        'resume',
        'status',
        'interview_message',
        'accept_message',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vacancy(): BelongsTo
    {
        return $this->belongsTo(Vacancies::class);
    }
}
