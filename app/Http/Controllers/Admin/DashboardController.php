<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\InternshipApplication;
use App\Models\Feedback;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Guard sesuai pola kamu
        if (!session('is_admin')) {
            return redirect('/');
        }

        // Statistik pendaftar magang
        $totalApplicants   = InternshipApplication::count();
        $pendingApplicants = InternshipApplication::where('status', 'pending')->count();
        $acceptedApplicants= InternshipApplication::where('status', 'accepted')->count();
        $rejectedApplicants= InternshipApplication::where('status', 'rejected')->count();

        // 8 pendaftar terbaru
        $latestApplications = InternshipApplication::with('user')
            ->latest()
            ->take(8)
            ->get();

        // Feedback (moderasi)
        $feedbackPending  = Feedback::where('status','pending')->count();
        $feedbackApproved = Feedback::where('status','approved')->count();
        $feedbackRejected = Feedback::where('status','rejected')->count();

        // Metainfo
        $totalUsers = User::count();

        return view('admin.dashboard', compact(
            'totalApplicants',
            'pendingApplicants',
            'acceptedApplicants',
            'rejectedApplicants',
            'latestApplications',
            'feedbackPending',
            'feedbackApproved',
            'feedbackRejected',
            'totalUsers'
        ));
    }
}
