<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class FoundItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_name',
        'item_name',
        'contact_details', 
        'date_found',
        'description',
        'photo',
        'date_approved'
    ];

    protected $casts = [
        'date_found' => 'date',
        'date_approved' => 'datetime',
    ];

    // Add this accessor
    public function getPhotoUrlAttribute()
    {
        if (!empty($this->photo) && Storage::disk('public')->exists($this->photo)) {
            return Storage::url($this->photo);
        }
        
        return asset('assets/placeholder.png');
    }
}