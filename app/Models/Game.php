<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'folder',
        'cover_path',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // URL ke index.html game
    public function indexUrl()
    {
        return url("games/{$this->folder}/index.html");
    }

    // URL ke cover (jika ada)
    public function coverUrl()
    {
        return $this->cover_path ? asset('storage/' . $this->cover_path) : null;
    }
}
