<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medecin extends Model
{
     protected $fillable = ['user_id','specialite_id','ville','bio'];
    public function user(){ return $this->belongsTo(User::class); }
    public function specialite(){ return $this->belongsTo(Specialite::class); }
    public function plages(){ return $this->hasMany(PlageHoraire::class); }
    public function rdvs(){ return $this->hasMany(RendezVous::class); }
}
