@extends('layouts.app')

@section('content')

<h1 class="text-2xl mb-4">Members</h1>

<table class="w-full bg-white shadow">
    <tr class="bg-gray-200">
        <th>Name</th>
        <th>Email</th>
        <th>Status</th>
    </tr>

    @foreach($members as $member)
    <tr class="border">
        <td class="p-2">{{ $member->name }}</td>
        <td>{{ $member->email }}</td>
        <td>{{ $member->status }}</td>
    </tr>
    @endforeach

</table>

@endsection