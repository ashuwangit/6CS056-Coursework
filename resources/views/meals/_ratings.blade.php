@php($ratings = $meal->ratings()->with('user')->latest()->get())
<p class="font-bold">
    {{ $ratings->count() ? number_format($ratings->avg('stars'), 1) . ' / 5 from ' . $ratings->count() . ' rating(s)' : 'No ratings yet' }}
</p>
@foreach ($ratings as $rating)
    <div class="mt-2 flex justify-between gap-3 border-t pt-2">
        <p>{{ $rating->user->name }}: {{ str_repeat('★', $rating->stars) }} {{ $rating->comment }}</p>
        @if (auth()->user()->isAdmin() || $rating->user_id === auth()->id())
            <form method="POST" action="{{ route('ratings.destroy', $rating) }}">
                @csrf
                @method('DELETE')
                <button class="text-sm text-red-600">Remove</button>
            </form>
        @endif
    </div>
@endforeach
