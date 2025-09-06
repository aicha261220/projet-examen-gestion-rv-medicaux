<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    protected $fillable = ['rendez_vous_id','provider','provider_ref','montant','statut','meta'];
    protected $casts = ['meta'=>'array'];
    public function rdv(){ return $this->belongsTo(RendezVous::class,'rendez_vous_id'); }
}
