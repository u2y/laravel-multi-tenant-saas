<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $table = 'submissions';

    protected $fillable = [
        'task_id',
        'comment',
        'file',
        'status',
    ];

    // Submission belongs to Task
    public function task()
    {
        return $this->belongsTo(Task::class, 'task_id');
    }
}