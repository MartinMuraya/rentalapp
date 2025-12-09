@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-8">

    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Admin Dashboard</h1>
            <p class="text-gray-600">Welcome, {{ auth()->user()->name }}</p>
        </div>

        <div class="mt-4 md:mt-0">
            <a href="{{ route('admin.landlord.create') }}"
               class="bg-blue-600 text-blue px-4 py-2 rounded hover:bg-blue-700 transition">
                + Add New Landlord
            </a>
        </div>
    </div>

    <!-- Users Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($users as $user)
            <div 
                class="bg-white shadow rounded-lg p-6 transition transform hover:shadow-lg hover:scale-[1.02] cursor-pointer"
                onclick="window.location='{{ route('admin.user.show', $user->id) }}'">

                <!-- Inner wrapper to ensure pointer shows on all inner content -->
                <div class="cursor-pointer">
                    <!-- User Name -->
                    <h2 class="text-xl font-semibold text-gray-800 mb-1">
                        {{ $user->name }}
                    </h2>

                    <!-- User Email -->
                    <p class="text-gray-600 mb-2">{{ $user->email }}</p>

                    <!-- Roles -->
                    <p class="mt-2 text-sm text-gray-500">
                        Roles: {{ $user->roles->pluck('name')->join(', ') }}
                    </p>
                </div>

                <!-- Edit/Delete buttons -->
                <div class="mt-4 flex flex-wrap gap-2" onclick="event.stopPropagation();">
                    <a href="{{ route('admin.user.edit', $user->id) }}"
                       class="bg-yellow-500 text-blue px-3 py-1 rounded hover:bg-yellow-600 transition text-sm">
                        Edit
                    </a>

                    <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="bg-red-500 text-blue px-3 py-1 rounded hover:bg-red-600 transition text-sm"
                                onclick="event.stopPropagation(); return confirm('Are you sure you want to delete this user?')">
                            Delete
                        </button>
                    </form>
                </div>

            </div>
        @endforeach
    </div>
</div>
@endsection
