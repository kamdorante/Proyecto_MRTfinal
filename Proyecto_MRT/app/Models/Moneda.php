<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Moneda extends Model
{
    protected $table = 'monedas';
    
    public function empresa(): HasOne
    {
        return $this->hasOne(Empresa::class);
    } 
}
