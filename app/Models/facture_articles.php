<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class facture_articles extends Model
{
    use HasFactory;
    protected $fillable=[
        'facture_id',
        'article_id',
        'article_name',
        'article_quantity',
        'unity_price',
        'total_price',
    ];

    public function article()
{
    return $this->belongsTo(Article::class);
}

public function facture()
{
    return $this->belongsTo(Facture::class);
}

}
