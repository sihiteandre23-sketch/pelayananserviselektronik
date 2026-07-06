<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TicketCreatedConfirmationNotification extends Notification
{
    use Queueable;

    protected $ticket;

    public function __construct($ticket)
    {
        $this->ticket = $ticket;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'ticket_id' => $this->ticket->id,
            'message'   => 'Tiket servis Anda #' . $this->ticket->id . ' berhasil dibuat. Status awal: Pengecekan. Kami akan segera menghubungi Anda.',
            'url'       => route('tickets.index'),
            'type'      => 'ticket_created',
        ];
    }
}
