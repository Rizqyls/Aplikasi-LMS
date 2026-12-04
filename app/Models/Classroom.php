<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Classroom extends Model
{
    use HasFactory;

    protected $fillable = [
        'class_code',
        'name',
        'description',
        'token',
        'lecturer_id',
    ];

    public function lecturer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'lecturer_id');
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'class_enrollments', 'class_id', 'student_id')
            ->withPivot('enrolled_at');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(ClassEnrollment::class, 'class_id');
    }

    public function materials(): HasMany
    {
        return $this->hasMany(Material::class, 'class_id')->latest('uploaded_at');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class, 'class_id')->orderBy('deadline');
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class, 'class_id')->latest('created_at');
    }

    public function forumThreads(): HasMany
    {
        return $this->hasMany(ForumThread::class, 'class_id')->latest('created_at');
    }

    public function canBeAccessedBy(User $user): bool
    {
        if ($this->lecturer_id === $user->id) {
            return true;
        }

        return $this->students()->where('users.id', $user->id)->exists();
    }
}
