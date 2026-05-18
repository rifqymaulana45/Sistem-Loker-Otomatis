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
            $locker = Locker::firstOrCreate(
                ['id' => 1],
                ['label' => 'Loker Utama']
            );

            if ($locker->status == 'kosong') {
                $locker->update(['status' => 'terisi', 'last_uid' => $uid]);
                return redirect()->route('scan.page')->with('success', 'Akses Diterima: Loker Berhasil Terisi!');
            } else {
                $locker->update(['status' => 'kosong', 'last_uid' => null]);
                return redirect()->route('scan.page')->with('success', 'Akses Diterima: Loker Telah Dikosongkan!');
            }
        }

        return redirect()->route('scan.page')->with('error', 'Akses Ditolak: Kartu tidak terdaftar!');
    }
}