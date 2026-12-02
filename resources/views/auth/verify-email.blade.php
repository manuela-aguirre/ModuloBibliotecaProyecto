<x-guest-layout>

    <style>
        .cotec-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            background: linear-gradient(135deg, #15803d 0%, #16a34a 50%, #34d399 100%);
            font-family: 'Figtree', Arial, sans-serif;
        }

        .cotec-card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border-radius: 1rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.25);
            overflow: hidden;
            border: 1px solid #dcfce7;
        }

        .cotec-header {
            background: linear-gradient(90deg, #14532d 0%, #16a34a 100%);
            padding: 2.5rem 2rem;
            text-align: center;
            color: #ffffff;
        }

        .cotec-logo-circle {
            width: 124px;
            height: 124px;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem auto;
            box-sizing: border-box;
            overflow: hidden;
        }

        .cotec-header h1 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 0.03em;
        }

        .cotec-header .subtitle {
            margin-top: 0.25rem;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            color: #dcfce7;
            font-weight: 600;
        }

        .cotec-header .slogan {
            margin-top: 0.75rem;
            font-size: 0.85rem;
            font-style: italic;
            color: #ecfdf5;
        }

        .cotec-body {
            padding: 2rem;
        }

        .cotec-body h2 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 600;
            color: #1f2937;
            text-align: center;
        }

        .cotec-body .welcome {
            margin-top: 0.6rem;
            font-size: 0.875rem;
            color: #6b7280;
            text-align: center;
            margin-bottom: 1.5rem;
            line-height: 1.5;
        }

        .cotec-status {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #15803d;
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 1.25rem;
            text-align: center;
            line-height: 1.4;
        }

        .cotec-submit {
            width: 100%;
            background: #15803d;
            color: #ffffff;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 0.85rem 1rem;
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: background 0.2s, box-shadow 0.2s;
        }

        .cotec-submit:hover {
            background: #14532d;
            box-shadow: 0 6px 10px rgba(0,0,0,0.15);
        }

        .cotec-logout-wrap {
            text-align: center;
            margin-top: 1.25rem;
        }

        .cotec-logout-btn {
            background: none;
            border: none;
            padding: 0;
            font-family: inherit;
            font-size: 0.875rem;
            font-weight: 600;
            color: #15803d;
            cursor: pointer;
            text-decoration: none;
        }

        .cotec-logout-btn:hover {
            text-decoration: underline;
            color: #14532d;
        }

        .cotec-footer {
            margin-top: 2rem;
            padding-top: 1.25rem;
            border-top: 1px solid #f3f4f6;
            text-align: center;
        }

        .cotec-footer p {
            margin: 0.2rem 0;
            font-size: 0.75rem;
            color: #9ca3af;
        }

        .cotec-footer .highlight {
            color: #16a34a;
            font-weight: 500;
        }

        .cotec-copyright {
            text-align: center;
            color: rgba(255,255,255,0.85);
            font-size: 0.75rem;
            margin-top: 1.5rem;
        }

        @media (max-width: 480px) {
            .cotec-header { padding: 2rem 1.25rem; }
            .cotec-body { padding: 1.5rem; }
        }
    </style>

    <div class="cotec-wrapper">
        <div style="width:100%; max-width:440px;">

            <div class="cotec-card">

                <!-- Encabezado -->
                <div class="cotec-header">
                    <div class="cotec-logo-circle">
                        <img
                            src="{{ file_exists(public_path('build/images/logo-cotecnova.png')) ? asset('build/images/logo-cotecnova.png') : asset('build/images/logo-cotecnova.svg') }}"
                            alt="Logo COTECNOVA"
                            style="width:100%; height:100%; object-fit:contain; display:block;"
                        >
                    </div>

                    <h1>Biblioteca COTECNOVA</h1>
                    <p class="subtitle">ERP Universitario</p>
                    <p class="slogan">"Conocimiento al alcance de un clic"</p>
                </div>

                <!-- Contenido -->
                <div class="cotec-body">

                    <h2>Verifica tu correo electrónico</h2>
                    <p class="welcome">
                        ¡Gracias por registrarte! Antes de comenzar, por favor verifica tu dirección de correo haciendo clic en el enlace que te acabamos de enviar. Si no recibiste el correo, con gusto te enviaremos otro.
                    </p>

                    @if (session('status') == 'verification-link-sent')
                        <div class="cotec-status">
                            Se ha enviado un nuevo enlace de verificación al correo electrónico que proporcionaste durante el registro.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="cotec-submit">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" style="width:1.1rem;height:1.1rem;">
                                <rect x="2" y="4" width="20" height="16" rx="2"/>
                                <path d="m22 7-10 5L2 7"/>
                            </svg>
                            Reenviar correo de verificación
                        </button>
                    </form>

                    <div class="cotec-logout-wrap">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="cotec-logout-btn">
                                Cerrar sesión
                            </button>
                        </form>
                    </div>

                    <!-- Pie -->
                    <div class="cotec-footer">
                        <p>Biblioteca Universidad COTECNOVA</p>
                        <p class="highlight">Acceso exclusivo para usuarios autorizados</p>
                    </div>

                </div>
            </div>

            <p class="cotec-copyright">&copy; {{ date('Y') }} COTECNOVA. Todos los derechos reservados.</p>

        </div>
    </div>
</x-guest-layout>
