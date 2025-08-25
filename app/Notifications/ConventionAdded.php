<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Convention;

class ConventionAdded extends Notification
{
    use Queueable;

    protected $convention;

    public function __construct(Convention $convention)
    {
        $this->convention = $convention;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => "Une nouvelle convention de stage ({$this->convention->nom_fichier}) a été ajoutée pour votre stage.",
            'url' => route('etudiant.convention.download'),
        ];
    }

    public function toArray($notifiable)
    {
        return $this->toDatabase($notifiable);
    }
}