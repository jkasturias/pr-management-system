<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SectionUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a paginated list of users
     */
    public function index()
    {
        $users = User::paginate(10);
        return view('users.index', compact('users'));
    }

    /**
     * Show the form to create a new user
     */
    public function create()
    {
        $roles = ['requester', 'checker', 'approver', 'receiver', 'admin', 'superadmin'];
        $branches = ['Head Office', 'Makati', 'VLD', 'Warehouse', 'Batangas', 'Bacolod', 'Cabuyao', 'Cebu', 'CDO', 'Davao', 'Iloilo'];
        $sections = ['IT', 'HR', 'Admin', 'Purchasing', 'Shipping', 'Trucking', 'Dispatch', 'Safety', 'SPD', 'MHO'];
        $departments = ['HR & GA', 'ACCOUNTING & FINANCE', 'FORWARDING', 'SAFETY', 'SHIPPING', 'TRUCKING', 'MHO', 'SPD'];

        return view('users.create', compact('roles', 'branches', 'sections', 'departments'));
    }

    /**
     * Store a newly created user
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'role' => 'required|string',
            'branch' => 'required|string',
            'sections' => 'required|array|min:1',
            'sections.*' => 'string',
            'department' => 'required|string',
        ]);

        // Generate temporary password
        $tempPassword = Str::random(12);

        // Create user
        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($tempPassword),
            'role' => $request->role,
            'branch' => $request->branch,
            'section' => $request->sections[0], // primary section
            'department' => $request->department,
            'temp_password' => true,
        ]);

        // Assign sections
        foreach ($request->sections as $section) {
            SectionUser::create([
                'user_id' => $user->id,
                'section' => $section,
            ]);
        }

        return redirect()->route('users.index')
            ->with('success', "User created successfully.");
    }

    /**
     * Show the form to edit an existing user
     */
    public function edit(User $user)
    {
        $roles = ['requester', 'checker', 'approver', 'receiver', 'admin', 'superadmin'];
        $branches = ['Head Office', 'Makati', 'VLD', 'Warehouse', 'Batangas', 'Bacolod', 'Cabuyao', 'Cebu', 'CDO', 'Davao', 'Iloilo'];
        $sections = ['IT', 'HR', 'Admin', 'Purchasing', 'Shipping', 'Trucking', 'Dispatch', 'Safety', 'SPD', 'MHO'];
        $selectedSections = $user->sectionUsers()->pluck('section')->toArray();
        $departments = ['HR & GA', 'ACCOUNTING & FINANCE', 'FORWARDING', 'SAFETY', 'SHIPPING', 'TRUCKING', 'MHO', 'SPD'];

        return view('users.edit', compact('user', 'roles', 'branches', 'sections', 'selectedSections', 'departments'));
    }

    /**
     * Update an existing user
     */
   public function update(Request $request, User $user)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'username' => 'required|string|max:255|unique:users,username,' . $user->id,
        'role' => 'required|string',
        'branch' => 'required|string',
        'sections' => 'required|array|min:1',
        'sections.*' => 'string',
        'password' => 'nullable|string|min:8',
        'department' => 'required|string',
    ]);

    // Update basic info (exclude 'section')
    $user->update([
        'name' => $request->name,
        'username' => $request->username,
        'role' => $request->role,
        'branch' => $request->branch,
        'department' => $request->department,
    ]);

    // Update password if provided
    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
        $user->temp_password = true; // force change after login
        $user->save();
        $tempPassword = $request->password;
    } else {
        $tempPassword = null;
    }

    // Update sections
    $user->sectionUsers()->delete();
    foreach ($request->sections as $section) {
        SectionUser::create([
            'user_id' => $user->id,
            'section' => $section,
        ]);
    }

    $message = 'User updated successfully.';

    return redirect()->route('users.index')->with('success', $message);
}
    /**
     * Delete a user
     */
    public function destroy(User $user)
    {
        $user->sectionUsers()->delete();
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }

    /**
     * Show change password form for users with temporary password
     */
   public function showChangeForm()
{
    return view('auth.passwords.change-password');
}

/**
 * Update password after login
 */
public function updatePassword(Request $request)
{
    $request->validate([
        'password' => ['required', 'confirmed', 'min:8'],
    ]);

    $user = Auth::user();
    $user->password = Hash::make($request->password);
    $user->temp_password = false;
    $user->save();

    Auth::logout(); // <---- IMPORTANT: force user to log out

    return redirect()->route('login')->with('success', 'Please relogin. Thank you.');
}


}