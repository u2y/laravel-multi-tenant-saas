<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\TenantUser;

class AuthController extends Controller
{
    /**
     * Register Form
     */
    public function register($schema)
    {
        return view('tenant.register', compact('schema'));
    }

    /**
     * Register User
     */
    public function store(Request $request, $schema)
    {
        DB::statement("SET search_path TO \"$schema\", public");

        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        TenantUser::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('tenant.login', $schema)
            ->with('success', 'Registration Successful');
    }

    /**
     * Login Form
     */
    public function login($schema)
    {
        return view('tenant.login', compact('schema'));
    }

    /**
     * Login
     */
public function authenticate(Request $request, $schema)
{
    
    DB::statement("SET search_path TO \"$schema\", public");

    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);


    if (Auth::guard('tenant')->attempt($credentials)) {

        $request->session()->regenerate();

        return redirect()->route('tenant.dashboard', [
    'schema' => $schema
]);

    }


    return back()->withErrors([
        'email' => 'Invalid Credentials',
    ]);
}

    /**
     * Dashboard
     */
   public function dashboard($schema)
{
    
    DB::statement("SET search_path TO \"$schema\", public");

    $user = Auth::guard('tenant')->user();

    return view('tenant.dashboard', compact('schema','user'));
}

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::guard('tenant')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}