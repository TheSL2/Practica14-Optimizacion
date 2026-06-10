<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Jobs\EnviarConfirmacionPedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Events\NuevoPedidoRecibido;

class PedidoController extends Controller
{
    public function store(Request $request)
    {
        $pedido = DB::transaction(function () use ($request) {
            $p = Pedido::create([
                'user_id' => auth()->id() ?? 1,
                'total' => collect($request->items)->sum(fn($i) => $i['precio_unitario'] * $i['cantidad']),
                'estado' => 'pendiente'
            ]);

            foreach ($request->items as $item) {
                $p->items()->create([
                    'producto_id' => $item['producto_id'],
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio_unitario']
                ]);
            }

            return $p;
        });

        EnviarConfirmacionPedido::dispatch($pedido)->delay(now()->addSeconds(5));
        broadcast(new NuevoPedidoRecibido($pedido))->toOthers();

        return response()->json(['pedido_id' => $pedido->id], 201);
    }

    public function show($id)
    {
        return response()->json(Pedido::findOrFail($id));
    }
}