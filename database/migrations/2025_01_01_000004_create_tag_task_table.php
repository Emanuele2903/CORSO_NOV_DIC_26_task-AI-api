<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Tabella ponte della relazione N-N tra task e tag.
    // Nome secondo la convenzione di Laravel: i due modelli in ordine
    // alfabetico, quindi 'tag_task'. Così le relazioni belongsToMany la
    // trovano da sole, senza dover indicare il nome.
    public function up(): void
    {
        Schema::create('tag_task', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
            // Una stessa coppia task-tag non si ripete.
            $table->unique(['task_id', 'tag_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tag_task');
    }
};
