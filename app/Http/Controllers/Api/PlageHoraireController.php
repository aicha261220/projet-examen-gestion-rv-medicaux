<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PlageHoraireController extends Controller
{
    public function store(Request $r)
    {
        $r->validate([
            'jour'=>'required|date','debut'=>'required','fin'=>'required'
        ]);
        $medecin = $r->user()->medecin;
        abort_if(!$medecin,403,'Réservé aux médecins');
        $ph = $medecin->plages()->create($r->only('jour','debut','fin')+['active'=>true]);
        return response()->json($ph,201);
    }

    public function mine(Request $r)
    {
        $med = $r->user()->medecin;
        abort_if(!$med,403);
        return $med->plages()->orderBy('jour','asc')->get();
    }
}

