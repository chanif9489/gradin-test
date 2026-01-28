<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Courier extends Model
{
    protected $fillable = [
        'code',
        'name',
        'phone',
        'email',
        'address',
        'photo',
        'level',
        'courier_type',
        'vehicle_type',
        'vehicle_plate',
        'operational_area',
        'joined_at',
        'status',
        'availability_status',
        'is_online',
        'notes',
    ];

    protected $casts = [
        'joined_at' => 'date',
        'is_online' => 'boolean',
    ];

    public function scopeSearch($query, $search)
    {
        if (!$search) return $query;


        $keywords = preg_split('/\s+/', $search);


        return $query->where(function ($q) use ($keywords) {
            foreach ($keywords as $word) {
                $q->where('name', 'LIKE', "%{$word}%");
            }
        });
    }


    public function scopeLevelIn($query, array $levels)
    {
        return $query->whereIn('level', $levels);
    }


    public function scopeSortBy($query, $sort)
    {
        return match ($sort) {
            'joined_at' => $query->orderBy('joined_at', 'desc'),
            default => $query->orderBy('name'),
        };
    }
}
