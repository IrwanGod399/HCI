<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Thread extends Model
{
    use HasFactory;
    protected $fillable = [
        'title', 'category_id', 'description', 'image',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function votes() {
        return $this->hasMany(Vote::class);
    }

    public function voteScore() {
        return $this->votes()->sum('vote');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

}
