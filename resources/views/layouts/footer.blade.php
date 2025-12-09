<footer class="bg-gray-900 text-gray-300 mt-12">
    <div class="max-w-7xl mx-auto px-6 py-10 grid grid-cols-1 md:grid-cols-4 gap-8">
        <!-- Branding -->
        <div>
            <h2 class="text-white font-bold text-lg mb-2">RentalApp</h2>
            <p class="text-gray-400 text-sm">Your trusted platform to manage rentals efficiently.</p>
        </div>

        <!-- Quick Links -->
        <div>
            <h3 class="font-semibold mb-2">Quick Links</h3>
            <ul class="space-y-1">
                <li><a href="{{ route('home') }}" class="hover:text-white transition">Home</a></li>
                <li><a href="{{ route('properties.index') }}" class="hover:text-white transition">Properties</a></li>
                <li><a href="{{ route('landlords.index') }}" class="hover:text-white transition">Landlords</a></li>
                <li><a href="{{ route('tenants.index') }}" class="hover:text-white transition">Tenants</a></li>
            </ul>
        </div>

        <!-- Legal -->
        <div>
            <h3 class="font-semibold mb-2">Legal</h3>
            <ul class="space-y-1">
                <li><a href="{{ route('privacy') }}" class="hover:text-white transition">Privacy Policy</a></li>
                <li><a href="{{ route('terms') }}" class="hover:text-white transition">Terms of Service</a></li>
            </ul>
        </div>

        <!-- Social & Contact -->
        <div>
            <h3 class="font-semibold mb-2">Contact & Social</h3>
            <ul class="space-y-1">
                <li>Email: <a href="mailto:support@rentalapp.com" class="hover:text-white transition">support@rentalapp.com</a></li>
                <li class="flex space-x-2 mt-2">
                    <a href="#" class="hover:text-white transition">FB</a>
                    <a href="#" class="hover:text-white transition">TW</a>
                    <a href="#" class="hover:text-white transition">IN</a>
                </li>
            </ul>
        </div>
    </div>

    <div class="bg-gray-800 text-gray-500 text-center py-4 mt-6">
        &copy; {{ date('Y') }} RentalApp. All rights reserved.
    </div>
</footer>
