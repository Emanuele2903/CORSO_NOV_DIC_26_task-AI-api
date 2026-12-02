<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    // Un tag è applicato a molti task (relazione N-N).
    // Tabella ponte per convenzione: 'tag_task' (ordine alfabetico dei modelli).
    public function tasks()
    {
        return $this->belongsToMany(Task::class);
    }
}
