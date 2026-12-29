<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use App\Models\Rating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function store(Request $request, Meal $meal)
    {
        $data = $request->validate([
            'stars' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:255'],
        ]);

        $request->user()->ratings()->updateOrCreate(['meal_id' => $meal->id], $data);

        return response()->json([
            'message' => 'Rating saved.',
            'html' => view('meals._ratings', ['meal' => $meal])->render(),
        ]);
    }

    public function destroy(Request $request, Rating $rating)
    {
        abort_unless($rating->user_id === $request->user()->id || $request->user()->isAdmin(), 403);
        $rating->delete();

        return back()->with('success', 'Rating removed.');
    }
}
