<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nosotros | CineTec</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F6F4EF] text-[#102A36]">

    <main>

        <!-- PRESENTACIÓN -->
        <section class="overflow-hidden bg-[#102A36] px-6 py-16 text-white md:px-12 lg:py-24">

            <div class="mx-auto grid max-w-6xl grid-cols-1 items-center gap-12 md:grid-cols-2">

                <!-- TEXTO -->
                <div>
                    <span class="mb-5 inline-block rounded-full border border-[#0F9BA8] px-4 py-2 text-sm font-semibold text-[#0F9BA8]">
                        BIENVENIDOS A CINETEC
                    </span>

                    <h1 class="text-4xl font-extrabold leading-tight md:text-5xl lg:text-6xl">
                        Más que películas,
                        <span class="text-[#F28C45]">creamos experiencias.</span>
                    </h1>

                    <p class="mt-6 max-w-xl text-base leading-8 text-gray-300 md:text-lg">
                        Somos CineTec, una plataforma que busca hacer
                        más sencilla y cómoda tu experiencia en el cine.
                        Descubre películas, elige tus asientos y disfruta
                        de momentos inolvidables.
                    </p>

                    <a href="#salas"
                        class="mt-8 inline-block rounded-lg bg-[#F28C45] px-7 py-3 font-bold text-[#102A36] transition duration-300 hover:bg-white">
                        Descubre nuestras salas
                    </a>
                </div>

                <!-- IMAGEN DE ENTRADA CINETEC -->
                <div class="group w-full">
                    <div class="overflow-hidden rounded-3xl border border-white/10 shadow-2xl">
                        <img
                            src="{{ asset('img/entrada_cinetec.jpg') }}"
                            alt="Entrada de CineTec con trabajadores dando la bienvenida"
                            class="h-72 w-full object-cover transition duration-700 group-hover:scale-105 sm:h-96">
                    </div>
                </div>

            </div>
        </section>


        <!-- QUIÉNES SOMOS -->
        <section class="mx-auto max-w-6xl px-6 py-20">

            <div class="mx-auto max-w-3xl text-center">

                <span class="font-bold uppercase tracking-widest text-[#F28C45]">
                    Nuestra identidad
                </span>

                <h2 class="mt-3 text-3xl font-extrabold md:text-4xl">
                    ¿Quiénes somos?
                </h2>

                <p class="mt-6 text-lg leading-8 text-[#214653]">
                    CineTec es un proyecto orientado a brindar una
                    experiencia cinematográfica sencilla y organizada.
                    Nuestra plataforma permite consultar películas,
                    explorar funciones, seleccionar asientos y adquirir
                    productos de confitería desde un solo lugar.
                </p>

            </div>
        </section>


        <!-- MISIÓN Y VISIÓN -->
        <section class="bg-white px-6 py-20">

            <div class="mx-auto max-w-6xl">

                <div class="mb-12 text-center">

                    <span class="font-bold uppercase tracking-widest text-[#0F9BA8]">
                        Nuestro propósito
                    </span>

                    <h2 class="mt-3 text-3xl font-extrabold md:text-4xl">
                        Misión y visión
                    </h2>

                </div>

                <div class="grid grid-cols-1 gap-8 md:grid-cols-2">

                    <!-- MISIÓN -->
                    <article class="rounded-2xl border-t-4 border-[#0F9BA8] bg-[#F6F4EF] p-8 shadow-md transition duration-300 hover:-translate-y-2 hover:shadow-xl">

                        <h3 class="text-2xl font-bold text-[#0F9BA8]">
                            Nuestra misión
                        </h3>

                        <p class="mt-4 leading-7 text-[#214653]">
                            Ofrecer una plataforma intuitiva donde los
                            clientes puedan consultar películas, horarios
                            y productos de confitería, facilitando la
                            organización de su visita al cine.
                        </p>

                    </article>


                    <!-- VISIÓN -->
                    <article class="rounded-2xl border-t-4 border-[#F28C45] bg-[#F6F4EF] p-8 shadow-md transition duration-300 hover:-translate-y-2 hover:shadow-xl">

                        <h3 class="text-2xl font-bold text-[#F28C45]">
                            Nuestra visión
                        </h3>

                        <p class="mt-4 leading-7 text-[#214653]">
                            Ser una plataforma de cine reconocida por
                            su facilidad de uso, información clara y
                            proceso de compra organizado, brindando
                            una experiencia cómoda a nuestros clientes.
                        </p>

                    </article>

                </div>
            </div>

        </section>


        <!-- NUESTROS VALORES -->
        <section class="mx-auto max-w-6xl px-6 py-20">

            <div class="mb-12 text-center">

                <span class="font-bold uppercase tracking-widest text-[#F28C45]">
                    Lo que nos representa
                </span>

                <h2 class="mt-3 text-3xl font-extrabold md:text-4xl">
                    Nuestros valores
                </h2>

            </div>


            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

                <!-- CALIDAD -->
                <article class="group flex flex-col items-center rounded-2xl bg-white p-8 text-center shadow-md transition duration-300 hover:-translate-y-2 hover:shadow-xl">

                    <div class="flex h-32 w-full items-center justify-center">
                        <img
                            src="{{ asset('img/valores/calidad.jpg') }}"
                            alt="Ilustración que representa la calidad"
                            class="h-28 w-28 object-contain transition duration-300 group-hover:scale-110">
                    </div>

                    <h3 class="mt-5 text-xl font-bold text-[#102A36]">
                        Calidad
                    </h3>

                    <p class="mt-3 leading-7 text-gray-600">
                        Buscamos ofrecer un servicio organizado,
                        cómodo y confiable para nuestros clientes.
                    </p>

                </article>


                <!-- INNOVACIÓN -->
                <article class="group flex flex-col items-center rounded-2xl bg-white p-8 text-center shadow-md transition duration-300 hover:-translate-y-2 hover:shadow-xl">

                    <div class="flex h-32 w-full items-center justify-center">
                        <img
                            src="{{ asset('img/valores/innovacion.jpg') }}"
                            alt="Ilustración que representa la innovación"
                            class="h-28 w-28 object-contain transition duration-300 group-hover:scale-110">
                    </div>

                    <h3 class="mt-5 text-xl font-bold text-[#102A36]">
                        Innovación
                    </h3>

                    <p class="mt-3 leading-7 text-gray-600">
                        Aprovechamos la tecnología para facilitar
                        la experiencia cinematográfica.
                    </p>

                </article>


                <!-- COMPROMISO -->
                <article class="group flex flex-col items-center rounded-2xl bg-white p-8 text-center shadow-md transition duration-300 hover:-translate-y-2 hover:shadow-xl">

                    <div class="flex h-32 w-full items-center justify-center">
                        <img
                            src="{{ asset('img/valores/compromiso.jpg') }}"
                            alt="Ilustración que representa el compromiso"
                            class="h-28 w-28 object-contain transition duration-300 group-hover:scale-110">
                    </div>

                    <h3 class="mt-5 text-xl font-bold text-[#102A36]">
                        Compromiso
                    </h3>

                    <p class="mt-3 leading-7 text-gray-600">
                        Nos esforzamos por brindar una experiencia
                        satisfactoria y una buena atención.
                    </p>

                </article>

            </div>
        </section>


        <!-- NUESTRAS SALAS -->
        <section id="salas" class="bg-[#102A36] px-6 py-20 text-white">

            <div class="mx-auto max-w-6xl">

                <div class="mb-12 text-center">

                    <span class="font-bold uppercase tracking-widest text-[#0F9BA8]">
                        Vive la experiencia
                    </span>

                    <h2 class="mt-3 text-3xl font-extrabold md:text-4xl">
                        Nuestras salas
                    </h2>

                    <p class="mx-auto mt-4 max-w-2xl text-gray-300">
                        Contamos con diferentes tipos de salas
                        para que disfrutes del cine a tu manera.
                    </p>

                </div>


                <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                    <!-- SALA 2D -->
                    <article class="group overflow-hidden rounded-2xl bg-[#214653] shadow-lg transition duration-300 hover:-translate-y-2 hover:shadow-2xl">

                        <div class="overflow-hidden">
                            <img
                                src="{{ asset('img/salas/sala_2d.jpg') }}"
                                alt="Sala de cine 2D"
                                class="h-56 w-full object-cover transition duration-500 group-hover:scale-105">
                        </div>

                        <div class="p-7">

                            <h3 class="text-2xl font-bold">
                                Sala 2D
                            </h3>

                            <p class="mt-3 leading-7 text-gray-300">
                                Disfruta de tus películas favoritas con una experiencia
                                cinematográfica tradicional y cómoda.
                            </p>

                        </div>
                    </article>


                    <!-- SALA 3D -->
                    <article class="group overflow-hidden rounded-2xl bg-[#214653] shadow-lg transition duration-300 hover:-translate-y-2 hover:shadow-2xl">

                        <div class="overflow-hidden">
                            <img
                                src="{{ asset('img/salas/sala_3d.jpg') }}"
                                alt="Sala de cine 3D"
                                class="h-56 w-full object-cover transition duration-500 group-hover:scale-105">
                        </div>

                        <div class="p-7">

                            <h3 class="text-2xl font-bold">
                                Sala 3D
                            </h3>

                            <p class="mt-3 leading-7 text-gray-300">
                                Vive una experiencia visual inmersiva con mayor
                                sensación de profundidad.
                            </p>

                        </div>
                    </article>


                    <!-- SALA VIP -->
                    <article class="group overflow-hidden rounded-2xl bg-[#214653] shadow-lg transition duration-300 hover:-translate-y-2 hover:shadow-2xl">

                        <div class="overflow-hidden">
                            <img
                                src="{{ asset('img/salas/sala_vip.jpg') }}"
                                alt="Sala de cine VIP con asientos reclinables"
                                class="h-56 w-full object-cover transition duration-500 group-hover:scale-105">
                        </div>

                        <div class="p-7">

                            <h3 class="text-2xl font-bold">
                                Sala VIP
                            </h3>

                            <p class="mt-3 leading-7 text-gray-300">
                                Disfruta de mayor comodidad gracias a sus
                                amplios asientos reclinables.
                            </p>

                        </div>
                    </article>

                </div>
            </div>

        </section>

        <!-- BENEFICIOS -->
        <section class="px-6 py-20">

            <div class="mx-auto max-w-5xl rounded-3xl bg-white p-8 shadow-lg md:p-12">

                <!-- ENCABEZADO -->
                <div class="text-center">

                    <span class="font-bold uppercase tracking-widest text-[#F28C45]">
                        Tu experiencia importa
                    </span>

                    <h2 class="mt-3 text-3xl font-extrabold md:text-4xl">
                        ¿Por qué elegir CineTec?
                    </h2>

                    <p class="mt-4 text-[#214653]">
                        Queremos que organizar tu visita al cine
                        sea una experiencia sencilla y cómoda.
                    </p>

                </div>


                <!-- BENEFICIOS -->
                <div class="mt-12 grid grid-cols-1 gap-8 sm:grid-cols-2">

                    <!-- COMPRA DE ENTRADAS -->
                    <div class="group flex items-center gap-5 rounded-xl p-4 transition duration-300 hover:bg-[#F6F4EF]">

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-[#0F9BA8]/10 transition group-hover:bg-[#0F9BA8]/20">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="28" height="28" viewBox="0 0 24 24"
                                fill="none" stroke="#0F9BA8"
                                stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M2 9a3 3 0 0 0 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 0 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2z" />
                                <path d="M13 5v2" />
                                <path d="M13 17v2" />
                                <path d="M13 11v2" />
                            </svg>

                        </div>

                        <span class="font-semibold text-[#102A36]">
                            Compra de entradas en línea
                        </span>

                    </div>


                    <!-- SELECCIÓN DE ASIENTOS -->
                    <div class="group flex items-center gap-5 rounded-xl p-4 transition duration-300 hover:bg-[#F6F4EF]">

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-[#F28C45]/10 transition group-hover:bg-[#F28C45]/20">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="28" height="28" viewBox="0 0 24 24"
                                fill="none" stroke="#F28C45"
                                stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M4 18v-3a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3" />
                                <path d="M6 13V7a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v6" />
                                <path d="M3 18h18" />
                                <path d="M5 18v2" />
                                <path d="M19 18v2" />
                            </svg>

                        </div>

                        <span class="font-semibold text-[#102A36]">
                            Selección de asientos
                        </span>

                    </div>


                    <!-- TIPOS DE SALAS -->
                    <div class="group flex items-center gap-5 rounded-xl p-4 transition duration-300 hover:bg-[#F6F4EF]">

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-[#F28C45]/10 transition group-hover:bg-[#F28C45]/20">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="28" height="28" viewBox="0 0 24 24"
                                fill="none" stroke="#F28C45"
                                stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M3 4h18v16H3z" />
                                <path d="M3 8h18" />
                                <path d="m7 4 2 4" />
                                <path d="m14 4 2 4" />
                                <path d="m6 14 3 3" />
                                <path d="m9 14-3 3" />
                            </svg>

                        </div>

                        <span class="font-semibold text-[#102A36]">
                            Diferentes tipos de salas
                        </span>

                    </div>


                    <!-- CONFITERÍA -->
                    <div class="group flex items-center gap-5 rounded-xl p-4 transition duration-300 hover:bg-[#F6F4EF]">

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-[#0F9BA8]/10 transition group-hover:bg-[#0F9BA8]/20">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="28" height="28" viewBox="0 0 24 24"
                                fill="none" stroke="#0F9BA8"
                                stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M5 9h14l-2 12H7z" />
                                <path d="M8 9c-2-3 2-4 0-7" />
                                <path d="M12 9c-2-3 2-4 0-7" />
                                <path d="M16 9c-2-3 2-4 0-7" />
                            </svg>

                        </div>

                        <span class="font-semibold text-[#102A36]">
                            Productos de confitería
                        </span>

                    </div>

                </div>

            </div>

        </section>
    </main>
</body>
</html>