<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penerimaan extends Model
{
    protected $table = 'penerimaan';
    protected $primaryKey = 'idpenerimaan';
    public $timestamps = false; // karena created_at dihandle DB (default CURRENT_TIMESTAMP)

    protected $fillable = [
        'idpengadaan',
        'iduser',
        'status',
    ];
}
