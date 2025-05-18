<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class facture extends Model
{
    use HasFactory;

    protected $fillable = [
        'Numero_facture',
        'client_name',
        'firstname',
        'phone',
        'email',
        'user_id',
        'user_name',
     ];
 
    
     

 public function user() {
    return $this->belongsTo(related: User::class);
}

public function lignes()
{
    return $this->hasMany(facture_articles::class);
}
}

