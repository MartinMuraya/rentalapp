<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Building;
use App\Models\Unit;
use App\Models\TenantProfile;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // Validate input
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'building_code' => ['required', 'string', 'exists:buildings,building_code'],
            'unit_number' => ['nullable', 'string'],
        ]);

        // Find building
        $building = Building::where('building_code', $request->building_code)->first();

        // Optional: find unit
        $unitId = null;
        if ($request->unit_number) {
            $unit = Unit::where('building_id', $building->id)
                        ->where('unit_number', $request->unit_number)
                        ->first();
            if ($unit) {
                $unitId = $unit->id;
            }
        }

        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Assign tenant role
        $user->assignRole('tenant');

        // Create tenant profile
        TenantProfile::create([
            'user_id' => $user->id,
            'building_id' => $building->id,
            'unit_id' => $unitId,
        ]);

        // Fire registered event and login
        event(new Registered($user));
        Auth::login($user);

        // Redirect to tenant dashboard
        return redirect()->route('tenant.dashboard');
    }
}
