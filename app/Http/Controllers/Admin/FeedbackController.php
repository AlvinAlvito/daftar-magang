<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index(Request $request)
    {
        if (!session('is_admin')) return redirect('/');

        $status = $request->get('status'); // null|pending|approved|rejected
        $q      = $request->get('q');

        $items = Feedback::with('user')
            ->when($status, fn($w) => $w->where('status', $status))
            ->when($q, fn($w) => $w->where(function($x) use ($q) {
                $x->where('content', 'like', "%$q%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%$q%"));
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // counts untuk chip
        $countAll      = Feedback::count();
        $countPending  = Feedback::where('status','pending')->count();
        $countApproved = Feedback::where('status','approved')->count();
        $countRejected = Feedback::where('status','rejected')->count();

        return view('admin.feedback.index', compact(
            'items','status','q','countAll','countPending','countApproved','countRejected'
        ));
    }

    public function approve($id)
    {
        if (!session('is_admin')) return redirect('/');
        $fb = Feedback::findOrFail($id);
        $fb->update(['status' => 'approved']);
        return back()->with('ok', 'Feedback disetujui.');
    }

    public function reject($id)
    {
        if (!session('is_admin')) return redirect('/');
        $fb = Feedback::findOrFail($id);
        $fb->update(['status' => 'rejected']);
        return back()->with('ok', 'Feedback ditolak.');
    }

    public function destroy($id)
    {
        if (!session('is_admin')) return redirect('/');
        Feedback::findOrFail($id)->delete();
        return back()->with('ok', 'Feedback dihapus.');
    }
}
