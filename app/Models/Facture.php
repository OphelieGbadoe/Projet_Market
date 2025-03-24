<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class facture extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_name',
        'firstname',
        'phone',
            
     ];
 
    
     public function article()
     {
         return $this->hasMany(related: Article::class);
 }

 public function user() {
    return $this->belongsTo(related: User::class);
}
}
