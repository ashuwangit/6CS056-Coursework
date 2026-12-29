@extends('layouts.app')
@section('content')
<div class="mb-4 flex items-center justify-between">
    <h1 class="text-2xl font-bold">Meals</h1>
    <a href="{{ route('meals.create') }}" class="rounded bg-orange-600 px-3 py-2 text-white">Add meal</a>
</div>
<div class="mb-4 flex flex-wrap gap-2">
    <select id="mood" class="rounded border bg-white p-2">
        <option value="">All moods</option>
        @foreach ($moods as $mood)
            <option value="{{ $mood->id }}">{{ $mood->name }}</option>
        @endforeach
    </select>
    <input id="search" placeholder="Search meals..." class="flex-1 rounded border bg-white p-2">
</div>
<p id="status" class="mb-2" aria-live="polite"></p>
<div id="cards" class="grid gap-4 sm:grid-cols-2 md:grid-cols-3">@include('meals._cards')</div>

<script>
const base = @json(route('meals.index'));
const cards = document.getElementById('cards');
const status = document.getElementById('status');
let latest = 0;

async function load(url, append = false) {
    const id = ++latest;
    status.textContent = 'Loading...';
    try {
        const response = await fetch(url);
        if (!response.ok) throw new Error();
        const html = await response.text();
        if (id !== latest) return;
        if (append) {
            cards.querySelector('[data-next]')?.remove();
            cards.insertAdjacentHTML('beforeend', html);
        } else {
            cards.innerHTML = html;
        }
        status.textContent = '';
    } catch {
        if (id === latest) status.textContent = 'Could not load meals. Try again.';
    }
}

function filter() {
    const params = new URLSearchParams({
        partial: 1,
        q: document.getElementById('search').value.trim(),
        mood: document.getElementById('mood').value,
    });
    load(base + '?' + params);
}

let timer;
document.getElementById('search').oninput = () => { clearTimeout(timer); timer = setTimeout(filter, 400); };
document.getElementById('mood').onchange = filter;
cards.onclick = (event) => {
    const next = event.target.dataset.next;
    if (!next) return;
    const url = new URL(next, location.href);
    url.searchParams.set('partial', 1);
    load(url, true);
};
</script>
@endsection
