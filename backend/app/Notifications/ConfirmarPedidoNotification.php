<?php

namespace App\Notifications;

use App\Models\Pedido;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ConfirmarPedidoNotification extends Notification
{
    use Queueable;

    protected $pedido;

    public function __construct(Pedido $pedido)
    {
        $this->pedido = $pedido;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('Confirmación de tu Pedido #' . $this->pedido->id)
                    ->line('Tu compra se ha procesado con éxito.')
                    ->line('Total: $' . $this->pedido->total)
                    ->action('Ver Pedido', url('/'))
                    ->line('Gracias por su preferencia.');
    }
}