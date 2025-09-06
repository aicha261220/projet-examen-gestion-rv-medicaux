<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaiementController extends Controller
{
    public function init(Request $r, RendezVous $rdv)
    {
        abort_if($r->user()->patient?->id !== $rdv->patient_id, 403);
        // créer un enregistrement paiement "en_attente"
        $p = Paiement::create([
            'rendez_vous_id'=>$rdv->id,
            'provider'=>$r->get('provider','simulateur'),
            'montant'=>$rdv->montant,
            'statut'=>'en_attente',
            'meta'=>['note'=>'paiement simulé']
        ]);
        // retourner une URL de simulation (front redirige vers une page de succès)
        return response()->json([
            'payment_id'=>$p->id,
            'redirect_url'=>"http://localhost:4200/paiement/simulate/success?pid={$p->id}"
        ]);
    }

    public function confirm(Request $r, Paiement $paiement)
    {
        // appelé par la page de succès (ou un webhook réel)
        $paiement->update(['statut'=>'paye','provider_ref'=>Str::upper(Str::random(8))]);
        $rdv = $paiement->rdv;
        $rdv->update(['statut'=>'confirme','statut_paiement'=>'paye']);
        $rdv->patient->user->notify(new RdvConfirmeNotification($rdv));
        return response()->json(['message'=>'Paiement confirmé','rdv'=>$rdv->fresh()]);
    }
}

