<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Gestor de Documentos')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @stack('styles')

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            DEFAULT: '#05AD98',
                            dark: '#048A7A',
                            light: '#E6F8F5',
                        },
                        surface: {
                            DEFAULT: '#FFFFFF',
                            muted: '#BBFBFB',
                        },
                        muted: {
                            DEFAULT: '#878787',
                        },
                    },
                    boxShadow: {
                        'card': '0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03)',
                        'brand': '0 4px 14px rgba(5, 173, 152, 0.25)',
                    }
                }
            }
        }
    </script>

    <style>
        body {
            background: #BBFBFB;
            min-height: 100vh;
        }
        .glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(135, 135, 135, 0.15);
        }
        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(5, 173, 152, 0.12);
            border-color: rgba(5, 173, 152, 0.3);
        }
        .btn-primary {
            background: #05AD98;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: #048A7A;
            box-shadow: 0 4px 14px rgba(5, 173, 152, 0.35);
            transform: translateY(-1px);
        }
        .spinner {
            border: 3px solid rgba(5, 173, 152, 0.15);
            border-left-color: #05AD98;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body class="text-muted antialiased">
    <nav class="glass sticky top-0 z-50 border-b border-muted/15">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-brand flex items-center justify-center shadow-brand">
                        <i data-lucide="file-text" class="w-5 h-5 text-white"></i>
                    </div>
                    <span class="font-bold text-xl tracking-tight text-muted">GestorDocs</span>
                </div>

                @auth
                    <div class="flex items-center space-x-6">
                        <span class="text-sm text-muted hidden sm:inline">{{ auth()->user()->email }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-sm text-muted hover:text-brand transition-colors flex items-center space-x-2">
                                <i data-lucide="log-out" class="w-4 h-4"></i>
                                <span>Salir</span>
                            </button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @if (session('success'))
            <div class="mb-6 rounded-xl bg-brand-light border border-brand/30 p-4 flex items-center space-x-3">
                <i data-lucide="check-circle" class="w-5 h-5 text-brand"></i>
                <span class="text-muted">{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-xl bg-red-50 border border-red-200 p-4 flex items-center space-x-3">
                <i data-lucide="alert-circle" class="w-5 h-5 text-red-500"></i>
                <span class="text-red-700">{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <script>
        lucide.createIcons();
    </script>

    @stack('scripts')
</body>
</html>
