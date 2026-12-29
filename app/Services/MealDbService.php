<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class MealDbService
{
    public function random(): ?array
    {
        return $this->fetch('random.php')[0] ?? null;
    }

    public function find(string $id): ?array
    {
        return $this->fetch('lookup.php', ['i' => $id])[0] ?? null;
    }

    public function search(string $term): ?array
    {
        $key = 'mealdb.search.' . md5(strtolower($term));

        if (Cache::has($key)) {
            return Cache::get($key);
        }

        $meals = $this->fetch('search.php', ['s' => $term]);

        if ($meals !== null) {
            Cache::put($key, $meals, now()->addHour());
        }

        return $meals;
    }

    // Returns null when the API fails, or [] when nothing matches
    private function fetch(string $endpoint, array $query = []): ?array
    {
        try {
            $url = 'https://www.themealdb.com/api/json/v1/' . config('services.mealdb.key') . '/' . $endpoint;
            $meals = Http::timeout(8)->get($url, $query)->throw()->json('meals');
        } catch (Throwable $e) {
            report($e);

            return null;
        }

        return array_map(fn ($meal) => $this->format($meal), $meals ?? []);
    }

    private function format(array $meal): array
    {
        $ingredients = [];

        for ($i = 1; $i <= 20; $i++) {
            $item = trim($meal["strIngredient$i"] ?? '');

            if ($item !== '') {
                $ingredients[] = trim(($meal["strMeasure$i"] ?? '') . ' ' . $item);
            }
        }

        return [
            'api_meal_id' => $meal['idMeal'],
            'name' => $meal['strMeal'],
            'category' => $meal['strCategory'],
            'instructions' => $meal['strInstructions'],
            'image_url' => $meal['strMealThumb'],
            'ingredients' => implode("\n", $ingredients),
        ];
    }
}
