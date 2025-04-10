<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class article extends Model
{
    use HasFactory;

    
    protected $fillable = [
     'name',
     'quantity',
     'unity_price',
     'total_price',
     'comment',
     'statut',
     'categorie_id'
    ];


    public function categorie() {
		return $this->belongsTo(related: Categorie::class);
	}

  public function factures()
    {
        return $this->belongsToMany(Facture::class, 'associations', 'article_id', 'facture_id');
    }
}
