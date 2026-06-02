<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Task extends Model
{ 
     /** @use HasFactory<TaskFactory> */
    use HasFactory, Notifiable;
    protected $fillable = [
        'user_id',
        'group_id',
        'naam',
        'content',
        'status',
        'prioriteit',
        'deadline'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}