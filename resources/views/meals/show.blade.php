@extends('layouts.app')
@section('content')
<article class="rounded bg-white p-6 shadow">
    <h1 class="text-2xl font-bold">{{ $meal->name }}</h1>
    <p class="text-gray-500">{{ $meal->mood->name }} {{ $meal->category }}</p>
    <h2 class="mt-4 font-bold">Ingredients</h2>
    <p class="whitespace-pre-line">{{ $meal->ingredients ?: 'Not added' }}</p>
    <h2 class="mt-4 font-bold">Instructions</h2>
    <p class="whitespace-pre-line">{{ $meal->instructions ?: 'Not added' }}</p>
    <a href="{{ route('meals.index') }}" class="mt-4 inline-block text-orange-600">Back</a>
</article>
@endsection
