@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit User</h1>

    <form action="{{ route('admin.user.update', $user) }}" method="POST" class="bg-white shadow rounded-lg p-6">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 font-medium">Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                   class="w-full border-gray-300 rounded mt-1">
            @error('name')<span class="text-red-600">{{ $message }}</span>@enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}"
                   class="w-full border-gray-300 rounded mt-1">
            @error('email')<span class="text-red-600">{{ $message }}</span>@enderror
        </div>

         <!-- Role Dropdown -->
        <div class="mb-4">
            <label class="block text-gray-700 font-medium">Role</label>
            <select name="role" class="w-full border-gray-300 rounded mt-1">
                @foreach($roles as $role)
                    <option value="{{ $role->name }}"
                        {{ $user->roles->first()?->name === $role->name ? 'selected' : '' }}>
                        {{ ucfirst($role->name) }}
                    </option>
                @endforeach
            </select>
            @error('role')<span class="text-red-600">{{ $message }}</span>@enderror
        </div>
        

        <button type="submit"
                class="bg-blue-600 text-blue px-4 py-2 rounded hover:bg-blue-700 transition">
            Update User
        </button>
    </form>

    <a href="{{ route('admin.dashboard') }}"
       class="mt-4 inline-block bg-gray-600 text-blue px-4 py-2 rounded hover:bg-gray-700 transition">
        Back to Dashboard
    </a>
</div>
@endsection
