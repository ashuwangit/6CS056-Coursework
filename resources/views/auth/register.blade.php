@extends('layouts.app')
@section('content')
<form method="POST" action="{{ route('register') }}" class="mx-auto max-w-sm space-y-3 rounded bg-white p-6 shadow">
    @csrf
    <h1 class="text-2xl font-bold">Register</h1>
    <input name="name" value="{{ old('name') }}" placeholder="Name" required class="w-full rounded border p-2">
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required class="w-full rounded border p-2">
    <input type="password" name="password" placeholder="Password (8+ characters)" required class="w-full rounded border p-2">
    <input type="password" name="password_confirmation" placeholder="Confirm password" required class="w-full rounded border p-2">
    <button class="w-full rounded bg-orange-600 p-2 text-white">Create account</button>
</form>
@endsection
