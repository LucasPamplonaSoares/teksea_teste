<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Document extends Model
{
    protected $fillable = [
        'title',
        'description',
        'type',
        'info',
        'file',
        'link',
        'path',
        'sector_id',
        'user_id',
        'is_public',
    ];
    public function sector(): BelongsTo
    {
        return $this->belongsTo(Sector::class);
    }
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function viewLogs()
    {
        return $this->hasMany(DocumentViewLog::class);
    }

}
