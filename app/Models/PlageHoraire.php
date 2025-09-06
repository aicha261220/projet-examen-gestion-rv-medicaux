<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlageHoraire extends Model
{
    protected $fillable = ['medecin_id','jour','debut','fin','active'];
    public function medecin(){ return $this->belongsTo(Medecin::class); }
}
