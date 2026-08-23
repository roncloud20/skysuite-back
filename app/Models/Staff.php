<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;

class Staff extends Model
{
    /** @use HasFactory<\Database\Factories\StaffFactory> */
    use HasFactory, SoftDeletes;

    #fillable
    protected $fillable = [
        'name',
        'email',
        'phone',
        'position',
        'department',
        'hire_date',
    ];

    public function getFullNameAttribute(): string
    {
        return $this->name;
    }

    // for active staff
    public function scopeActive(Builder $query)
    {
        return $query->where('status', 'active');
    }
}
