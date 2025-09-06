<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Justificatif de Rendez-vous</title>
<style>
  body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
  .header { text-align:center; margin-bottom: 20px; }
  .box { border:1px solid #ccc; padding:12px; border-radius:6px; }
</style>
</head>
<body>
  <div class="header">
    <h2>Clinique — Justificatif de prise de rendez-vous</h2>
    <small>Réf : {{ $rdv->reference }}</small>
  </div>

  <div class="box">
    <p><strong>Patient :</strong> {{ $rdv->patient->user->name }} ({{ $rdv->patient->user->email }})</p>
    <p><strong>Médecin :</strong> Dr {{ $rdv->medecin->user->name }} — {{ $rdv->medecin->specialite->nom }}</p>
    <p><strong>Date/Heure :</strong> {{ $rdv->date }} à {{ $rdv->heure }}</p>
    <p><strong>Mode paiement :</strong> {{ $rdv->mode_paiement }} — <strong>Statut :</strong> {{ $rdv->statut_paiement }}</p>
    <p><strong>Montant :</strong> {{ number_format($rdv->montant,0,',',' ') }} FCFA</p>
  </div>
</body>
</html>
