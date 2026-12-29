@extends('layouts.app')
@section('content')
<form method="POST" action="{{ route('login') }}" class="mx-auto max-w-sm space-y-3 rounded bg-white p-6 shadow">
    @csrf
    <h1 class="text-2xl font-bold">Login</h1>
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required class="w-full rounded border p-2">
    <input type="password" name="password" placeholder="Password" required class="w-full rounded border p-2">
    <button class="w-full rounded bg-orange-600 p-2 text-white">Login</button>
</form>
@endsection
