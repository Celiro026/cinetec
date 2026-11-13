
<footer class="bg-[#102A36] text-white">

    <div class="mx-auto max-w-7xl px-6 py-12 lg:px-8">

        <!-- Columnas principales -->
        <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:grid-cols-4">

            <!-- 1. Información de CineTec -->
            <div>
                <img
                    src="{{ asset('img/logo_cinetec.png') }}"
                    alt="CineTec - Más que cine"
                    class="mb-5 h-16 w-auto object-contain"
                >

                <p class="max-w-xs text-sm leading-7 text-gray-300">
                    En CineTec vivimos la magia del cine.
                    Te ofrecemos entretenimiento, comodidad
                    y experiencias inolvidables.
                </p>
            </div>

            <!-- 2. Enlaces de navegación -->
            <div>
                <h3 class="mb-5 text-lg font-bold text-[#F28C45]">
                    Explora CineTec
                </h3>

                <ul class="space-y-3 text-sm text-gray-300">

                    <li>
                        <a href="{{ url('/') }}"
                           class="transition hover:text-[#0F9BA8]">
                            Inicio
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/cartelera') }}"
                           class="transition hover:text-[#0F9BA8]">
                            Cartelera
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/confiteria') }}"
                           class="transition hover:text-[#0F9BA8]">
                            Confitería
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/nosotros') }}"
                           class="transition hover:text-[#0F9BA8]">
                            Nosotros
                        </a>
                    </li>

                </ul>
            </div>

            <!-- 3. Información de contacto -->
            <div>
                <h3 class="mb-5 text-lg font-bold text-[#F28C45]">
                    Contáctanos
                </h3>

                <ul class="space-y-4 text-sm text-gray-300">

                    <li class="flex items-start gap-3">
                        <span class="text-[#0F9BA8]">✉</span>
                        <span>contactanos@cinetec.com</span>
                    </li>

                    <li class="flex items-start gap-3">
                        <span class="text-[#0F9BA8]">☎</span>
                        <span>910 435 684</span>
                    </li>

                    <li class="flex items-start gap-3">
                        <span class="text-[#0F9BA8]">⌖</span>
                        <span>Encuentra tu cine más cercano</span>
                    </li>

                </ul>
            </div>

            <!-- 4. Libro de Reclamaciones -->
            <div>
                <h3 class="mb-5 text-lg font-bold text-[#F28C45]">
                    Libro de Reclamaciones
                </h3>

                <a href="#"
                   class="group flex flex-col items-start gap-3"
                   aria-label="Libro de Reclamaciones">

                    <div class="flex h-16 w-16 items-center justify-center
                                rounded-xl bg-white text-[#102A36]
                                shadow-md transition duration-300
                                group-hover:-translate-y-1
                                group-hover:bg-[#F6F4EF]">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24"
                             class="h-9 w-9"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
                            <path d="M12 7v10"/>
                            <path d="M8.5 9.5c1-1 2-1.5 3.5-1.5s2.5.5 3.5 1.5"/>

                        </svg>

                    </div>

                    <span class="text-sm text-gray-300 transition
                                 group-hover:text-[#0F9BA8]">
                        Registra tu reclamo aquí
                    </span>

                </a>
            </div>

        </div>

        <!-- Redes sociales centradas -->
        <div class="mt-10 border-t border-white/15 pt-7">

            <div class="flex flex-wrap items-center justify-center gap-3">

                <span class="mr-2 font-semibold text-white">
                    Síguenos en
                </span>

                <!-- Facebook -->
                <a href="https://www.facebook.com/profile.php?id=61596761900314" aria-label="Facebook"
                   class="flex h-10 w-10 items-center justify-center rounded-full
                          border border-white/70 text-white transition
                          hover:scale-110 hover:bg-[#0F9BA8]">

                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="currentColor">
                        <path d="M13.5 21v-8h2.7l.4-3.1h-3.1V8c0-.9.3-1.5 1.6-1.5h1.7V3.7c-.3 0-1.4-.1-2.6-.1-2.6 0-4.4 1.6-4.4 4.5v1.8H7V13h2.8v8h3.7z"/>
                    </svg>
                </a>

                <!-- X -->
                <a href="https://x.com/cinetecmax" aria-label="X"
                   class="flex h-10 w-10 items-center justify-center rounded-full
                          border border-white/70 text-white transition
                          hover:scale-110 hover:bg-[#0F9BA8]">

                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="currentColor">
                        <path d="M18.9 2H22l-6.8 7.8L23.2 22h-6.3L12 14.6 5.5 22H2.4l7.3-8.4L1.8 2h6.4l4.4 6.9L18.9 2zm-1.1 18h1.7L7.3 3.9H5.5L17.8 20z"/>
                    </svg>
                </a>

                <!-- Instagram -->
                <a href="https://www.instagram.com/mas_cinetec/" aria-label="Instagram"
                   class="flex h-10 w-10 items-center justify-center rounded-full
                          border border-white/70 text-white transition
                          hover:scale-110 hover:bg-[#0F9BA8]">

                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none"
                         stroke="currentColor" stroke-width="1.8">

                        <rect x="3" y="3" width="18" height="18" rx="5"/>
                        <circle cx="12" cy="12" r="4"/>
                        <circle cx="17.5" cy="6.5" r="1"
                                fill="currentColor" stroke="none"/>
                    </svg>
                </a>

                <!-- TikTok -->
                <a href="https://www.tiktok.com/@c24_cinetec?is_from_webapp=1&sender_device=pc" aria-label="TikTok"
                   class="flex h-10 w-10 items-center justify-center rounded-full
                          border border-white/70 text-white transition
                          hover:scale-110 hover:bg-[#0F9BA8]">

                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="currentColor">
                        <path d="M19.6 6.2a5.2 5.2 0 0 1-3.2-1.1V15a6 6 0 1 1-6-6c.4 0 .8 0 1.2.1v3.2a3 3 0 1 0 1.8 2.7V2h3.1c.2 2 1.4 3.7 3.1 4.3v-.1z"/>
                    </svg>
                </a>

            </div>
        </div>

        <!-- Derechos reservados -->
        <div class="mt-7 border-t border-white/15 pt-6 text-center">

            <p class="text-sm text-gray-400">
                © {{ date('Y') }} CineTec. Todos los derechos reservados.
            </p>

            <p class="mt-2 text-xs text-gray-500">
                Más que cine, creamos experiencias.
            </p>

        </div>

    </div>

</footer>
