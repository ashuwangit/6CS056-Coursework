@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-bold">Hello, {{ auth()->user()->name }}</h1>
<p class="mt-2">What should you eat today?</p>
@endsection
