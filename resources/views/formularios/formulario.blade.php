
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario Compras</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

@php
    $itemsCollection = collect($cartItems ?? []);

    $subtotalCalculado = isset($cartSubtotal)
        ? (float) $cartSubtotal
        : (float) $itemsCollection->sum(function ($item) {
            $producto = $item['producto'] ?? null;
            $cantidad = (int) ($item['cantidad'] ?? 1);
            $precioBase = is_object($producto)
                ? ($producto->precio_original ?? $producto->valor_pro ?? 0)
                : ($producto['precio_original'] ?? $producto['valor_pro'] ?? $item['valor_pro'] ?? 0);
            return (float) $precioBase * $cantidad;
        });

    $totalCalculado = isset($cartTotal)
        ? (float) $cartTotal
        : (float) $itemsCollection->sum(function ($item) {
            if (isset($item['subtotal'])) {
                return (float) $item['subtotal'];
            }
            $producto = $item['producto'] ?? null;
            $cantidad = (int) ($item['cantidad'] ?? 1);
            $precioUnitario = is_object($producto)
                ? ($producto->valor_pro ?? 0)
                : ($producto['valor_pro'] ?? $item['valor_pro'] ?? 0);
            return (float) $precioUnitario * $cantidad;
        });

    if ($subtotalCalculado < $totalCalculado) {
        $subtotalCalculado = $totalCalculado;
    }

    $resumenProductosTexto = $itemsCollection->map(function ($item) {
        $producto = $item['producto'] ?? null;
        $nombre = is_object($producto)
            ? ($producto->nombre_pro ?? 'Producto')
            : ($producto['nombre_pro'] ?? $item['nombre_pro'] ?? 'Producto');
        $cantidad = (int) ($item['cantidad'] ?? 1);
        $precioUnitario = (float) (is_object($producto)
            ? ($producto->valor_pro ?? 0)
            : ($producto['valor_pro'] ?? $item['valor_pro'] ?? 0));
        $subtotal = (float) ($item['subtotal'] ?? ($precioUnitario * $cantidad));

        return "• {$cantidad}x {$nombre} ($" . number_format($subtotal, 0, ',', '.') . ")";
    })->implode("\n");

    $carritoUrl = \Illuminate\Support\Facades\Route::has('carrito.index')
        ? route('carrito.index')
        : url('/carrito');

    $formularioActionUrl = \Illuminate\Support\Facades\Route::has('formulario.procesar')
        ? route('formulario.procesar')
        : url('/formulario');

    // Pon aquí el número de WhatsApp del asesor (código país + número, sin + ni espacios)
    $whatsappAsesor = '573000000000';
@endphp

