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
            max-width: 420px;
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
            margin-top: 0.5rem;
            font-size: 0.875rem;
            color: #6b7280;
            text-align: center;
            margin-bottom: 1.5rem;
            line-height: 1.45;
        }

        .cotec-field {
            margin-bottom: 1.25rem;
        }

        .cotec-field label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: #374151;
            margin-bottom: 0.5rem;
        }

        .cotec-input-wrap {
            position: relative;
        }

        .cotec-input-wrap svg {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
        }

        .cotec-input-wrap input {
            width: 100%;
            box-sizing: border-box;
            padding: 0.75rem 1rem 0.75rem 2.5rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            font-size: 0.95rem;
            font-family: inherit;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .cotec-input-wrap input:focus {
            outline: none;
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22,163,74,0.2);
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

        .cotec-error {
            color: #dc2626;
            font-size: 0.8rem;
            margin-top: 0.4rem;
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
        }

        @media (max-width: 480px) {
            .cotec-header { padding: 2rem 1.25rem; }
            .cotec-body { padding: 1.5rem; }
        }
    </style>

    <div class="cotec-wrapper">
        <div style="width:100%; max-width:420px;">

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

                <!-- Formulario -->
                <div class="cotec-body">

                    <h2>Restablecer contraseña</h2>
                    <p class="welcome">Ingresa tu nueva contraseña para acceder nuevamente a tu cuenta.</p>

                    @if (session('status'))
                        <div class="cotec-status">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.store') }}">
                        @csrf

                        <!-- Password Reset Token -->
                        <input type="hidden" name="token" value="{{ $request->route('token') }}">

                        <!-- Correo -->
                        <div class="cotec-field">
                            <label for="email">Correo electrónico</label>
                            <div class="cotec-input-wrap">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2" style="width:1.1rem;height:1.1rem;">
                                    <rect x="2" y="4" width="20" height="16" rx="2"/>
                                    <path d="m22 7-10 5L2 7"/>
                                </svg>
                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email', $request->email) }}"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    placeholder="correo@ejemplo.com"
                                />
                            </div>
                            @error('email')
                                <p class="cotec-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nueva contraseña -->
                        <div class="cotec-field">
                            <label for="password">Nueva contraseña</label>
                            <div class="cotec-input-wrap">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2" style="width:1.1rem;height:1.1rem;">
                                    <rect x="3" y="11" width="18" height="11" rx="2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="new-password"
                                    placeholder="••••••••"
                                />
                            </div>
                            @error('password')
                                <p class="cotec-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Confirmar contraseña -->
                        <div class="cotec-field">
                            <label for="password_confirmation">Confirmar contraseña</label>
                            <div class="cotec-input-wrap">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2" style="width:1.1rem;height:1.1rem;">
                                    <rect x="3" y="11" width="18" height="11" rx="2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                                <input
                                    id="password_confirmation"
                                    type="password"
                                    name="password_confirmation"
                                    required
                                    autocomplete="new-password"
                                    placeholder="••••••••"
                                />
                            </div>
                            @error('password_confirmation')
                                <p class="cotec-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Botón -->
                        <button type="submit" class="cotec-submit">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" style="width:1.1rem;height:1.1rem;">
                                <rect x="3" y="11" width="18" height="11" rx="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                            Restablecer contraseña
                        </button>

                    </form>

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
