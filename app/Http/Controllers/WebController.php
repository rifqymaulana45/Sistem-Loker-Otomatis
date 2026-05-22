<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Locker;
use App\Models\RfidCard;

class WebController extends Controller
{
    public function index()
    {
        $lockers = Locker::all();
        return view('dashboard', compact('lockers'));
    }

    public function showScanPage()
    {
        return view('scan');
    }

    public function processScan(Request $request)
    {
        $uid = $request->uid;
        $card = RfidCard::where('uid', $uid)->first();

        if ($card && $card->status) {
            $bookedLocker = Locker::where('last_uid', $uid)->first();

            if ($bookedLocker) {
                $bookedLocker->update(['status' => 'kosong', 'last_uid' => null]);
                return redirect()->route('scan.page')->with('success', 'Akses Diterima: ' . $bookedLocker->label . ' Telah Dikosongkan!');
            } else {
                $emptyLocker = Locker::where('status', 'kosong')->first();

                if ($emptyLocker) {
                    $emptyLocker->update(['status' => 'terisi', 'last_uid' => $uid]);
                    return redirect()->route('scan.page')->with('success', 'Akses Diterima: ' . $emptyLocker->label . ' Berhasil Terisi!');
                } else {
                    return redirect()->route('scan.page')->with('error', 'Akses Ditolak: Semua loker sudah penuh!');
                }
            }
        }

        return redirect()->route('scan.page')->with('error', 'Akses Ditolak: Kartu tidak terdaftar!');
    }
}