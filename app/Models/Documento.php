<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    protected $table = 'documentos';
    protected $primaryKey = 'id';
    protected $fillable = ['nombre','categoria','precio','estado','descripcion','docDir','version','visualizaciones'];

    public function compras(){
        return $this->hasMany(Compra::class);
    }
}
