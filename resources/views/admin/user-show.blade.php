@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-4">User Details</h1>

    <div class="bg-white shadow rounded-lg p-6">
        <p><strong>Name:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Roles:</strong> {{ $user->roles->pluck('name')->join(', ') }}</p>
    </div>

    <a href="{{ route('admin.dashboard') }}"
       class="mt-4 inline-block bg-gray-600 text-blue px-4 py-2 rounded hover:bg-gray-700 transition">
        Back to Dashboard
    </a>
</div>
@endsection
