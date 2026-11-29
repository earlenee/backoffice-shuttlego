<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'ShuttleGO — Travel Smarter, Go Further' }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased selection:bg-blue-600 selection:text-white">
    
    @if(session('success'))
        <div id="toast-success" class="fixed bottom-6 right-6 z-50 flex items-center gap-3 bg-slate-900 text-white px-5 py-3.5 rounded-2xl shadow-2xl border border-slate-700 animate-bounce">
            <span class="w-3 h-3 rounded-full bg-emerald-400"></span>
            <span class="text-xs font-bold">{{ session('success') }}</span>
        </div>
        <script>setTimeout(() => document.getElementById('toast-success')?.remove(), 4000);</script>
    @endif
    @if(session('error'))
        <div id="toast-error" class="fixed bottom-6 right-6 z-50 flex items-center gap-3 bg-rose-900 text-white px-5 py-3.5 rounded-2xl shadow-2xl border border-rose-700">
            <span class="w-3 h-3 rounded-full bg-rose-400"></span>
            <span class="text-xs font-bold">{{ session('error') }}</span>
        </div>
        <script>setTimeout(() => document.getElementById('toast-error')?.remove(), 4000);</script>
    @endif

    @yield('content')
</body>
</html>
