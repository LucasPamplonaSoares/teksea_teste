<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Eventos extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'date',
        'time',
        'user_id',
    ];
    protected $casts = [
        'date' => 'date', 
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
