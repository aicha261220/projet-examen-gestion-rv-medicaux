<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RendezVous extends Model
{
   protected $fillable = [
        'reference','medecin_id','patient_id','date','heure',
        'mode_paiement','statut','statut_paiement','montant'
    ];
    public function medecin(){ return $this->belongsTo(Medecin::class); }
    public function patient(){ return $this->belongsTo(Patient::class); }
    public function paiement(){ return $this->hasOne(Paiement::class); }
}
