<?php

namespace App\Providers;

use App\Models\Producto;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();

        View::composer('*', function ($view): void {
            if (! str_contains($view->name(), 'barra_nav')) {
                return;
            }

            $carrito = session()->get('carrito', []);
            $items = Producto::whereIn('id_producto', array_keys($carrito))
                ->get()
                ->map(function (Producto $producto) use ($carrito) {
                    $cantidad = (int) ($carrito[$producto->id_producto] ?? 0);

                    return [
                        'producto' => $producto,
                        'cantidad' => $cantidad,
                        'subtotal' => $cantidad * (float) $producto->valor_pro,
                    ];
                })
                ->filter(fn (array $item) => $item['cantidad'] > 0);

            $view->with('cartItems', $items)
                ->with('cartTotal', $items->sum('subtotal'));
        });
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
