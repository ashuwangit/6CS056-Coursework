@extends('layouts.app')
@section('content')
<h1 class="mb-3 text-2xl font-bold">Discover meals</h1>
<div class="flex flex-wrap gap-2">
    <select id="mood" class="rounded border bg-white p-2">
        @foreach ($moods as $mood)
            <option value="{{ $mood->id }}">{{ $mood->name }}</option>
        @endforeach
    </select>
    <input id="search" placeholder="Search meals..." class="flex-1 rounded border bg-white p-2">
    <button id="surprise" class="rounded bg-orange-600 px-4 py-2 text-white">Surprise me</button>
</div>
<p id="status" class="my-3" aria-live="polite"></p>
<div id="results" class="grid gap-4 sm:grid-cols-2 md:grid-cols-3"></div>
<p id="recent" class="mt-6 text-sm text-gray-500"></p>

<script>
const urls = @json(['random' => route('discover.random'), 'search' => route('discover.search'), 'save' => route('discover.save')]);
const token = document.querySelector('meta[name="csrf-token"]').content;
const $ = (id) => document.getElementById(id);

// Local Storage: remember the last mood and recent suggestions
function load(key, fallback) {
    try { return JSON.parse(localStorage.getItem(key)) ?? fallback; } catch { return fallback; }
}
function store(key, value) {
    try { localStorage.setItem(key, JSON.stringify(value)); } catch {}
}
$('mood').value = load('mood', $('mood').value);
$('mood').onchange = () => store('mood', $('mood').value);

function showRecent() {
    const names = load('recent', []);
    $('recent').textContent = names.length ? 'Recent suggestions: ' + names.join(', ') : '';
}

function element(tag, text, classes) {
    const el = document.createElement(tag);
    el.textContent = text;
    el.className = classes;
    return el;
}

async function request(url, options = {}) {
    const response = await fetch(url, { ...options, headers: { Accept: 'application/json', 'X-CSRF-TOKEN': token, ...options.headers } });
    const data = await response.json().catch(() => ({}));
    if (!response.ok) throw new Error(data.message || 'Something went wrong.');
    return data;
}

function render(meals) {
    $('results').replaceChildren(...meals.map((meal) => {
        const card = element('article', '', 'rounded bg-white p-4 shadow');
        const image = element('img', '', 'mb-2 h-40 w-full rounded object-cover');
        image.src = meal.image_url;
        image.alt = meal.name;
        const details = element('details', '', 'my-2 text-sm');
        details.append(element('summary', 'Recipe', 'cursor-pointer'), element('p', meal.ingredients + '\n\n' + meal.instructions, 'whitespace-pre-line'));
        const button = element('button', 'Save meal', 'rounded bg-orange-600 px-3 py-1 text-white');
        button.onclick = () => save(meal, button);
        card.append(image, element('h2', meal.name, 'font-bold'), element('p', meal.category || '', 'text-sm text-gray-500'), details, button);
        return card;
    }));
}

let latest = 0;
async function show(url) {
    const id = ++latest;
    $('status').textContent = 'Loading...';
    try {
        const { meals } = await request(url);
        if (id !== latest) return null;
        render(meals);
        $('status').textContent = meals.length ? '' : 'No meals found.';
        return meals;
    } catch (error) {
        if (id === latest) $('status').textContent = error.message;
        return null;
    }
}

async function save(meal, button) {
    button.disabled = true;
    try {
        const data = await request(urls.save, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ api_meal_id: meal.api_meal_id, mood_id: $('mood').value }),
        });
        $('status').textContent = data.message;
        button.textContent = 'Saved';
    } catch (error) {
        $('status').textContent = error.message;
        button.disabled = false;
    }
}

$('surprise').onclick = async () => {
    const meals = await show(urls.random);
    if (!meals?.length) return;
    store('recent', [meals[0].name, ...load('recent', [])].slice(0, 5));
    showRecent();
    navigator.vibrate?.(100); // Vibration API, ignored if unsupported
};

let timer;
$('search').oninput = () => {
    clearTimeout(timer);
    const q = $('search').value.trim();
    if (q.length < 2) return;
    timer = setTimeout(() => show(urls.search + '?q=' + encodeURIComponent(q)), 400);
};

showRecent();
</script>
@endsection
