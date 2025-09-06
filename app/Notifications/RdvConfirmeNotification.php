<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
class RdvConfirmeNotification extends Notification implements ShouldQueue
{
    use Queueable;
    public function __construct(public RendezVous $rdv){}

    public function via($notifiable){ return ['mail']; }

    public function toMail($notifiable)
    {
        $r = $this->rdv->load('medecin.user','patient.user','medecin.specialite');
        return (new MailMessage)
            ->subject('Rendez-vous confirmé')
            ->greeting('Bonjour '.$notifiable->name)
            ->line('Votre rendez-vous est confirmé.')
            ->line('Médecin : Dr '.$r->medecin->user->name.' ('.$r->medecin->specialite->nom.')')
            ->line('Date/Heure : '.$r->date.' '.$r->heure)
            ->line('Référence : '.$r->reference)
            ->action('Télécharger le justificatif', url('/api/pdf/rdv/'.$r->id));
    }
}
