<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
    AuthController,
    MedecinController,
    RendezVousController,
    PaiementController,
    PdfController,
    PlageHoraireController
};
Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);

Route::get('/medecins',[MedecinController::class,'index']); // recherche publique

Route::middleware('auth:sanctum')->group(function(){
    Route::get('/me',[AuthController::class,'me']);

    // Plages (médecin)
    Route::post('/plages',[PlageHoraireController::class,'store']);
    Route::get('/plages/mine',[PlageHoraireController::class,'mine']);

    // RDV (patient + médecin)
    Route::post('/rendezvous',[RendezVousController::class,'store']);
    Route::get('/mes-rendezvous',[RendezVousController::class,'myAppointments']);
    Route::patch('/rendezvous/{rdv}/statut',[RendezVousController::class,'setStatut']);

    // Paiement simulé
    Route::post('/paiement/{rdv}/init',[PaiementController::class,'init']);
    Route::post('/paiement/confirm/{paiement}',[PaiementController::class,'confirm']);

    // PDF
    Route::get('/pdf/rdv/{rdv}',[PdfController::class,'justificatif']);
});
