<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'project_id',
        'title',
        'description',
        'status',
        'priority',
        'due_date',
    ];

    // 1 task dimiliki oleh 1 user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 1 task boleh masuk ke 1 project
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}