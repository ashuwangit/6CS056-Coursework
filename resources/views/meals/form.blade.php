@extends('layouts.app')
@section('content')
<form method="POST" action="{{ $meal->exists ? route('meals.update', $meal) : route('meals.store') }}" class="mx-auto max-w-lg space-y-3 rounded bg-white p-6 shadow">
    @csrf
    @if ($meal->exists)
        @method('PUT')
    @endif
    <h1 class="text-2xl font-bold">{{ $meal->exists ? 'Edit meal' : 'Add meal' }}</h1>
    <input name="name" value="{{ old('name', $meal->name) }}" placeholder="Meal name" required class="w-full rounded border p-2">
    <select name="mood_id" required class="w-full rounded border p-2">
        <option value="">Choose a mood</option>
        @foreach ($moods as $mood)
            <option value="{{ $mood->id }}" @selected(old('mood_id', $meal->mood_id) == $mood->id)>{{ $mood->name }}</option>
        @endforeach
    </select>
    <input name="category" value="{{ old('category', $meal->category) }}" placeholder="Category" class="w-full rounded border p-2">
    <textarea name="ingredients" placeholder="Ingredients" rows="3" class="w-full rounded border p-2">{{ old('ingredients', $meal->ingredients) }}</textarea>
    <textarea name="instructions" placeholder="Instructions" rows="4" class="w-full rounded border p-2">{{ old('instructions', $meal->instructions) }}</textarea>
    <input type="url" name="image_url" value="{{ old('image_url', $meal->image_url) }}" placeholder="Image link (optional)" class="w-full rounded border p-2">
    <button class="w-full rounded bg-orange-600 p-2 text-white">Save</button>
</form>
@endsection
