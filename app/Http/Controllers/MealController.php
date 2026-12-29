<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use App\Models\Mood;
use Illuminate\Http\Request;

class MealController extends Controller
{
    public function index(Request $request)
    {
        $query = Meal::with('mood', 'user')->latest();

        $query->when($request->query('q'), fn ($q, $term) => $q->where('name', 'like', "%{$term}%"))
            ->when($request->query('mood'), fn ($q, $mood) => $q->where('mood_id', $mood));

        $meals = $query->simplePaginate(9)->withQueryString();

        if ($request->boolean('partial')) {
            return view('meals._cards', ['meals' => $meals]);
        }

        return view('meals.index', ['meals' => $meals, 'moods' => Mood::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('meals.form', ['meal' => new Meal, 'moods' => Mood::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $request->user()->meals()->create($this->validated($request));

        return redirect()->route('meals.index')->with('success', 'Meal added.');
    }

    public function show(Request $request, Meal $meal)
    {

        return view('meals.show', ['meal' => $meal]);
    }

    public function edit(Request $request, Meal $meal)
    {
        $this->checkOwner($request, $meal);

        return view('meals.form', ['meal' => $meal, 'moods' => Mood::orderBy('name')->get()]);
    }

    public function update(Request $request, Meal $meal)
    {
        $this->checkOwner($request, $meal);
        $meal->update($this->validated($request));

        return redirect()->route('meals.index')->with('success', 'Meal updated.');
    }

    public function destroy(Request $request, Meal $meal)
    {
        $this->checkOwner($request, $meal);
        $meal->delete();

        return redirect()->route('meals.index')->with('success', 'Meal deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'mood_id' => ['required', 'exists:moods,id'],
            'name' => ['required', 'string', 'max:150'],
            'category' => ['nullable', 'string', 'max:80'],
            'ingredients' => ['nullable', 'string', 'max:2000'],
            'instructions' => ['nullable', 'string', 'max:5000'],
            'image_url' => ['nullable', 'url:http,https', 'max:255'],
        ]);
    }

    private function checkOwner(Request $request, Meal $meal): void
    {
        abort_unless($meal->user_id === $request->user()->id || $request->user()->isAdmin(), 403);
    }
}
