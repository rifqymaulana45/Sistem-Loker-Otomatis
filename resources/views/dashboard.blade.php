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
            <div class="flex items-center space-x-2">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-7 h-7 text-indigo-200">
        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
    </svg>
    <h1 class="text-2xl font-black tracking-wider text-white">SMART LOCKER</h1>
</div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('scan.page') }}" class="bg-blue-600 hover:bg-blue-500 text-white font-semibold py-1.5 px-4 rounded-lg text-sm transition duration-200 shadow-md">
                    Ke Halaman Scan Kartu &rarr;
                </a>
                <span class="bg-indigo-500 px-3 py-1 rounded-full text-sm font-medium">Sistem Aktif</span>
            </div>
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

        <div class="mt-12 bg-white p-6 rounded-2xl shadow-sm border border-slate-200 mb-10">
            <div class="flex justify-between items-center mb-4">
    <h2 class="text-xl font-bold text-gray-800">Riwayat Aktivitas Loker</h2>
    <form action="{{ route('logs.clear') }}" method="POST" onsubmit="return confirm('Apakah kamu yakin ingin menghapus semua riwayat?')">
        @csrf
        <button type="submit" class="bg-red-600 hover:bg-red-500 text-white font-semibold py-1.5 px-3 rounded-lg text-xs transition duration-200 shadow-sm">
             Hapus Semua Riwayat
        </button>
    </form>
</div>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead>
                        <tr class="w-full bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                            <th class="py-3 px-6 text-left">Waktu</th>
                            <th class="py-3 px-6 text-left">UID Kartu</th>
                            <th class="py-3 px-6 text-left">Nama Pengguna</th>
                            <th class="py-3 px-6 text-left">Loker</th>
                            <th class="py-3 px-6 text-center">Aktivitas</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 text-sm font-light">
                        @foreach($logs as $log)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="py-3 px-6 text-left">{{ $log->created_at->format('d M Y, H:i') }}</td>
                            <td class="py-3 px-6 text-left font-mono">{{ $log->uid_card }}</td>
                            <td class="py-3 px-6 text-left">{{ $log->student_name }}</td>
                            <td class="py-3 px-6 text-left">{{ $log->locker_label }}</td>
                            <td class="py-3 px-6 text-center">
                                <span class="{{ $log->action == 'Mengunci' ? 'bg-red-200 text-red-700' : 'bg-green-200 text-green-700' }} py-1 px-3 rounded-full text-xs font-bold">
                                    {{ $log->action }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>