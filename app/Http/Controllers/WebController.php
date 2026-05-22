<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Locker;
use App\Models\RfidCard;
use App\Models\ActivityLog;

class WebController extends Controller
{
    public function index()
    {
        $lockers = Locker::all();
        $logs = ActivityLog::latest()->take(10)->get();

        return view('dashboard', compact('lockers', 'logs'));
    }

    public function clearLogs()
    {
        ActivityLog::truncate();
        return back()->with('success', 'Riwayat aktivitas berhasil dikosongkan!');
    }

    public function showScanPage()
    {
        return view('scan');
    }

    public function processScan(Request $request)
    {
        $uid = trim($request->uid);
        $card = RfidCard::where('uid', (string)$uid)->first();

        if ($card && $card->status) {
            $bookedLocker = Locker::where('last_uid', $uid)->first();

            if ($bookedLocker) {
                $bookedLocker->update(['status' => 'kosong', 'last_uid' => null]);

                ActivityLog::create([
                    'uid_card' => $uid,
                    'student_name' => $card->owner_name ?? 'Siswa',
                    'locker_label' => $bookedLocker->label,
                    'action' => 'Membuka'
                ]);

                return redirect()->route('scan.page')->with('success', 'Akses Diterima: ' . $bookedLocker->label . ' Telah Dikosongkan!');
            } else {
                $emptyLocker = Locker::where('status', 'kosong')->first();

                if ($emptyLocker) {
                    $emptyLocker->update(['status' => 'terisi', 'last_uid' => $uid]);

                    ActivityLog::create([
                        'uid_card' => $uid,
                        'student_name' => $card->owner_name ?? 'Siswa',
                        'locker_label' => $emptyLocker->label,
                        'action' => 'Mengunci'
                    ]);

                    return redirect()->route('scan.page')->with('success', 'Akses Diterima: ' . $emptyLocker->label . ' Berhasil Terisi!');
                } else {
                    return redirect()->route('scan.page')->with('error', 'Akses Ditolak: Semua loker sudah penuh!');
                }
            }
        }

        return redirect()->route('scan.page')->with('error', 'Akses Ditolak: Kartu tidak terdaftar!');
    }
}