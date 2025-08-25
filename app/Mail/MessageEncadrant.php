<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MessageEncadrant extends Mailable
{
    use Queueable, SerializesModels;

    public $sujet;
    public $contenu; // Renommé de "message" à "contenu"

    public function __construct($sujet, $contenu)
    {
        $this->sujet = $sujet;
        $this->contenu = $contenu; // Renommé
    }

    public function build()
    {
        return $this->subject($this->sujet)
                    ->view('emails.message_encadrant')
                    ->with(['contenu' => $this->contenu]); // Renommé
    }
}