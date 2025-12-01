<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForReview extends Model
{
    use HasFactory;

    protected $table = 'for_review';

    protected $fillable = [
        'student_name',
        'item_name',
        'contact_details',
        'date_found',
        'description',
        'photo',
        'status'
    ];

    protected $casts = [
        'date_found' => 'date',
        'created_at' => 'datetime',
    ];
}