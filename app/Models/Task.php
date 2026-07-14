<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $table = 'tasks';

    protected $fillable = [
        'title',
        'description',
        'status'
    ];

    // One Task has Many Submissions
    public function submissions()
    {
        return $this->hasMany(Submission::class, 'task_id');
    }
}