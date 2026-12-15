<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class FormularioController extends Controller
{
    public function mostrarFormulario()
    {
        $cartData = $this->obtenerDatosCarrito();

        return view('formularios.formulario', [
            'cartItems' => $cartData['items'],
            'cartSubtotal' => $cartData['subtotal'],
            'cartDiscount' => $cartData['discount'],
            'cartTotal' => $cartData['total'],
        ]);
    }

    public function procesarFormulario(Request $request)
    {
        $datosValidados = $request->validate([
            'correo' => ['required', 'email', 'max:255'],
            'nombres' => ['required', 'string', 'max:120'],
            'apellidos' => ['required', 'string', 'max:120'],
            'tipo_documento' => ['required', 'string', 'max:30'],
            'numero_documento' => ['required', 'string', 'max:30'],
            'celular' => ['required', 'string', 'max:20'],
            'metodo_pago' => ['nullable', 'string', 'max:50'],
        ]);

        session()->forget(['carrito', 'cart_open']);

        return redirect()
            ->route('productos.index')
            ->with('estado', '¡Compra registrada con éxito!');
    }

    private function obtenerDatosCarrito(): array
    {
        $carritoSesion = session()->get('carrito', []);

        if (!is_array($carritoSesion) || empty($carritoSesion)) {
            return [
                'items' => collect(),
                'subtotal' => 0,
                'discount' => 0,
                'total' => 0,
            ];
        }

        $ids = array_keys($carritoSesion);
        $productos = Producto::whereIn('id_producto', $ids)->get()->keyBy('id_producto');

        /** @var Collection $items */
        $items = collect();
        $total = 0.0;
        $subtotal = 0.0;

        foreach ($carritoSesion as $idProducto => $cantidadRaw) {
            $producto = $productos->get($idProducto) ?? $productos->get((int) $idProducto);
            if (!$producto) {
                continue;
            }

            $cantidad = max(1, (int) $cantidadRaw);
            $precioUnitario = (float) ($producto->valor_pro ?? 0);
            $precioOriginal = (float) ($producto->precio_original ?? $precioUnitario);
            $precioOriginal = max($precioOriginal, $precioUnitario);

            $subtotalItem = $precioUnitario * $cantidad;
            $subtotal += $precioOriginal * $cantidad;
            $total += $subtotalItem;

            $items->push([
                'producto' => $producto,
                'cantidad' => $cantidad,
                'subtotal' => $subtotalItem,
            ]);
        }

        $discount = max(0, $subtotal - $total);

        return [
            'items' => $items,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $total,
        ];
    }
}