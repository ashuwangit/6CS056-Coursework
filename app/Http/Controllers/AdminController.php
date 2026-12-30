<?php

namespace App\Http\Controllers;

use App\Models\Mood;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin', [
            'moods' => Mood::withCount('meals')->orderBy('name')->get(),
            'users' => User::withCount('meals')->orderBy('name')->get(),
        ]);
    }

    public function storeMood(Request $request)
    {
        Mood::create($request->validate(['name' => ['required', 'string', 'max:50', 'unique:moods']]));

        return back()->with('success', 'Mood added.');
    }

    public function updateMood(Request $request, Mood $mood)
    {
        $mood->update($request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('moods')->ignore($mood)],
        ]));

        return back()->with('success', 'Mood updated.');
    }

    public function destroyMood(Mood $mood)
    {
        if ($mood->meals()->exists()) {
            return back()->withErrors(['mood' => 'This mood has meals, so it cannot be deleted.']);
        }

        $mood->delete();

        return back()->with('success', 'Mood deleted.');
    }

    public function destroyUser(Request $request, User $user)
    {
        abort_if($user->id === $request->user()->id, 403, 'You cannot delete yourself.');
        $user->delete();

        return back()->with('success', 'User deleted.');
    }
}
