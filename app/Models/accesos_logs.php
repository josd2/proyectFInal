<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class accesos_logs extends Model
{
    protected $table = 'accesos_logs';
    protected $primaryKey = 'id';
    protected $fillable = ['user_id','documento_id','ip_address'];

    public function user() { return $this->belongsTo(User::class); }
    public function documento() { return $this->belongsTo(Documento::class); }
}
