<?php

namespace App\Notifications;

use App\Models\Process;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * Notification (cloche) envoyée à l'utilisateur qui a lancé une étape du workflow de scoring,
 * lorsque la commande en arrière-plan est terminée (succès ou erreur).
 */
class ProcessFinishedNotification extends Notification
{
    use Queueable;

    protected $process;

    protected $status;

    public function __construct(Process $process, string $status)
    {
        $this->process = $process;
        $this->status  = $status;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        $message = $this->status === 'completed'
            ? "✅ Étape {$this->process->order} terminée : {$this->process->name}"
            : "❌ Erreur à l'étape {$this->process->order} : {$this->process->name}";

        return [
            'message' => $message,
            'url'     => route('process.index'),
            'step_id' => $this->process->id,
            'status'  => $this->status,
        ];
    }
}
