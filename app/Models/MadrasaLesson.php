<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MadrasaLesson extends Model
{
    protected $table = 'madrasa_lessons';

    protected $fillable = ['class_name', 'book_name', 'teacher_name', 'taught_on', 'homework_ayah', 'ready', 'plan'];

    protected $casts = ['taught_on' => 'date', 'ready' => 'boolean'];
}
