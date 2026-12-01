<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'name',
        'description',
        'duration',
        'fee',
        'difficulty',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'fee' => 'decimal:2',
        ];
    }

    /**
     * A course belongs to the user who created it.
     * (user_id is not fillable: the owner is always the logged-in user.)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
