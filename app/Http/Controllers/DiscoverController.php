<?php

namespace App\Http\Controllers;

use App\Models\Mood;
use App\Services\MealDbService;
use Illuminate\Http\Request;

class DiscoverController extends Controller
{
    public function __construct(private MealDbService $mealDb) {}

    public function index()
    {
        return view('discover', ['moods' => Mood::orderBy('name')->get()]);
    }

    public function random()
    {
        $meal = $this->mealDb->random();

        return $meal ? response()->json(['meals' => [$meal]]) : $this->unavailable();
    }

    public function search(Request $request)
    {
        $data = $request->validate(['q' => ['required', 'string', 'min:2', 'max:50']]);
        $meals = $this->mealDb->search($data['q']);

        return $meals === null ? $this->unavailable() : response()->json(['meals' => $meals]);
    }

    public function save(Request $request)
    {
        $data = $request->validate([
            'api_meal_id' => ['required', 'digits_between:1,10'],
            'mood_id' => ['required', 'exists:moods,id'],
        ]);

        $meal = $this->mealDb->find($data['api_meal_id']);

        if (! $meal) {
            return $this->unavailable();
        }

        $saved = $request->user()->meals()->firstOrCreate(
            ['api_meal_id' => $meal['api_meal_id']],
            $meal + ['mood_id' => $data['mood_id']]
        );

        return response()->json([
            'message' => $saved->wasRecentlyCreated ? 'Meal saved.' : 'You already saved this meal.',
        ]);
    }

    private function unavailable()
    {
        return response()->json([
            'message' => 'TheMealDB is unavailable. Your saved meals are still on the Meals page.',
        ], 503);
    }
}
