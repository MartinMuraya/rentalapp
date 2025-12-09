@extends('layouts.app')

@section('content')
<h1>Create Landlord</h1>

@if(session('success'))
<p style="color: green">{{ session('success') }}</p>
@endif

<form action="{{ route('admin.landlord.store') }}" method="POST">
    @csrf
    <div>
        <label>Name:</label>
        <input type="text" name="name" value="{{ old('name') }}" required>
        @error('name') <span>{{ $message }}</span> @enderror
    </div>
    <div>
        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        @error('email') <span>{{ $message }}</span> @enderror
    </div>
    <div>
        <label>Password:</label>
        <input type="password" name="password" required>
        @error('password') <span>{{ $message }}</span> @enderror
    </div>
    <div>
        <label>Confirm Password:</label>
        <input type="password" name="password_confirmation" required>
    </div>
    <button type="submit">Create Landlord</button>
</form>
@endsection
