<?php

namespace App\Models;
use Illuminate\Support\Str;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aviso extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'date',
        'cover_image',
        'user_id',
        'sector_id',
        'is_public',
    ];


    protected $dates = ['date'];

    protected $casts = [
        'date' => 'date', 
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sector()
    {
        return $this->belongsTo(Sector::class);
    }


    protected static function booted()
    {
        static::creating(function ($aviso) {
            $aviso->slug = Str::slug($aviso->title);
        });

        static::updating(function ($aviso) {
            $aviso->slug = Str::slug($aviso->title);
        });
    }


}
