<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeanLister extends Model
{
    /** @use HasFactory<\Database\Factories\DeanListerFactory> */
    use HasFactory;

    protected $fillable = [
        'student_name',
        'student_number',
        'email',
        'department_id',
        'course',
        'year_level',
        'semester',
        'school_year',
        'gpa',
        'remarks',
        'image_path',
        'status',
        'published_at',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'gpa' => 'decimal:2',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class);
    }
}
