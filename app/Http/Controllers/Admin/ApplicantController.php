<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\InternshipApplication;
use Illuminate\Support\Facades\Storage;

class ApplicantController extends Controller
{
    public function index(Request $request)
    {
        if (!session('is_admin')) return redirect('/');

        $status = $request->get('status'); // null|pending|accepted|rejected
        $q      = $request->get('q');

        $apps = InternshipApplication::query()
            ->when($status, fn($w) => $w->where('status', $status))
            ->when($q, fn($w) => $w->where(function($x) use ($q) {
                $x->where('applicant_name', 'like', "%$q%")
                  ->orWhere('school_origin', 'like', "%$q%");
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // statistik kecil untuk chip filter
        $countAll      = InternshipApplication::count();
        $countPending  = InternshipApplication::where('status','pending')->count();
        $countAccepted = InternshipApplication::where('status','accepted')->count();
        $countRejected = InternshipApplication::where('status','rejected')->count();

        return view('admin.applicants.index', compact(
            'apps','status','q',
            'countAll','countPending','countAccepted','countRejected'
        ));
    }

    public function updateStatus(Request $request, $id)
    {
        if (!session('is_admin')) return redirect('/');

        $request->validate([
            'status' => 'required|in:pending,accepted,rejected',
        ]);

        $app = InternshipApplication::findOrFail($id);
        $app->status = $request->status;
        $app->save();

        return back()->with('ok', "Status pendaftar diperbarui ke {$request->status}.");
    }

    public function destroy($id)
    {
        if (!session('is_admin')) return redirect('/');

        $app = InternshipApplication::findOrFail($id);

        // hapus file surat jika ada (path disimpan sebagai 'storage/...') 
        if ($app->letter_path && str_starts_with($app->letter_path, 'storage/')) {
            $rel = substr($app->letter_path, strlen('storage/')); // letters/xxx.pdf
            Storage::disk('public')->delete($rel);
        }

        $app->delete();

        return back()->with('ok', 'Data pendaftar dihapus.');
    }
}
