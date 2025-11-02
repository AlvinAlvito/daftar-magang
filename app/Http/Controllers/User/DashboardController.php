<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\InternshipApplication;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Cek sesi login user versi kamu
        if (!session('is_user')) {
            return redirect('/login');
        }

        $userId = session('user_id');
        $user   = User::find($userId);

        // Ringkasan statistik pengajuan magang milik user
        $total    = InternshipApplication::where('user_id', $userId)->count();
        $pending  = InternshipApplication::where('user_id', $userId)->where('status', 'pending')->count();
        $accepted = InternshipApplication::where('user_id', $userId)->where('status', 'accepted')->count();
        $rejected = InternshipApplication::where('user_id', $userId)->where('status', 'rejected')->count();

        // 5 pengajuan terbaru milik user
        $terbaru = InternshipApplication::where('user_id', $userId)
                    ->latest()
                    ->take(5)
                    ->get();

        return view('user.dashboard', compact(
            'user',
            'total',
            'pending',
            'accepted',
            'rejected',
            'terbaru'
        ));
    }
}
