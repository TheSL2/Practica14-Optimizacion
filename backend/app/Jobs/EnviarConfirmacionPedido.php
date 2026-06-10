<?php

namespace App\Jobs;

use App\Models\Pedido;
use App\Notifications\ConfirmarPedidoNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class EnviarConfirmacionPedido implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $pedido;

    public function __construct(Pedido $pedido)
    {
        $this->pedido = $pedido;
    }

    public function handle()
    {
        $usuario = $this->pedido->user;

        if ($usuario) {
            $usuario->notify(new ConfirmarPedidoNotification($this->pedido));
        }

        $this->pedido->update([
            'estado' => 'completado',
            'email_enviado_at' => now()
        ]);
    }
}