<!-- 5. FOOTER DE TECNOSPEED (SIN route() PARA EVITAR ERRORES DE RUTAS) -->
<footer class="bg-slate-950 text-slate-300 border-t border-slate-800/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            
            <!-- Marca y propuesta -->
            <div class="lg:col-span-1">
                <a href="/" class="text-2xl font-extrabold tracking-tight text-white">
                    Tecno<span class="text-blue-400">Speed</span>
                </a>
                <p class="mt-3 text-sm text-slate-400 leading-relaxed">
                    Tecnología confiable, audio y accesorios probados, con envíos a toda Colombia, garantía directa y atención cercana.
                </p>
            </div>

            <!-- Navegación rápida -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-white mb-4">
                    Navegación
                </h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="/" class="hover:text-blue-400 transition-colors">Inicio</a></li>
                    <li><a href="#categorias" class="hover:text-blue-400 transition-colors">Estilos de sonido</a></li>
                    <li><a href="/productos" class="hover:text-blue-400 transition-colors">Catálogo completo</a></li>
                    <li><a href="#faq" class="hover:text-blue-400 transition-colors">Preguntas frecuentes</a></li>
                </ul>
            </div>

            <!-- Respaldo y envíos -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-white mb-4">
                    Respaldo y Envíos
                </h3>
                <ul class="space-y-2.5 text-sm text-slate-400">
                    <li class="flex items-center gap-2">
                        <i class="fa-solid fa-truck-fast text-blue-400 text-xs"></i>
                        <span>Envíos nacionales con guía</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fa-solid fa-shield-halved text-blue-400 text-xs"></i>
                        <span>4 meses de garantía directa</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fa-solid fa-credit-card text-blue-400 text-xs"></i>
                        <span>Pago contra entrega, Nequi y opciones digitales</span>
                    </li>
                </ul>
            </div>

            <!-- Atención directa -->
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-white mb-4">
                    Atención al Cliente
                </h3>
                <p class="text-sm text-slate-400 mb-4">
                    ¿Tienes dudas sobre compatibilidad, envíos o tu pedido? Escríbenos directamente.
                </p>
                <a 
                    href="https://wa.me/573000000000?text=Hola%20TecnoSpeed%2C%20quiero%20hacer%20una%20consulta" 
                    target="_blank" 
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-500 text-white text-sm font-semibold rounded-xl shadow-lg shadow-blue-600/20 transition-all"
                >
                    <i class="fa-brands fa-whatsapp text-base"></i>
                    <span>Chatear por WhatsApp</span>
                </a>
            </div>

        </div>

        <!-- Barra inferior de derechos -->
        <div class="mt-12 pt-6 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} TecnoSpeed. Todos los derechos reservados.</p>
            <p>Audio, accesorios y tecnología con respaldo en toda Colombia.</p>
        </div>
    </div>
</footer>