<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index()
    {
        // Ambil feedback per status untuk moderasi cepat
        $pending  = Feedback::with('user')->where('status','pending')->latest()->get();
        $approved = Feedback::with('user')->where('status','approved')->latest()->get();
        $rejected = Feedback::with('user')->where('status','rejected')->latest()->get();

        return view('admin.feedback.index', compact('pending','approved','rejected'));
    }

    public function approve($id)
    {
        $fb = Feedback::findOrFail($id);
        $fb->update(['status' => 'approved']);
        return back()->with('ok', 'Feedback disetujui.');
    }

    public function reject($id)
    {
        $fb = Feedback::findOrFail($id);
        $fb->update(['status' => 'rejected']);
        return back()->with('ok', 'Feedback ditolak.');
    }

    public function destroy($id)
    {
        $fb = Feedback::findOrFail($id);
        $fb->delete();
        return back()->with('ok', 'Feedback dihapus.');
    }
}
