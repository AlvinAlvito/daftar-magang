<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserProfile;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        if (!session('is_user')) return redirect('/login');

        $user = User::with('profile')->find(session('user_id'));
        // pastikan profil ada
        if (!$user->profile) {
            $user->profile()->create();
            $user->load('profile');
        }

        return view('user.profile', compact('user'));
    }

    public function update(Request $request)
    {
        if (!session('is_user')) return redirect('/login');

        $request->validate([
            'name'        => 'required|string|max:255',
            'birth_date'  => 'nullable|date',
            'gender'      => 'nullable|in:L,P',
            'institution' => 'nullable|string|max:255',
            'whatsapp'    => 'nullable|string|max:30',
        ]);

        $user = User::find(session('user_id'));
        $user->update([
            'name' => $request->name,
        ]);

        $profile = UserProfile::firstOrCreate(['user_id' => $user->id]);
        $profile->update([
            'birth_date'  => $request->birth_date,
            'gender'      => $request->gender,
            'institution' => $request->institution,
            'whatsapp'    => $request->whatsapp,
        ]);

        return redirect()->route('user.profile')->with('ok', 'Profil berhasil diperbarui.');
    }
}
