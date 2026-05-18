<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Locker; // Pastikan kamu sudah punya model Locker

class LockerController extends Controller
{
    public function index()
    {
        $lockers = Locker::all();
        return view('dashboard', compact('lockers'));
    }

    public function open($id)
    {
        // Logika untuk membuka loker, misalnya kirim sinyal ke alat
        // atau sekedar update status di DB
        $locker = Locker::find($id);
        $locker->update(['status' => 'kosong']); 
        
        return back()->with('success', 'Loker berhasil dibuka!');
    }
}
