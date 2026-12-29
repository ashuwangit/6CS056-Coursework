@forelse ($meals as $meal)
    <div class="rounded bg-white p-4 shadow">
        @if ($meal->image_url)
            <img src="{{ $meal->image_url }}" alt="{{ $meal->name }}" class="mb-2 h-36 w-full rounded object-cover">
        @endif
        <h2 class="font-bold">{{ $meal->name }}</h2>
        <p class="text-sm text-gray-500">{{ $meal->mood->name }} · by {{ $meal->user->name }}</p>
        <div class="mt-3 flex gap-3 text-sm">
            <a href="{{ route('meals.show', $meal) }}">View and rate</a>
            @if (auth()->user()->isAdmin() || $meal->user_id === auth()->id())
                <a href="{{ route('meals.edit', $meal) }}">Edit</a>
                <form method="POST" action="{{ route('meals.destroy', $meal) }}" onsubmit="return confirm('Delete this meal?')">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-600">Delete</button>
                </form>
            @endif
        </div>
    </div>
@empty
    <p>No meals found.</p>
@endforelse
@if ($meals->hasMorePages())
    <button data-next="{{ $meals->nextPageUrl() }}" class="col-span-full rounded border bg-white p-2">Load more</button>
@endif
