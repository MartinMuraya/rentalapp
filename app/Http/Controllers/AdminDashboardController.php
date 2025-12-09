<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminDashboardController extends Controller
{
    /**
     * Only authenticated admins can access this controller.
     */
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    /**
     * Display the admin dashboard with all users and their roles.
     */
    public function index()
    {
        $users = User::with('roles')->get();
        return view('admin.dashboard', compact('users'));
    }

    /**
     * Show the form to create a new landlord.
     */
    public function createLandlord()
    {
        return view('admin.create-landlord');
    }

    /**
     * Store a newly created landlord in the database.
     */
    public function storeLandlord(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Assign the "landlord" role
        $user->assignRole('landlord');

        return redirect()->route('admin.dashboard')
                         ->with('success', 'Landlord created successfully!');
    }

    // Show user details
    public function showUser(User $user)
    {
        return view('admin.user-show', compact('user'));
    }

    // Edit user
    public function editUser(User $user)
    {
        $roles = Role::all(); // All roles to select
        return view('admin.user-edit', compact('user', 'roles'));
    }

    // Update user (single-role)
    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|string|exists:roles,name', // single role
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // Remove old roles and assign the new role
        $user->syncRoles([$request->role]);

        return redirect()->route('admin.dashboard')
                         ->with('success', 'User updated successfully!');
    }

    // Delete user
    public function destroyUser(User $user)
    {
        $user->delete();
        return redirect()->route('admin.dashboard')
                         ->with('success', 'User deleted successfully!');
    }
}
