<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feedback;
use App\Models\User;

class FeedbackController extends Controller
{
    public function create(Request $request)
    {
        if (!session('is_user'))
            return redirect('/login');

        $user = User::find(session('user_id'));
        return view('user.feedback', compact('user'));
    }

    public function store(Request $request)
    {
        if (!session('is_user'))
            return redirect('/login');

        $request->validate([
            'content' => 'required|string|min:10|max:2000',
        ]);

        Feedback::create([
            'user_id' => session('user_id'),
            'content' => $request->input('content'),   // ⬅️ perbaikan di sini
            'status' => 'pending',
        ]);

        return redirect()->route('user.feedback.form')
            ->with('ok', 'Feedback terkirim. Menunggu persetujuan admin.');
    }

}
