<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Str;
use App\Notifications\RdvConfirmeNotification;

class RendezVousController extends Controller
{
    public function store(Request $r)
    {
        $data = $r->validate([
            'medecin_id'=>'required|exists:medecins,id',
            'date'=>'required|date',
            'heure'=>'required',
            'mode_paiement'=>'required|in:en_ligne,au_cabinet'
        ]);
        $patient = $r->user()->patient;
        abort_if(!$patient,403,'Réservé aux patients');

        $rdv = RendezVous::create([
            'reference'=>Str::upper(Str::random(10)),
            'medecin_id'=>$data['medecin_id'],
            'patient_id'=>$patient->id,
            'date'=>$data['date'],
            'heure'=>$data['heure'],
            'mode_paiement'=>$data['mode_paiement'],
            'statut'=>$data['mode_paiement']==='en_ligne' ? 'en_attente' : 'confirme',
            'statut_paiement'=>$data['mode_paiement']==='en_ligne' ? 'en_attente' : 'paye',
            'montant'=>20000,
        ]);

        if($rdv->mode_paiement==='au_cabinet'){
            // Envoi mail de confirmation immédiat
            $r->user()->notify(new RdvConfirmeNotification($rdv));
        }

        return response()->json($rdv->load('medecin.user','medecin.specialite'),201);
    }

    public function myAppointments(Request $r)
    {
        $user = $r->user();
        if($user->hasRole('patient')){
            return $user->patient->rdvs()->with('medecin.user','medecin.specialite')->latest()->get();
        }
        if($user->hasRole('medecin')){
            return $user->medecin->rdvs()->with('patient.user')->latest()->get();
        }
        return response()->json([],200);
    }

    public function setStatut(Request $r, RendezVous $rdv)
    {
        $r->validate(['statut'=>'required|in:confirme,refuse,termine']);
        // sécurité: seul médecin propriétaire peut changer
        abort_if($r->user()->medecin?->id !== $rdv->medecin_id, 403);
        $rdv->update(['statut'=>$r->statut]);
        if($rdv->statut==='confirme'){
            $rdv->patient->user->notify(new RdvConfirmeNotification($rdv));
        }
        return $rdv->refresh();
    }
}
