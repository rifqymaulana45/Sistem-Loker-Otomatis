<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan Station - Smart Locker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 flex flex-col justify-between h-screen text-white font-sans">

    <div class="flex justify-between items-center p-6 bg-slate-800 border-b border-slate-700">
        <h1 class="text-xl font-bold tracking-tight">🔒 SMART LOCKER - GATE STATION</h1>
        <a href="/" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-sm font-bold transition">
            Lihat Dashboard →
        </a>
    </div>

    <div class="flex flex-col items-center justify-center p-4">
        <div class="bg-slate-800 p-8 rounded-3xl shadow-2xl border border-slate-700 w-full max-w-md text-center">
            
            <div class="text-6xl mb-6 animate-pulse">💳</div>
            <h2 class="text-2xl font-bold mb-2">Silahkan Tempelkan Kartu</h2>
            <p class="text-sm text-slate-400 mb-6">Pastikan kursor tetap standby di halaman ini</p>

            @if(session('success'))
                <div class="bg-green-500/20 border border-green-500 text-green-300 p-4 rounded-xl mb-4 font-semibold text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-500/20 border border-red-500 text-red-300 p-4 rounded-xl mb-4 font-semibold text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('scan.process') }}" method="POST" id="rfidForm">
                @csrf
                <input type="text" name="uid" id="rfidInput" class="w-full bg-slate-900 border border-slate-700 rounded-xl p-3 text-center text-xl tracking-widest text-indigo-400 font-mono focus:outline-none focus:border-indigo-500" placeholder="Menunggu Scan..." autocomplete="off">
            </form>

        </div>
    </div>

    <div class="p-6 text-center text-xs text-slate-500">
        Sistem Siap Menerima Input USB Reader
    </div>

    <script>
        const rfidInput = document.getElementById('rfidInput');
        const rfidForm = document.getElementById('rfidForm');

        // Memaksa kolom input agar selalu aktif (fokus) meskipun user klik di luar halaman
        window.onload = function() {
            rfidInput.focus();
        };
        document.addEventListener('click', function() {
            rfidInput.focus();
        });

        // Deteksi input otomatis dari USB Reader. Begitu selesai mengetik nomor, langsung kirim data
        rfidInput.addEventListener('input', function() {
            // Beri jeda sedikit agar seluruh digit angka terketik sempurna sebelum disubmit
            clearTimeout(this.delay);
            this.delay = setTimeout(function() {
                if(rfidInput.value.trim() !== "") {
                    rfidForm.submit();
                }
            }, 300);
        });
    </script>

</body>
</html>