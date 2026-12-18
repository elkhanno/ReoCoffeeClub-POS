<!DOCTYPE html>
<html lang="id" class="h-full bg-zinc-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Reo Club Coffee POS')</title>

    <!-- Google Font: Plus Jakarta Sans & Courier Prime -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Courier+Prime:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        receipt: ['"Courier Prime"', 'monospace'],
                    },
                    colors: {
                        reo: {
                            50: '#FFF7ED',
                            100: '#FFEDD5',
                            200: '#FED7AA',
                            500: '#F97316',
                            600: '#EA580C', // Oranye Utama Reo Coffee
                            700: '#C2410C',
                            dark: '#0F172A', // Hitam Elegan Modern
                            card: '#FFFFFF',
                            border: '#E2E8F0',
                        }
                    },
                    boxShadow: {
                        'soft': '0 2px 10px -2px rgba(0, 0, 0, 0.05), 0 1px 3px -1px rgba(0, 0, 0, 0.03)',
                        'glow': '0 4px 20px -2px rgba(234, 88, 12, 0.25)',
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        /* Desain UI Profesional Modern */
        .wf-box {
            background-color: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.04);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Tombol Utama Oranye Reo */
        .wf-btn-dark {
            background-color: #EA580C;
            color: #FFFFFF;
            border: 1px solid #C2410C;
            border-radius: 8px;
            font-weight: 700;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(234, 88, 12, 0.2);
        }
        .wf-btn-dark:hover {
            background-color: #C2410C;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(234, 88, 12, 0.3);
        }
        .wf-btn-dark:active {
            transform: translateY(0);
        }

        /* Tombol Sekunder / Abu-abu Halus */
        .wf-btn-light {
            background-color: #FFFFFF;
            color: #1E293B;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.15s ease;
        }
        .wf-btn-light:hover {
            background-color: #F8FAFC;
            border-color: #94A3B8;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #F1F5F9;
        }
        ::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94A3B8;
        }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="h-full text-slate-800 antialiased flex flex-col justify-between selection:bg-orange-500 selection:text-white">

    <!-- Konten Dinamis Halaman -->
    <main class="w-full flex-1">
        @yield('content')
    </main>

    <!-- Script Tambahan -->
    @stack('scripts')
</body>
</html>