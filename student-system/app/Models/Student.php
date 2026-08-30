<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        // 'class_id',
        'class',
        'subject',
        'marks',
        'avg',
        'grade'
    ];

    // protected $casts = [
    //     'subject_scores' => 'array',
    // ];
    // public function classes()
    // {
    //     return $this->belongsTo(Classes::class,'class_id');
    // }
}
