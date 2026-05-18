<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Locker Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 font-sans">

    <nav class="bg-indigo-700 p-4 text-white shadow-md">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold tracking-tight">🔒 SMART LOCKER</h1>
            <span class="bg-indigo-500 px-3 py-1 rounded-full text-sm">Sistem Aktif</span>
        </div>
    </nav>

    <div class="container mx-auto mt-10 px-4">
        <h2 class="text-xl font-semibold mb-6 text-slate-800">Status Loker Saat Ini</h2>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            
            @foreach($lockers as $locker)
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-5">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-lg font-bold text-slate-700">{{ $locker->label }}</span>
                        
                        @if($locker->status == 'terisi')
                            <span class="bg-red-100 text-red-600 text-xs px-2 py-1 rounded-md font-bold uppercase">TERISI</span>
                        @else
                            <span class="bg-green-100 text-green-600 text-xs px-2 py-1 rounded-md font-bold uppercase">KOSONG</span>
                        @endif
                    </div>

                    <p class="text-sm text-slate-500 mb-6 italic">
                        @if($locker->status == 'terisi')
                            Kartu: {{ $locker->last_uid }}
                        @else
                            Siap digunakan
                        @endif
                    </p>

                    @if($locker->status == 'terisi')
                        <button class="w-full bg-indigo-600 text-white font-bold py-2 rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
                            BUKA
                        </button>
                    @else
                        <button class="w-full bg-slate-200 text-slate-500 font-bold py-2 rounded-xl cursor-not-allowed" disabled>
                            BUKA
                        </button>
                    @endif
                </div>
            </div>
            @endforeach

        </div>
    </div>
<script>
    // Refresh halaman otomatis setiap 3 detik
    setInterval(function() {
        location.reload();
    }, 3000);
</script>
</body>
</html>