<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RfidCard;
use App\Models\Locker;

class RfidController extends Controller
{
    public function scan(Request $request)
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
                $msg = 'Loker Berhasil Terisi';
            } else {
                $locker->update(['status' => 'kosong', 'last_uid' => null]);
                $msg = 'Loker Telah Dikosongkan';
            }

            return response()->json(['status' => 'OK', 'message' => $msg]);
        }

        return response()->json(['status' => 'DENIED', 'message' => 'Kartu tidak terdaftar']);
    }
}