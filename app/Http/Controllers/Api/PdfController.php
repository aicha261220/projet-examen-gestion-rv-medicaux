<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Barryvdh\DomPDF\Facade\Pdf;

class PdfController extends Controller
{
    public function justificatif(RendezVous $rdv)
    {
        // sécurité: patient du RDV ou médecin du RDV
        $u = request()->user();
        abort_if(!($u->patient?->id===$rdv->patient_id || $u->medecin?->id===$rdv->medecin_id),403);

        $data = ['rdv'=>$rdv->load('patient.user','medecin.user','medecin.specialite')];
        $pdf = Pdf::loadView('pdfs.rdv', $data);
        return $pdf->download("justificatif_{$rdv->reference}.pdf");
    }
}

