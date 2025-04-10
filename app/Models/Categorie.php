<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class categorie extends Model
{
    use HasFactory;
    protected $table = 'categories';  
    protected $fillable = [
        'photo',
        'name',
        'comment'     
    ];

    public function article()
    {
        return $this->hasMany( Article::class);
    }
}
