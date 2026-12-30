@extends('layouts.app')
@section('content')
<h1 class="mb-4 text-2xl font-bold">Admin panel</h1>

<section class="mb-6 rounded bg-white p-4 shadow">
    <h2 class="mb-3 text-xl font-bold">Moods</h2>
    <form method="POST" action="{{ route('admin.moods.store') }}" class="mb-3 flex gap-2">
        @csrf
        <input name="name" placeholder="New mood" required maxlength="50" class="flex-1 rounded border p-2">
        <button class="rounded bg-orange-600 px-4 text-white">Add</button>
    </form>
    @foreach ($moods as $mood)
        <div class="flex flex-wrap items-center gap-2 border-t py-2">
            <form method="POST" action="{{ route('admin.moods.update', $mood) }}" class="flex gap-2">
                @csrf
                @method('PUT')
                <input name="name" value="{{ $mood->name }}" required maxlength="50" class="rounded border p-1">
                <button class="text-orange-600">Save</button>
            </form>
            <span class="flex-1 text-sm text-gray-500">{{ $mood->meals_count }} meal(s)</span>
            <form method="POST" action="{{ route('admin.moods.destroy', $mood) }}" onsubmit="return confirm('Delete this mood?')">
                @csrf
                @method('DELETE')
                <button class="text-red-600">Delete</button>
            </form>
        </div>
    @endforeach
</section>

<section class="rounded bg-white p-4 shadow">
    <h2 class="mb-3 text-xl font-bold">Users</h2>
    @foreach ($users as $user)
        <div class="flex flex-wrap justify-between gap-2 border-t py-2">
            <p class="break-all">{{ $user->name }} ({{ $user->email }}) · {{ $user->role }} · {{ $user->meals_count }} meal(s)</p>
            @if ($user->id !== auth()->id())
                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user with their meals and ratings?')">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-600">Delete</button>
                </form>
            @endif
        </div>
    @endforeach
</section>
@endsection
