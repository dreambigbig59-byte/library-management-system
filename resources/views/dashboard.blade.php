@extends('layouts.app')

@section('content')
<div class="grid grid-cols-4 gap-4">

    <div class="bg-white p-4 shadow rounded">
        <h2 class="text-xl">Books</h2>
        <p class="text-2xl font-bold">{{ $books }}</p>
    </div>

    <div class="bg-white p-4 shadow rounded">
        <h2 class="text-xl">Members</h2>
        <p class="text-2xl font-bold">{{ $members }}</p>
    </div>

    <div class="bg-white p-4 shadow rounded">
        <h2 class="text-xl">Issued</h2>
        <p class="text-2xl font-bold">{{ $issued }}</p>
    </div>

    <div class="bg-white p-4 shadow rounded">
        <h2 class="text-xl">Overdue</h2>
        <p class="text-2xl font-bold">{{ $overdue }}</p>
    </div>

</div>
@endsection