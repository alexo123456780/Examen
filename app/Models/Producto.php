<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Producto extends Model
{

    use HasFactory, Notifiable, HasApiTokens;

    protected $table = 'tbl_productos';

    protected $primaryKey = 'iid';

    protected $keyType = 'integer';

    protected $fillable = 
    [
        'txtnombre',
        'txtfoto',
        'dprecio',
        'istock',
        'bactivo',
        'iidcategoria',
    ];

    protected $casts = 
    [
        'bactivo' => 'boolean',
        'dprecio' => 'float',
        'iidcategoria' => 'integer'
    ];

    //relacion uno a uno un producto pertecene a una categoria
    public function categoria(): BelongsTo{

        return $this->belongsTo(Categoria::class, 'iidcategoria');

    }





    
}
