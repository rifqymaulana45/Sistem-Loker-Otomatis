<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Locker;
use App\Models\ActivityLog;

class LockerController extends Controller
{
    public function index()
    {
        $lockers = Locker::all();
        $logs = ActivityLog::latest()->take(10)->get();
        
        return view('dashboard', compact('lockers', 'logs'));
    }

    public function open($id)
    {
        $locker = Locker::find($id);
        $locker->update(['status' => 'kosong']); 
        
        return back()->with('success', 'Loker berhasil dibuka!');
    }
}