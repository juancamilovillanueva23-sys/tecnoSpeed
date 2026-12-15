
<x-layouts::app.barra_nav :title="__('productos')">
</x-layouts::app.barra_nav>

<body class="bg-gray-50 min-h-screen flex flex-col">
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 py-6">
        <div class="flex flex-col lg:flex-row gap-6 items-start">
            <!-- Columna izquierda: Filtros -->
            <aside class="w-full lg:w-72 shrink-0">
                <x-layouts::app.filtros :title="__('productos')">
                </x-layouts::app.filtros>
            </aside>

            <!-- Columna derecha: Productos -->
            <div class="flex-1 min-w-0 w-full">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse ($productos as $producto)
                        <section class="w-full bg-white p-4 rounded-[32px] border-2 border-blue-700 flex flex-col justify-between shadow-sm">
                            <div>
                                <div class="w-full h-[180px] bg-black rounded-2xl p-2 flex items-center justify-center overflow-hidden">
                                    <img
                                        class="w-full h-full object-contain hover:scale-105 transition-transform duration-300"
                                        src="{{ asset($producto->id_imagen ?? 'storage/img/1.jpg') }}"
                                        alt="{{ $producto->nombre_pro }}"
                                        onerror="this.onerror=null; this.src='{{ asset('storage/img/1.jpg') }}';"
                                    >
                                </div>
                                <div class="bg-slate-400 rounded-lg p-2 mt-3 flex items-center justify-center min-h-[48px]">
                                    <h2 class="text-xs sm:text-sm font-bold uppercase text-gray-800 text-center leading-tight line-clamp-2" title="{{ $producto->nombre_pro }}">
                                        {{ $producto->nombre_pro }}
                                    </h2>
                                </div>
                            </div>
                            <article class="flex items-center justify-between mt-4">
                                <h3 class="text-gray-800 text-xl font-black">
                                    ${{ number_format($producto->valor_pro, 0, ',', '.') }}
                                </h3>
                                <a
                                    href="{{ route('ver_mas', $producto->id_producto) }}"
                                    class="bg-blue-700 px-4 py-2 rounded-2xl text-white hover:bg-blue-500 text-center font-bold text-sm whitespace-nowrap transition-colors"
                                >
                                    Ver más
                                </a>
                            </article>
                        </section>
                    @empty
                        <div class="col-span-full text-center py-12 bg-white rounded-3xl border-2 border-gray-200">
                            <h3 class="text-lg font-bold text-gray-600">No hay productos registrados</h3>
                            <p class="text-gray-400 text-sm mt-1">Intenta cambiar los filtros o agregar nuevos productos.</p>
                        </div>
                    @endforelse
                </div>

                @if($productos->hasPages())
                    <div class="flex justify-center items-center mt-10 mb-8 w-full
                        [&_p]:hidden
                        [&_nav>div:first-child]:hidden
                        [&_nav]:flex [&_nav]:items-center [&_nav]:gap-2 [&_nav]:bg-white [&_nav]:p-2 [&_nav]:rounded-2xl [&_nav]:shadow-sm [&_nav]:border [&_nav]:border-blue-100
                        [&_nav_a]:w-10 [&_nav_a]:h-10 [&_nav_a]:flex [&_nav_a]:items-center [&_nav_a]:justify-center [&_nav_a]:rounded-xl [&_nav_a]:bg-white [&_nav_a]:text-blue-700 [&_nav_a]:font-bold [&_nav_a]:text-sm [&_nav_a]:border [&_nav_a]:border-blue-200 [&_nav_a]:hover:bg-blue-50 [&_nav_a]:hover:border-blue-400 [&_nav_a]:transition-all
                        [&_nav_span[aria-disabled='true']>span]:w-10 [&_nav_span[aria-disabled='true']>span]:h-10 [&_nav_span[aria-disabled='true']>span]:flex [&_nav_span[aria-disabled='true']>span]:items-center [&_nav_span[aria-disabled='true']>span]:justify-center [&_nav_span[aria-disabled='true']>span]:rounded-xl [&_nav_span[aria-disabled='true']>span]:bg-gray-100 [&_nav_span[aria-disabled='true']>span]:text-gray-400 [&_nav_span[aria-disabled='true']>span]:text-sm [&_nav_span[aria-disabled='true']>span]:border [&_nav_span[aria-disabled='true']>span]:border-gray-200
                        [&_nav_span[aria-current='page']>span]:w-10 [&_nav_span[aria-current='page']>span]:h-10 [&_nav_span[aria-current='page']>span]:flex [&_nav_span[aria-current='page']>span]:items-center [&_nav_span[aria-current='page']>span]:justify-center [&_nav_span[aria-current='page']>span]:rounded-xl [&_nav_span[aria-current='page']>span]:bg-blue-700 [&_nav_span[aria-current='page']>span]:text-white [&_nav_span[aria-current='page']>span]:font-extrabold [&_nav_span[aria-current='page']>span]:text-sm [&_nav_span[aria-current='page']>span]:border [&_nav_span[aria-current='page']>span]:border-blue-700 [&_nav_span[aria-current='page']>span]:shadow-md">
                        {{ $productos->onEachSide(1)->links() }}
                    </div>
                @endif
            </div>
        </div>
    </main>

    <x-layouts::app.footer :title="__('footer')">
    </x-layouts::app.footer>
</body>

</html>


