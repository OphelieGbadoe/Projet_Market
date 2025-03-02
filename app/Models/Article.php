<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class article extends Model
{
    use HasFactory;

    protected $fillable = [
     'photo', 
     'name',
     'quantity',
     'unity_price',
     'total_price',
     'comment',
     'statut'
    ];

    public function facture() {
		return $this->belongsTo(related: Facture::class);
	}

    public function categorie() {
		return $this->belongsTo(related: Categorie::class);
	}
}
