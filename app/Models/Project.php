<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    // Un progetto raccoglie molti task (relazione 1-N, lato "uno").
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
