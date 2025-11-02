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
        if (!session('is_user')) return redirect('/login');

        $user = User::find(session('user_id'));
        return view('user.apply', compact('user'));
    }

    public function store(Request $request)
    {
        if (!session('is_user')) return redirect('/login');

        $request->validate([
            'applicant_name' => 'required|string|max:255',
            'school_origin'  => 'required|string|max:255',
            'letter'         => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'start_date'     => 'required|date',
            'end_date'       => 'required|date|after_or_equal:start_date',
        ]);

        // Upload surat
        // pastikan sudah: php artisan storage:link
        $path = $request->file('letter')->store('letters', 'public');

        InternshipApplication::create([
            'user_id'        => session('user_id'),
            'applicant_name' => $request->applicant_name,
            'school_origin'  => $request->school_origin,
            'letter_path'    => 'storage/'.$path, // agar bisa diakses via asset()
            'start_date'     => $request->start_date,
            'end_date'       => $request->end_date,
            'status'         => 'pending',
        ]);

        return redirect()->route('user.index')->with('ok', 'Pengajuan magang berhasil dikirim.');
    }
}
