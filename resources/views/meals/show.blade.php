@extends('layouts.app')
@section('content')
<article class="rounded bg-white p-6 shadow">
    @if ($meal->image_url)
        <img src="{{ $meal->image_url }}" alt="{{ $meal->name }}" class="mb-4 max-h-72 w-full rounded object-cover">
    @endif
    <h1 class="text-2xl font-bold">{{ $meal->name }}</h1>
    <p class="text-gray-500">{{ $meal->mood->name }} {{ $meal->category }}</p>
    <h2 class="mt-4 font-bold">Ingredients</h2>
    <p class="whitespace-pre-line">{{ $meal->ingredients ?: 'Not added' }}</p>
    <h2 class="mt-4 font-bold">Instructions</h2>
    <p class="whitespace-pre-line">{{ $meal->instructions ?: 'Not added' }}</p>

    <form id="rate" action="{{ route('ratings.store', $meal) }}" method="POST" class="mt-6 flex flex-wrap gap-2">
        @csrf
        <select name="stars" class="rounded border p-2">
            @for ($i = 5; $i >= 1; $i--)
                <option value="{{ $i }}">{{ $i }} star</option>
            @endfor
        </select>
        <input name="comment" maxlength="255" placeholder="Comment (optional)" class="flex-1 rounded border p-2">
        <button class="rounded bg-orange-600 px-4 text-white">Rate</button>
    </form>
    <p id="status" class="my-2" aria-live="polite"></p>
    <div id="ratings">@include('meals._ratings')</div>
    <a href="{{ route('meals.index') }}" class="mt-4 inline-block text-orange-600">Back</a>
</article>

<script>
document.getElementById('rate').onsubmit = async (event) => {
    event.preventDefault();
    const form = event.target;
    const status = document.getElementById('status');
    status.textContent = 'Saving...';
    try {
        const response = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
        const data = await response.json();
        if (!response.ok) throw new Error(data.message);
        document.getElementById('ratings').innerHTML = data.html;
        status.textContent = data.message;
    } catch (error) {
        status.textContent = error.message || 'Could not save the rating.';
    }
};
</script>
@endsection
