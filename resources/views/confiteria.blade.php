
{{--
    CINETEC - CONFITERÍA INFORMATIVA

    GLAB 10: Componentes Blade y Tailwind CSS.

    Página visual sin carrito ni pagos funcionales.
    Utiliza el encabezado y footer del layout público.
--}}

<x-layout-cinetec>

    {{-- ESTILOS EXCLUSIVOS DE CONFITERÍA --}}
    <style>
        .confiteria {
            background-color: #f6f4f0;
            color: #102a36;
            font-family: Arial, Helvetica, sans-serif;
        }

        .confiteria * {
            box-sizing: border-box;
        }

        .confiteria-banner {
            background-color: #119aa6;
            color: white;
            padding: 30px 8%;
        }

        .confiteria-banner-contenido {
            max-width: 1180px;
            margin: auto;
        }

        .confiteria-banner h1 {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .confiteria-banner p {
            font-size: 14px;
            opacity: 0.9;
        }

        .confiteria-contenedor {
            max-width: 1180px;
            margin: 35px auto 50px;
            padding: 0 20px;
        }

        /* PASOS DE COMPRA */

        .confiteria-pasos {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 25px;
        }

        .confiteria-paso {
            background-color: #e2ebeb;
            color: #53666b;
            padding: 10px 18px;
            border-radius: 25px;
            font-size: 12px;
            font-weight: 700;
        }

        .confiteria-paso.activo {
            background-color: #119aa6;
            color: white;
        }

        /* PANEL PRINCIPAL */

        .confiteria-panel {
            background-color: #f3f1ed;
            padding: 25px;
            border-radius: 14px;
        }

        .confiteria-panel-encabezado {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 25px;
        }

        .confiteria-panel-encabezado h2 {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .confiteria-panel-encabezado p {
            font-size: 13px;
            color: #78858a;
            line-height: 1.6;
        }

        .confiteria-boton-carrito {
            border: 2px solid #80cdd3;
            background: transparent;
            color: #214653;
            padding: 12px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
        }

        /* TARJETAS DE PRODUCTOS */

        .confiteria-productos {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .confiteria-producto {
            background: #ffffff;
            border: 1px solid #dce4e4;
            border-radius: 12px;
            padding: 28px 18px;
            min-height: 260px;
            text-align: center;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            transition: transform 0.25s, box-shadow 0.25s;
        }

        .confiteria-producto:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 22px rgba(0, 0, 0, 0.09);
        }

        .confiteria-icono {
            font-size: 50px;
            margin-bottom: 15px;
        }

        .confiteria-producto h3 {
            font-size: 18px;
            font-weight: 800;
            color: #173c4a;
            margin-bottom: 10px;
        }

        .confiteria-descripcion {
            font-size: 13px;
            color: #7c898b;
            line-height: 1.5;
            min-height: 35px;
        }

        .confiteria-precio {
            color: #119aa6;
            font-size: 20px;
            font-weight: 800;
            margin: 15px 0;
        }

        /* CONTADORES DECORATIVOS */

        .confiteria-contador {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .confiteria-contador button {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 50%;
            background-color: #dff1f1;
            color: #168e9b;
            font-size: 20px;
            font-weight: 700;
            cursor: not-allowed;
        }

        .confiteria-contador span {
            font-size: 16px;
            font-weight: 700;
        }

        /* BOTONES INFERIORES */

        .confiteria-acciones {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 25px;
        }

        .confiteria-boton {
            display: inline-block;
            padding: 14px 20px;
            border-radius: 7px;
            border: none;
            font-size: 13px;
            font-weight: 700;
            text-align: center;
        }

        .confiteria-boton-volver {
            background: transparent;
            color: #214653;
            border: 2px solid #80cdd3;
            text-decoration: none;
        }

        .confiteria-boton-pagar {
            background-color: #119aa6;
            color: white;
        }

        .confiteria-boton-omitir {
            background-color: #214653;
            color: white;
        }

        .confiteria button:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .confiteria-productos {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .confiteria-banner {
                padding: 25px 20px;
            }

            .confiteria-banner h1 {
                font-size: 27px;
            }

            .confiteria-panel {
                padding: 16px;
            }

            .confiteria-panel-encabezado {
                flex-direction: column;
                align-items: flex-start;
            }

            .confiteria-productos {
                grid-template-columns: 1fr;
            }

            .confiteria-acciones {
                flex-direction: column;
            }

            .confiteria-boton {
                width: 100%;
            }
        }
    </style>

    {{-- CONTENIDO DE CONFITERÍA --}}
    <div class="confiteria">

        {{-- BANNER --}}
        <header class="confiteria-banner">

            <div class="confiteria-banner-contenido">

                <h1>
                    Confitería
                </h1>

                <p>
                    Descubre nuestros snacks, canchita y bebidas
                    para disfrutar de una experiencia de cine completa.
                </p>

            </div>

        </header>

        {{-- CONTENIDO PRINCIPAL --}}
        <main class="confiteria-contenedor">

            {{-- PASOS DEL PROCESO --}}
            <div class="confiteria-pasos">

                <span class="confiteria-paso">
                    1. Película y función
                </span>

                <span class="confiteria-paso">
                    2. Asientos
                </span>

                <span class="confiteria-paso activo">
                    3. Confitería
                </span>

                <span class="confiteria-paso">
                    4. Pago
                </span>

            </div>

            {{-- PANEL DE PRODUCTOS --}}
            <section class="confiteria-panel">

                {{-- TÍTULO DEL PANEL --}}
                <div class="confiteria-panel-encabezado">

                    <div>

                        <h2>
                            Elige tus productos
                        </h2>

                        <p>
                            Explora nuestra selección de productos.
                            El servicio de compra de confitería
                            estará disponible próximamente.
                        </p>

                    </div>

                    {{-- BOTÓN VISUAL SIN FUNCIONALIDAD --}}
                    <button type="button"
                            class="confiteria-boton-carrito"
                            disabled>
                        Ver carrito 🛒
                    </button>

                </div>

                {{-- LISTADO DE PRODUCTOS --}}
                <div class="confiteria-productos">

                    {{-- PRODUCTO 1 --}}
                    <article class="confiteria-producto">

                        <div class="confiteria-icono">
                            🍿
                        </div>

                        <h3>
                            Canchita clásica
                        </h3>

                        <p class="confiteria-descripcion">
                            Canchita salada mediana
                        </p>

                        <p class="confiteria-precio">
                            S/ 12.00
                        </p>

                        <div class="confiteria-contador">

                            <button type="button" disabled>
                                −
                            </button>

                            <span>0</span>

                            <button type="button" disabled>
                                +
                            </button>

                        </div>

                    </article>

                    {{-- PRODUCTO 2 --}}
                    <article class="confiteria-producto">

                        <div class="confiteria-icono">
                            🍿
                        </div>

                        <h3>
                            Canchita grande
                        </h3>

                        <p class="confiteria-descripcion">
                            Ideal para compartir
                        </p>

                        <p class="confiteria-precio">
                            S/ 17.00
                        </p>

                        <div class="confiteria-contador">

                            <button type="button" disabled>
                                −
                            </button>

                            <span>0</span>

                            <button type="button" disabled>
                                +
                            </button>

                        </div>

                    </article>

                    {{-- PRODUCTO 3 --}}
                    <article class="confiteria-producto">

                        <div class="confiteria-icono">
                            🥤
                        </div>

                        <h3>
                            Gaseosa
                        </h3>

                        <p class="confiteria-descripcion">
                            Bebida personal
                        </p>

                        <p class="confiteria-precio">
                            S/ 8.00
                        </p>

                        <div class="confiteria-contador">

                            <button type="button" disabled>
                                −
                            </button>

                            <span>0</span>

                            <button type="button" disabled>
                                +
                            </button>

                        </div>

                    </article>

                    {{-- PRODUCTO 4 --}}
                    <article class="confiteria-producto">

                        <div class="confiteria-icono">
                            💧
                        </div>

                        <h3>
                            Agua
                        </h3>

                        <p class="confiteria-descripcion">
                            Agua sin gas
                        </p>

                        <p class="confiteria-precio">
                            S/ 5.00
                        </p>

                        <div class="confiteria-contador">

                            <button type="button" disabled>
                                −
                            </button>

                            <span>0</span>

                            <button type="button" disabled>
                                +
                            </button>

                        </div>

                    </article>

                    {{-- PRODUCTO 5 --}}
                    <article class="confiteria-producto">

                        <div class="confiteria-icono">
                            🧀
                        </div>

                        <h3>
                            Nachos
                        </h3>

                        <p class="confiteria-descripcion">
                            Nachos con salsa
                        </p>

                        <p class="confiteria-precio">
                            S/ 13.00
                        </p>

                        <div class="confiteria-contador">

                            <button type="button" disabled>
                                −
                            </button>

                            <span>0</span>

                            <button type="button" disabled>
                                +
                            </button>

                        </div>

                    </article>

                    {{-- PRODUCTO 6 --}}
                    <article class="confiteria-producto">

                        <div class="confiteria-icono">
                            🍫
                        </div>

                        <h3>
                            Chocolate
                        </h3>

                        <p class="confiteria-descripcion">
                            Snack dulce
                        </p>

                        <p class="confiteria-precio">
                            S/ 7.00
                        </p>

                        <div class="confiteria-contador">

                            <button type="button" disabled>
                                −
                            </button>

                            <span>0</span>

                            <button type="button" disabled>
                                +
                            </button>

                        </div>

                    </article>

                </div>

                {{-- BOTONES INFERIORES --}}
                <div class="confiteria-acciones">

                    {{-- ENLACE A CARTELERA --}}
                    <a href="{{ route('cartelera') }}"
                       class="confiteria-boton confiteria-boton-volver">

                        ← Volver a cartelera

                    </a>

                    {{-- COMPRA NO DISPONIBLE --}}
                    <button type="button"
                            class="confiteria-boton confiteria-boton-pagar"
                            disabled>

                        Continuar al pago →

                    </button>

                    {{-- CONFITERÍA OPCIONAL --}}
                    <button type="button"
                            class="confiteria-boton confiteria-boton-omitir"
                            disabled>

                        Omitir confitería

                    </button>

                </div>

            </section>

        </main>

    </div>

</x-layout-cinetec>
