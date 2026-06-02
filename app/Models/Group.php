<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Group extends Model
{
    /** @use HasFactory<GroupFactory> */
    use HasFactory, Notifiable;
    protected $fillable = ['name', 'description', 'deadline'];

    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}
