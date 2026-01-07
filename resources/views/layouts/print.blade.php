<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Yazdır</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { -webkit-print-color-adjust: exact; }
        }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    </style>
</head>
<body class="bg-gray-100 print:bg-white text-gray-800 p-8">

    <div class="max-w-4xl mx-auto bg-white print:shadow-none shadow-xl rounded-xl p-8 print:p-0 min-h-screen">
        
        <!-- Toolbar -->
        <div class="no-print flex justify-end gap-3 mb-8">
            <button onclick="window.print()" class="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Yazdır / PDF İndir
            </button>
            <button onclick="window.close()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium">Kapat</button>
        </div>

        <!-- Header -->
        <div class="flex items-center gap-6 border-b-2 border-gray-100 pb-6 mb-8">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center text-2xl font-bold text-gray-400 overflow-hidden relative">
                @php
                    $logoUrl = null;
                    if (!empty($logo_path) && $logo_path !== 'null') {
                        // Check if file physically exists to avoid 404 loops
                        $diskPath = public_path('storage/' . $logo_path);
                        if (file_exists($diskPath)) {
                            $logoUrl = asset('storage/' . $logo_path);
                        }
                    }
                @endphp

                @if($logoUrl)
                    <!-- Logo Image -->
                    <img src="{{ $logoUrl }}" 
                         class="w-full h-full object-contain bg-white" 
                         alt="Kurum Logosu">
                @else
                    <!-- Fallback Icon -->
                    <span class="flex items-center justify-center text-3xl">🏫</span>
                @endif
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $institution_name }}</h1>
                <h2 class="text-lg text-gray-600">@yield('title')</h2>
                <p class="text-sm text-gray-400 mt-1">Oluşturulma Tarihi: {{ date('d.m.Y H:i') }}</p>
            </div>
        </div>

        <!-- Content -->
        <div>
            @yield('content')
        </div>

        <!-- Footer -->
        <div class="mt-12 pt-6 border-t border-gray-100 text-center text-xs text-gray-400">
            &copy; {{ date('Y') }} {{ config('app.name', 'Çocuk Kulübü') }} Otomasyon Sistemleri
        </div>
    </div>

    <!-- Auto-print script -->
    <script>
        window.onload = function() { 
            setTimeout(function() {
                window.print(); 
            }, 500); // Small delay to ensure styles/images load
        } 
    </script>
</body>
</html>
