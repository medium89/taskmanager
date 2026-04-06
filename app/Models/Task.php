<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    /**
     * Разрешает массовое заполнение основных полей задачи
     */
    protected $fillable = [
        'title',
        'description',
        'status',
    ];
}
