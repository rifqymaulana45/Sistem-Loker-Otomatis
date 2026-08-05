<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\RfidCard;

Route::post('/scan', function (Request $request) {
    $card = RfidCard::where('uid', $request->uid)->first();

    if ($card && $card->status == 1) {
        return response()->json([
            'status' => 'OK',
            'message' => 'Akses diterima'
        ]);
    }

    return response()->json([
        'status' => 'DENIED',
        'message' => 'Kartu tidak terdaftar'
    ]);
}); 