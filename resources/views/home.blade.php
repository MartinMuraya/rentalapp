@extends('layouts.app')

@section('content')
<div class="relative bg-gray-50 min-h-screen">
    <!-- Hero Section -->
    <section class="bg-indigo-600 text-white py-20">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Find Your Perfect Rental Home</h1>
            <p class="text-lg md:text-xl mb-6">Easily connect with landlords, browse properties, and manage rentals all in one place.</p>
            <a href="{{ route('properties.index') }}" class="bg-white text-indigo-600 font-semibold px-6 py-3 rounded hover:bg-gray-100 transition">Browse Properties</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div class="bg-white shadow rounded-lg p-8 hover:shadow-lg transition">
                <h3 class="text-xl font-bold mb-2">Verified Landlords</h3>
                <p>We ensure that all landlords are verified for a safe renting experience.</p>
            </div>
            <div class="bg-white shadow rounded-lg p-8 hover:shadow-lg transition">
                <h3 class="text-xl font-bold mb-2">Easy Payments</h3>
                <p>Track and pay your rent securely through our integrated payment system.</p>
            </div>
            <div class="bg-white shadow rounded-lg p-8 hover:shadow-lg transition">
                <h3 class="text-xl font-bold mb-2">Manage Rentals</h3>
                <p>Keep all your rental agreements, documents, and tenant info in one place.</p>
            </div>
        </div>
    </section>
</div>
@endsection
