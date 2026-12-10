<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DetalleCarritoController extends Controller
{
    public function index(): View
    {
        return view('carrito');
    }

    public function agregar(Request $request, int $id): RedirectResponse
    {
        $datos = $request->validate([
            'cantidad' => ['required', 'integer', 'min:1', 'max:99'],
        ]);
        $producto = Producto::findOrFail($id);
        $carrito = session()->get('carrito', []);
        $carrito[$producto->id_producto] = min(99, (int) ($carrito[$producto->id_producto] ?? 0) + $datos['cantidad']);
        session()->put('carrito', $carrito);

        return redirect()->back()
            ->with('cart_open', true)
            ->with('estado', 'Producto agregado al carrito.');
    }

    public function actualizar(Request $request, int $id): RedirectResponse
    {
        $datos = $request->validate([
            'cantidad' => ['required', 'integer', 'min:1', 'max:99'],
        ]);
        $carrito = session()->get('carrito', []);
        abort_unless(array_key_exists($id, $carrito), 404);

        $carrito[$id] = $datos['cantidad'];
        session()->put('carrito', $carrito);

        return redirect()->back()
            ->with('cart_open', true)
            ->with('estado', 'Cantidad actualizada.');
    }

    public function eliminar(int $id): RedirectResponse
    {
        $carrito = session()->get('carrito', []);
        unset($carrito[$id]);
        session()->put('carrito', $carrito);

        return redirect()->back()
            ->with('cart_open', true)
            ->with('estado', 'Producto eliminado del carrito.');
    }
}