<body class="bg-gray-50 min-h-screen flex flex-col">

    <x-layouts::app.barra_nav :title="__('formulario')"></x-layouts::app.barra_nav>

    <main class="flex-1 pt-8 pb-24 px-4">
        <div class="max-w-5xl w-full mx-auto space-y-6">

            <!-- Línea de Progreso: Solo Carrito -> Datos -> Pago -->
            <div class="flex items-center justify-between max-w-xl mx-auto px-4 py-2">
                <!-- Paso 1: Carrito -->
                <a href="{{ $carritoUrl }}" class="flex flex-col items-center text-black font-medium group">
                    <div class="w-10 h-10 rounded-full border-2 border-blue-700 bg-white text-blue-700 flex items-center justify-center mb-1 transition group-hover:bg-blue-50">
                        🛒
                    </div>
                    <span class="text-xs md:text-sm">Carrito</span>
                </a>

                <div class="flex-1 h-1 bg-blue-700 mx-2 transition-colors duration-300"></div>

                <!-- Paso 2: Datos -->
                <button type="button" id="step-btn-datos" class="flex flex-col items-center text-black font-medium cursor-pointer">
                    <div id="step-circle-datos" class="w-10 h-10 rounded-full bg-blue-700 text-white flex items-center justify-center mb-1 transition-colors duration-300">
                        👤
                    </div>
                    <span class="text-xs md:text-sm">Datos</span>
                </button>

                <div id="line-2-3" class="flex-1 h-1 bg-gray-300 mx-2 transition-colors duration-300"></div>

                <!-- Paso 3: Pago -->
                <button type="button" id="step-btn-pago" class="flex flex-col items-center text-gray-500 font-medium cursor-pointer">
                    <div id="step-circle-pago" class="w-10 h-10 rounded-full border-2 border-gray-300 bg-white text-gray-500 flex items-center justify-center mb-1 transition-colors duration-300">
                        💲
                    </div>
                    <span class="text-xs md:text-sm">Pago</span>
                </button>
            </div>

            <h1 id="titulo-paso" class="text-2xl md:text-3xl font-bold text-center text-gray-800">Ingresar datos</h1>

            <!-- Contenedor Principal -->
            <form id="formCompra" action="{{ $formularioActionUrl }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
                @csrf

                <!-- Columna Izquierda: Datos o Pago -->
                <div class="lg:col-span-2">

                    <!-- SECCIÓN DATOS -->
                    <div id="seccion-datos" class="bg-white rounded-2xl border-2 border-blue-700 p-6 md:p-7 space-y-5 shadow-sm">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label for="correo" class="block font-semibold text-gray-700 mb-1 text-sm">*Correo electrónico</label>
                                <input type="email" id="correo" name="correo" required placeholder="Correo electrónico"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg outline-none focus:border-blue-600 bg-blue-50/30 text-gray-700 text-sm">
                            </div>
                            <div>
                                <label for="nombres" class="block font-semibold text-gray-700 mb-1 text-sm">*Nombres</label>
                                <input type="text" id="nombres" name="nombres" required placeholder="Nombres"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg outline-none focus:border-blue-600 bg-blue-50/30 text-gray-700 text-sm">
                            </div>
                            <div>
                                <label for="apellidos" class="block font-semibold text-gray-700 mb-1 text-sm">*Apellidos</label>
                                <input type="text" id="apellidos" name="apellidos" required placeholder="Apellidos"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg outline-none focus:border-blue-600 bg-blue-50/30 text-gray-700 text-sm">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label for="tipoDocumento" class="block font-semibold text-gray-700 mb-1 text-sm">*Tipo de documento</label>
                                <select id="tipoDocumento" name="tipo_documento" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg outline-none focus:border-blue-600 bg-white text-gray-700 text-sm cursor-pointer">
                                    <option value="">Seleccionar...</option>
                                    <option value="CC" selected>CC - Cédula de Ciudadanía</option>
                                    <option value="CE">CE - Cédula de Extranjería</option>
                                    <option value="TI">TI - Tarjeta de Identidad</option>
                                </select>
                            </div>
                            <div>
                                <label for="numDocumento" class="block font-semibold text-gray-700 mb-1 text-sm">*Número de documento</label>
                                <input type="tel" id="numDocumento" name="numero_documento" required placeholder="Número de documento"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg outline-none focus:border-blue-600 text-gray-700 text-sm">
                            </div>
                            <div>
                                <label for="celular" class="block font-semibold text-gray-700 mb-1 text-sm">*Teléfono Celular</label>
                                <div class="flex border border-gray-300 rounded-lg overflow-hidden focus-within:border-blue-600 bg-white">
                                    <span class="bg-gray-50 px-2.5 py-2 border-r border-gray-300 text-xs font-medium text-gray-600 flex items-center gap-1 select-none">
                                        🇨🇴 +57
                                    </span>
                                    <input type="tel" id="celular" name="celular" maxlength="10" required placeholder="Celular"
                                        class="w-full px-3 py-2 outline-none text-gray-700 text-sm">
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center space-x-3 pt-1">
                            <input type="checkbox" id="terminos" name="terminos" required
                                class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
                            <label for="terminos" class="text-sm text-gray-600 cursor-pointer select-none">
                                Autorizo el uso de mis datos en los siguientes
                                <a href="#" class="text-blue-700 hover:underline font-medium">términos y condiciones</a>
                            </label>
                        </div>
                    </div>

                    <!-- SECCIÓN PAGO -->
                    <div id="seccion-pago" class="hidden bg-white rounded-2xl border-2 border-blue-700 p-6 md:p-7 space-y-5 shadow-sm">
                        <div class="flex items-center justify-between border-b border-gray-200 pb-3">
                            <h2 class="text-lg font-bold text-gray-800">Método de pago</h2>
                            <button type="button" id="btn-editar-datos" class="text-sm font-semibold text-blue-700 hover:underline cursor-pointer">
                                ← Editar datos personales
                            </button>
                        </div>

                        <div id="resumen-comprador" class="rounded-xl bg-blue-50/60 border border-blue-100 p-3.5 text-xs text-gray-700 space-y-1"></div>

                        <div class="space-y-3">
                            <label class="flex items-center justify-between gap-3 p-4 border-2 border-emerald-500 bg-emerald-50/40 rounded-xl cursor-pointer">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="metodo_pago" value="whatsapp_asesor" checked class="h-4 w-4 text-emerald-600">
                                    <div>
                                        <span class="block text-sm font-bold text-gray-900">💬 WhatsApp con el asesor</span>
                                        <span class="block text-xs text-gray-600">Coordina y realiza tu pago directamente por WhatsApp con un asesor de TecnoSpeed.</span>
                                    </div>
                                </div>
                                <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 shrink-0">WhatsApp</span>
                            </label>
                        </div>
                    </div>

                </div>

                <!-- Columna Derecha: Resumen de Precios -->
                <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm space-y-4">
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal:</span>
                            <span class="font-semibold text-gray-800">$ {{ number_format($subtotalCalculado, 0, ',', '.') }}</span>
                        </div>

                        <hr class="border-gray-200 my-2">
                        <div class="flex justify-between text-base font-bold text-gray-900">
                            <span>Total</span>
                            <span>$ {{ number_format($totalCalculado, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="space-y-2 pt-2">
                        <button type="submit" id="btn-continuar"
                            class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3 px-4 rounded-xl shadow transition duration-200 text-center cursor-pointer">
                            Continuar
                        </button>
                        <a href="{{ $carritoUrl }}"
                            class="block w-full text-center border border-blue-500 text-blue-700 hover:bg-blue-50 font-medium py-2.5 px-4 rounded-xl transition duration-200 text-sm">
                            Volver al carrito
                        </a>
                    </div>
                </div>

            </form>
        </div>
    </main>

    <x-layouts::app.footer :title="__('footer')"></x-layouts::app.footer>

    <script>
        const WHATSAPP_ASESOR = "{{ $whatsappAsesor }}";
        const TOTAL_FORMATEADO = "$ {{ number_format($totalCalculado, 0, ',', '.') }}";
        const PRODUCTOS_TEXTO = `{!! addslashes($resumenProductosTexto) !!}`;

        const inputCorreo = document.getElementById('correo');
        const inputNombres = document.getElementById('nombres');
        const inputApellidos = document.getElementById('apellidos');
        const inputDocumento = document.getElementById('numDocumento');
        const inputCelular = document.getElementById('celular');
        const inputTipoDoc = document.getElementById('tipoDocumento');
        const checkTerminos = document.getElementById('terminos');
        const formCompra = document.getElementById('formCompra');

        const seccionDatos = document.getElementById('seccion-datos');
        const seccionPago = document.getElementById('seccion-pago');
        const tituloPaso = document.getElementById('titulo-paso');
        const btnContinuar = document.getElementById('btn-continuar');
        const btnEditarDatos = document.getElementById('btn-editar-datos');
        const resumenComprador = document.getElementById('resumen-comprador');

        const line23 = document.getElementById('line-2-3');
        const circleDatos = document.getElementById('step-circle-datos');
        const circlePago = document.getElementById('step-circle-pago');
        const btnStepDatos = document.getElementById('step-btn-datos');
        const btnStepPago = document.getElementById('step-btn-pago');

        let pasoActual = 'datos';

        function setPaso(paso) {
            pasoActual = paso;

            if (paso === 'datos') {
                seccionDatos.classList.remove('hidden');
                seccionPago.classList.add('hidden');
                tituloPaso.textContent = 'Ingresar datos';
                btnContinuar.textContent = 'Continuar';

                circleDatos.className = 'w-10 h-10 rounded-full bg-blue-700 text-white flex items-center justify-center mb-1 transition-colors duration-300';
                btnStepDatos.className = 'flex flex-col items-center text-black font-medium cursor-pointer';

                line23.className = 'flex-1 h-1 bg-gray-300 mx-2 transition-colors duration-300';
                circlePago.className = 'w-10 h-10 rounded-full border-2 border-gray-300 bg-white text-gray-500 flex items-center justify-center mb-1 transition-colors duration-300';
                btnStepPago.className = 'flex flex-col items-center text-gray-500 font-medium cursor-pointer';
            } else {
                seccionDatos.classList.add('hidden');
                seccionPago.classList.remove('hidden');
                tituloPaso.textContent = 'Finalizar pago';
                btnContinuar.textContent = 'Confirmar pago';

                line23.className = 'flex-1 h-1 bg-blue-700 mx-2 transition-colors duration-300';
                circlePago.className = 'w-10 h-10 rounded-full bg-blue-700 text-white flex items-center justify-center mb-1 transition-colors duration-300';
                btnStepPago.className = 'flex flex-col items-center text-black font-medium cursor-pointer';

                resumenComprador.innerHTML = `
                    <p><span class="font-semibold">Comprador:</span> ${inputNombres.value.trim()} ${inputApellidos.value.trim()}</p>
                    <p><span class="font-semibold">Documento:</span> ${inputTipoDoc.value} ${inputDocumento.value.trim()} | <span class="font-semibold">Celular:</span> +57 ${inputCelular.value.trim()}</p>
                    <p><span class="font-semibold">Correo:</span> ${inputCorreo.value.trim()}</p>
                `;
            }
        }

        function validarDatosPersonales() {
            if (!inputCorreo.value.trim() || !inputCorreo.checkValidity()) {
                alert('Por favor ingresa un correo electrónico válido.');
                inputCorreo.focus();
                return false;
            }
            if (!inputNombres.value.trim() || !inputApellidos.value.trim()) {
                alert('Por favor ingresa tus nombres y apellidos.');
                inputNombres.focus();
                return false;
            }
            if (inputDocumento.value.length < 6) {
                alert('Por favor ingresa un número de documento válido.');
                inputDocumento.focus();
                return false;
            }
            if (inputCelular.value.length < 10) {
                alert('Por favor ingresa un número de celular válido de 10 dígitos.');
                inputCelular.focus();
                return false;
            }
            if (!checkTerminos.checked) {
                alert('Debes aceptar los términos y condiciones para continuar.');
                checkTerminos.focus();
                return false;
            }
            return true;
        }

        function construirMensajeWhatsApp() {
            const lineas = [
                '¡Hola! Quiero finalizar mi pago por WhatsApp en TecnoSpeed:',
                '',
                '*Datos del comprador:*',
                `• Nombre: ${inputNombres.value.trim()} ${inputApellidos.value.trim()}`,
                `• Documento: ${inputTipoDoc.value} ${inputDocumento.value.trim()}`,
                `• Celular: +57 ${inputCelular.value.trim()}`,
                `• Correo: ${inputCorreo.value.trim()}`,
            ];

            if (PRODUCTOS_TEXTO) {
                lineas.push('', '*Productos:*', PRODUCTOS_TEXTO);
            }

            lineas.push('', `*Total:* ${TOTAL_FORMATEADO}`);

            return encodeURIComponent(lineas.join('\n'));
        }

        inputDocumento.addEventListener('input', function () {
            this.value = this.value.replace(/\D/g, '').slice(0, 12);
        });

        inputCelular.addEventListener('input', function () {
            this.value = this.value.replace(/\D/g, '').slice(0, 10);
        });

        btnEditarDatos.addEventListener('click', () => setPaso('datos'));
        btnStepDatos.addEventListener('click', () => setPaso('datos'));
        btnStepPago.addEventListener('click', () => {
            if (validarDatosPersonales()) {
                setPaso('pago');
            }
        });

        formCompra.addEventListener('submit', function (e) {
            if (pasoActual === 'datos') {
                e.preventDefault();
                if (validarDatosPersonales()) {
                    setPaso('pago');
                }
                return;
            }

            const urlWhatsApp = `https://wa.me/${WHATSAPP_ASESOR}?text=${construirMensajeWhatsApp()}`;
            window.open(urlWhatsApp, '_blank', 'noopener,noreferrer');
        });
    </script>

</body>

</html>
