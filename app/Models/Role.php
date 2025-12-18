<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'role';
    protected $primaryKey = 'idrole';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nama_role',
        'status'
    ];
}
