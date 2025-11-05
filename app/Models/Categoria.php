<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Categoria extends Model
{

    use HasFactory, Notifiable, HasApiTokens;

    protected $table = 'tbl_categorias';

    protected $primaryKey = 'iid';

    protected $keyType = 'integer';

    protected $fillable = 
    [
        'txtnombre_categoria',
        'txtfoto',
        'bactivo'
    ];

    protected $casts = 
    [
        'bactivo' => 'boolean',
    ];

    //relacion uno a muchos una categoria tiene muchos productos
    public function productos(): HasMany {

        return $this->hasMany(Producto::class, 'iidcategoria');

    }






    
}
