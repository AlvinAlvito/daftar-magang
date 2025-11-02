<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\InternshipApplication;
use App\Models\User;
use Illuminate\Support\Str;

class ApplicationController extends Controller
{
    public function create(Request $request)
    {
        if (!session('is_user'))
            return redirect('/login');

        $user = User::find(session('user_id'));
        return view('user.apply', compact('user'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'applicant_name' => 'required|string|max:255',
            'school_origin' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'letter' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        // ====== Simpan file langsung ke public/uploads/letters ======
        $file = $request->file('letter');
        $filename = time() . '_' . $file->getClientOriginalName();
        $destination = public_path('uploads/letters');
        $file->move($destination, $filename);

        // Simpan ke DB
        \App\Models\InternshipApplication::create([
            'user_id' => session('user_id'),
            'applicant_name' => $request->applicant_name,
            'school_origin' => $request->school_origin,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'letter_path' => 'uploads/letters/' . $filename, // <== simpan path publik
            'status' => 'pending',
        ]);

        return redirect()->route('user.index')->with('ok', 'Pengajuan magang berhasil dikirim.');
    }

}
