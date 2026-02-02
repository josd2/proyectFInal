<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Compra extends Model
{
    protected $table = 'compras';
    protected $primaryKey = 'id';
    protected $fillable = ['estado','total','pagado','qrDir','comprobanteDir','user_id','documento_id',];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function documento()
{
    // Esto le dice a Laravel: "Una Compra pertenece a un Documento"
    return $this->belongsTo(Documento::class);
}
}
