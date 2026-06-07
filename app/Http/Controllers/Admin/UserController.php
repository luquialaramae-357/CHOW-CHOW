<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use App\Helpers\LogHelper;

class UserController extends Controller
{
    // Show all users
    public function index()
    {
        $users = Customer::orderBy('created_at', 'desc')->get();
        return view('admin.users.index', compact('users'));
    }

    // Show single user details
    public function show($id)
    {
        $user = Customer::with('orders.items.dish')->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    // Edit user form
    public function edit($id)
    {
        $user = Customer::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    // Update user info
public function update(Request $request, $id)
{
    $user = Customer::findOrFail($id);

    // Store which user we’re editing (so modal can reopen if validation fails)
    $request->merge(['editing_user_id' => $id]);

    // ✅ Validate and store in $validated
    $validated = $request->validate([
        'username' => ['required', 'string', 'max:255'],
        'f_name' => ['required', 'regex:/^[A-Za-z]+$/'],
        'l_name' => ['required', 'regex:/^[A-Za-z]+$/'],
        'email' => ['required', 'email', 'regex:/^[A-Za-z0-9._%+-]+@gmail\.com$/i'],
        'phone' => ['nullable', 'regex:/^09\d{9}$/'],
        'address' => ['required', 'string', 'max:255'],
        'status' => ['required', 'in:0,1'],
    ], [
        'username.required' => 'The username field is required.',
        'f_name.required' => 'The first name field is required.',
        'l_name.required' => 'The last name field is required.',
        'email.required' => 'The email field is required.',
        'address.required' => 'The address field is required.',
        'f_name.regex' => 'First name must only contain letters without spaces or symbols.',
        'l_name.regex' => 'Last name must only contain letters without spaces or symbols.',
        'email.regex' => 'Email must end with @gmail.com only.',
        'phone.regex' => 'Phone must start with 09 and contain 11 digits.',
    ]);

    // ✅ Perform update using validated data
    $user->update($validated);

    // ✅ Log the change
    LogHelper::add(
        'User Updated',
        "Updated user details for {$user->f_name} {$user->l_name}. Username: {$user->username}; Email: {$user->email}; Phone: {$user->phone}; Address: {$user->address}"
    );

    // ✅ Redirect back with success message
    return redirect()
        ->route('admin.users.index')
        ->with('success', 'User updated successfully!');
}




    // Delete user
    public function destroy($id)
    {
        $user = Customer::findOrFail($id);

        // Log before deleting
        LogHelper::add(
            'Deleted User',
            'Admin deleted user: ' . $user->username . ' (' . $user->email . ')'
        );

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }
}
