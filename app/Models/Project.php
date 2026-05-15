<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'owner_name',
        'project_year',
        'location',
        'description',
        'image',
        'status',
        'date_started',
        'date_completed',
        'user_id',
    ];

    protected $casts = [
        'date_started'   => 'date',
        'date_completed' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}