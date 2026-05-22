<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RfidCard;
use App\Models\Locker;
use App\Models\ActivityLog;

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
                $action = 'Mengunci';
            } else {
                $locker->update(['status' => 'kosong', 'last_uid' => null]);
                $msg = 'Loker Telah Dikosongkan';
                $action = 'Membuka';
            }

            ActivityLog::create([
                'uid_card' => $uid,
                'student_name' => $card->name ?? 'Siswa',
                'locker_label' => $locker->label,
                'action' => $action
            ]);

            return response()->json(['status' => 'OK', 'message' => $msg]);
        }

        return response()->json(['status' => 'DENIED', 'message' => 'Kartu tidak terdaftar']);
    }
}