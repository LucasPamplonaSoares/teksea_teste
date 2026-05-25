<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentViewLog extends Model
{
    protected $fillable = [
        'user_id',
        'document_id',
        'sector_id',
        'photo_path',
        'ip_address',
        'viewed_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}