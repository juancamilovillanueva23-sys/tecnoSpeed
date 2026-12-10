@php($cartOpen = session('cart_open', false) || request()->routeIs('carrito.index'))

<div id="cart-drawer" class="fixed inset-0 z-[100] {{ $cartOpen ? '' : 'hidden' }}" data-open="{{ $cartOpen ? 'true' : 'false' }}">
	<button type="button" data-cart-close class="absolute inset-0 bg-slate-950/45 backdrop-blur-[2px]" aria-label="Cerrar carrito"></button>
	<aside class="relative z-10 mr-auto flex h-screen h-dvh w-full max-w-xl flex-col bg-white shadow-2xl" role="dialog" aria-modal="true" aria-labelledby="cart-title">
		<header class="flex shrink-0 items-center justify-between border-b border-slate-200 px-5 py-5 sm:px-7">
			<div>
				<p class="text-xs font-bold uppercase text-blue-700">TecnoSpeed</p>
				<h1 id="cart-title" class="mt-1 text-2xl font-bold text-slate-900">Tu carrito</h1>
				<p class="mt-1 text-sm text-slate-500">{{ $cartItems->sum('cantidad') }} productos</p>
			</div>
			<div class="flex items-center gap-2">
				<button type="button" data-cart-close data-cart-close-focus class="inline-flex h-10 w-10 items-center justify-center rounded-full text-slate-600 hover:bg-slate-100" aria-label="Seguir comprando y cerrar carrito" title="Seguir comprando">
					<i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i>
				</button>
			</div>
		</header>

		@if (session('estado'))
			<p role="status" class="mx-5 mt-4 shrink-0 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 sm:mx-7">{{ session('estado') }}</p>
		@endif

		@if ($cartItems->isEmpty())
			<section class="flex flex-1 flex-col items-center justify-center px-6 text-center">
				<i class="fa-solid fa-cart-shopping text-4xl text-slate-400" aria-hidden="true"></i>
				<h2 class="mt-4 text-xl font-bold text-slate-900">Tu carrito está vacío</h2>
				<p class="mt-2 max-w-xs text-sm text-slate-600">Explora el catálogo y agrega los productos que te interesan.</p>
				<a href="{{ route('productos.index') }}" class="mt-6 inline-flex rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white hover:bg-blue-800">Ver productos</a>
			</section>
		@else
			<section class="min-h-0 flex-1 divide-y divide-slate-200 overflow-y-auto px-5 sm:px-7" aria-label="Productos en el carrito">
				@foreach ($cartItems as $item)
					@php($producto = $item['producto'])
					<article class="grid grid-cols-[72px_minmax(0,1fr)] gap-3 py-5 sm:grid-cols-[88px_minmax(0,1fr)] sm:gap-4">
						<img src="{{ asset($producto->id_imagen ?? 'storage/img/1.jpg') }}" alt="{{ $producto->nombre_pro }}" class="h-[72px] w-[72px] rounded-lg border border-slate-200 bg-white object-contain p-1.5 sm:h-[88px] sm:w-[88px]">
						<div class="min-w-0">
							<div class="flex items-start justify-between gap-3">
								<div class="min-w-0">
									<h2 class="line-clamp-2 text-sm font-semibold text-slate-900">{{ $producto->nombre_pro }}</h2>
									<p class="mt-1 text-sm text-slate-600">${{ number_format($producto->valor_pro, 0, ',', '.') }} c/u</p>
								</div>
								<p class="shrink-0 text-sm font-bold text-slate-900">${{ number_format($item['subtotal'], 0, ',', '.') }}</p>
							</div>
							<div class="mt-3 flex flex-wrap items-center justify-between gap-3">
								<form action="{{ route('carrito.actualizar', $producto->id_producto) }}" method="POST" class="flex items-center gap-2">
									@csrf
									@method('PUT')
									<label for="cantidad-carrito-{{ $producto->id_producto }}" class="sr-only">Cantidad</label>
									<input id="cantidad-carrito-{{ $producto->id_producto }}" name="cantidad" type="number" min="1" max="99" value="{{ $item['cantidad'] }}" required class="w-16 rounded-md border border-slate-300 px-2 py-1.5 text-center text-sm text-slate-900">
									<button type="submit" class="text-sm font-semibold text-blue-700 hover:text-blue-900">Actualizar</button>
								</form>
								<form action="{{ route('carrito.eliminar', $producto->id_producto) }}" method="POST">
									@csrf
									@method('DELETE')
									<button type="submit" aria-label="Eliminar {{ $producto->nombre_pro }}" class="text-sm font-semibold text-red-700 hover:text-red-900">Eliminar</button>
								</form>
							</div>
						</div>
					</article>
				@endforeach
			</section>

			<footer class="shrink-0 border-t border-slate-200 bg-white px-5 py-5 sm:px-7">
				<div class="flex justify-between text-lg font-bold text-slate-900">
					<span>Total</span>
					<span>${{ number_format($cartTotal, 0, ',', '.') }}</span>
				</div>
				<p class="mt-2 text-xs text-slate-500">El envío se calcula al finalizar la compra.</p>
				<button type="button" disabled class="mt-5 w-full cursor-not-allowed rounded-lg bg-slate-300 px-4 py-3 font-semibold text-slate-600" title="El pago aún no está configurado">Continuar al pago</button>
			</footer>
		@endif
	</aside>
</div>

<script>
(() => {
	const drawer = document.getElementById('cart-drawer');
	const openButton = document.getElementById('cart-open');

	if (!drawer || !openButton) {
		return;
	}

	const setOpen = (open) => {
		drawer.classList.toggle('hidden', !open);
		document.body.classList.toggle('overflow-hidden', open);
		openButton.setAttribute('aria-expanded', String(open));

		if (open) {
			drawer.querySelector('[data-cart-close-focus]')?.focus();
		} else {
			openButton.focus();
		}
	};

	openButton.addEventListener('click', () => setOpen(true));
	drawer.querySelectorAll('[data-cart-close]').forEach((button) => {
		button.addEventListener('click', () => setOpen(false));
	});
	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape' && !drawer.classList.contains('hidden')) {
			setOpen(false);
		}
	});

	if (drawer.dataset.open === 'true') {
		setOpen(true);
	}
})();
</script>