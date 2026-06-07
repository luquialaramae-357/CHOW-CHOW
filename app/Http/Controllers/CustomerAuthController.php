<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Customer;
use Illuminate\Support\Facades\Hash;
use App\Helpers\LogHelper;


class CustomerAuthController extends Controller
{
    // Show login
    public function showLogin()
{
    return view('customer.home.login');
}
    //Show signup
public function showSignup()
{
    return view('customer.home.signup');
}
    // Login
public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    // Find user by email
    $customer = Customer::where('email', $request->email)->first();

    // Check if user exists
    if (!$customer) {
        return back()
            ->withErrors(['email' => 'The provided credentials do not match our records.'], 'login')
            ->with('show_signup', false);
    }

    // ✅ Check if account is inactive
    if ($customer->status !== 'active') {
        return back()
            ->withErrors(['email' => 'Your account is inactive. Please contact the administrator.'], 'login')
            ->with('show_signup', false);
    }

    // ✅ Attempt login with both credentials + status
    if (Auth::guard('customer')->attempt([
        'email' => $request->email,
        'password' => $request->password,
        'status' => 'active', // 👈 forces active users only
    ])) {
        $request->session()->regenerate();

        $user = Auth::guard('customer')->user();

        // Merge session cart
        $sessionCart = session()->get('cart', []);
        foreach ($sessionCart as $dishId => $item) {
            $cartItem = \App\Models\CartItem::firstOrNew([
                'u_id' => $user->u_id,
                'product_id' => $dishId,
            ]);
            $cartItem->quantity += $item['quantity'];
            $cartItem->save();
        }
        session()->forget('cart');

        \App\Helpers\LogHelper::add('Customer Login', 'Customer logged in.');

        return redirect()->intended(route('customer.home'));
    }

    return back()
        ->withErrors(['email' => 'The provided credentials do not match our records.'], 'login')
        ->with('show_signup', false);
}


// Signup
public function signup(Request $request)
{
    $validator = \Validator::make($request->all(), [
        'username'   => ['required', 'string', 'max:255', 'unique:users,username'],
        'firstname'  => ['required', 'regex:/^[A-Za-z]+$/'],
        'lastname'   => ['required', 'regex:/^[A-Za-z]+$/'],
        'email'      => ['required', 'email', 'regex:/^[A-Za-z0-9._%+-]+@gmail\.com$/i', 'unique:users,email'],
        'phone'      => ['required', 'regex:/^09\d{9}$/'],
        'password'   => ['required', 'confirmed', 'min:6'],
        'address'    => ['required', 'string', 'max:500'],
    ], [
        'username.required' => 'The username field is required.',
        'username.unique' => 'This username is already taken.',
        'firstname.required' => 'The first name field is required.',
        'firstname.regex' => 'First name must only contain letters without spaces or symbols.',
        'lastname.required' => 'The last name field is required.',
        'lastname.regex' => 'Last name must only contain letters without spaces or symbols.',
        'email.required' => 'The email field is required.',
        'email.email' => 'Enter a valid email address.',
        'email.regex' => 'Email must end with @gmail.com only.',
        'email.unique' => 'This email is already registered.',
        'phone.required' => 'The phone number is required.',
        'phone.regex' => 'Phone must start with 09 and contain 11 digits.',
        'password.required' => 'Password is required.',
        'password.confirmed' => 'Passwords do not match.',
        'password.min' => 'Password must be at least 6 characters.',
        'address.required' => 'The address field is required.',
    ]);

    if ($validator->fails()) {
        return back()
            ->withErrors($validator, 'signup')
            ->with('show_signup', true)
            ->withInput();
    }

    // Create the customer after validation passes
    $customer = Customer::create([
        'username'  => $request->username,
        'f_name'    => $request->firstname,
        'l_name'    => $request->lastname,
        'email'     => $request->email,
        'phone'     => $request->phone,
        'password'  => Hash::make($request->password),
        'address'   => $request->address,
    ]);

    Auth::guard('customer')->login($customer);

    \App\Helpers\LogHelper::add('Customer Registration', 'Customer registered a new account.');

    return redirect()->route('customer.home');
}


    // Logout
    public function logout(Request $request)
    {
        $user = Auth::guard('customer')->user();
        //Log logout actipon
        if ($user) {
        \App\Helpers\LogHelper::add('Customer Logout', 'Customer logged out.');
        }
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    
        return redirect()->route('customer.home.login');
    }

    // View Profile
    public function profile()
    {
        $user = auth('customer')->user();
        $orders = $user ? $user->orders : [];

        return view('customer.home.profile', compact('user', 'orders'));
    }



// Update Profile 
public function updateProfile(Request $request)
{
    $user = Auth::guard('customer')->user();

    $request->validate([
        'username' => [
            'required',
            'string',
            'max:255',
            'unique:users,username,' . $user->u_id . ',u_id',
            'regex:/^[A-Za-z0-9_]+$/', // only letters, numbers, underscores
        ],
        'f_name' => [
            'required',
            'regex:/^[A-Za-z]+$/', // letters only, no spaces/special chars
            'max:255',
        ],
        'l_name' => [
            'required',
            'regex:/^[A-Za-z]+$/', // letters only, no spaces/special chars
            'max:255',
        ],
        'email' => [
            'required',
            'email',
            'max:255',
            'unique:users,email,' . $user->u_id . ',u_id',
            'regex:/^[a-zA-Z0-9._%+-]+@gmail\.com$/', // only @gmail.com allowed
        ],
        'phone' => [
            'required',
            'regex:/^09\d{9}$/', // Philippine format (09XXXXXXXXX)
        ],
        'address' => 'required|string|max:500',
    ], [
        // Custom error messages
        'f_name.regex' => 'First name must contain letters only and no spaces.',
        'l_name.regex' => 'Last name must contain letters only and no spaces.',
        'email.regex' => 'Email must end with @gmail.com only.',
        'phone.regex' => 'Phone number must be in the format 09XXXXXXXXX.',
        'username.regex' => 'Username can only contain letters, numbers, and underscores.',
    ]);

    // Capture old values before updating
    $oldData = [
        'username' => $user->username,
        'f_name'   => $user->f_name,
        'l_name'   => $user->l_name,
        'email'    => $user->email,
        'phone'    => $user->phone,
        'address'  => $user->address,
    ];

    // Update with new values
    $user->update([
        'username' => $request->username,
        'f_name'   => $request->f_name,
        'l_name'   => $request->l_name,
        'email'    => $request->email,
        'phone'    => $request->phone,
        'address'  => $request->address,
    ]);

    // Log changes
    $fieldLabels = [
        'username' => 'Username',
        'f_name'   => 'Firstname',
        'l_name'   => 'Lastname',
        'email'    => 'Email',
        'phone'    => 'Phone',
        'address'  => 'Address',
    ];

    $changes = [];
    foreach ($oldData as $key => $oldValue) {
        $newValue = $request->$key;
        if ($oldValue !== $newValue) {
            $label = $fieldLabels[$key] ?? ucfirst($key);
            $changes[] = "$label changed from '$oldValue' to '$newValue'";
        }
    }

    $description = count($changes) ? implode('; ', $changes) : 'No changes made.';

    \App\Helpers\LogHelper::add('Profile Update', $description);

    return response()->json([
        'success' => true,
        'message' => 'Profile updated successfully.'
    ]);
}




}
