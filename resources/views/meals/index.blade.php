@extends('layouts.app')
@section('content')
<div class="mb-4 flex items-center justify-between">
    <h1 class="text-2xl font-bold">Meals</h1>
    <a href="{{ route('meals.create') }}" class="rounded bg-orange-600 px-3 py-2 text-white">Add meal</a>
</div>
<div class="grid gap-4 sm:grid-cols-2 md:grid-cols-3">
    @forelse ($meals as $meal)
        <div class="rounded bg-white p-4 shadow">
            @if ($meal->image_url)
                <img src="{{ $meal->image_url }}" alt="{{ $meal->name }}" class="mb-2 h-36 w-full rounded object-cover">
            @endif
            <h2 class="font-bold">{{ $meal->name }}</h2>
            <p class="text-sm text-gray-500">{{ $meal->mood->name }} · by {{ $meal->user->name }}</p>
            <div class="mt-3 flex gap-3 text-sm">
                <a href="{{ route('meals.show', $meal) }}">View</a>
                <a href="{{ route('meals.edit', $meal) }}">Edit</a>
                <form method="POST" action="{{ route('meals.destroy', $meal) }}" onsubmit="return confirm('Delete this meal?')">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-600">Delete</button>
                </form>
            </div>
        </div>
    @empty
        <p>No meals yet. Add your first one.</p>
    @endforelse
</div>
<div class="mt-4">{{ $meals->links() }}</div>
@endsection
