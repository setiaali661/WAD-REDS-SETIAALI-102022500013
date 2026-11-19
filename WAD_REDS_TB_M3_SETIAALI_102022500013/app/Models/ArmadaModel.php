<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArmadaModel extends Model
{
    protected $table = 'armada';

    protected $primaryKey = 'id_armada';

    public $timestamps = false;

    protected $fillable = [
        'plat',
        'merk',
        'tahun',
        'status'
    ];
}