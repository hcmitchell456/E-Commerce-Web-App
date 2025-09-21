<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class LoginController extends Controller
{
    protected $userModel;

    public function __construct(User $userModel)
    {
        $this->userModel = $userModel;
    }

    // shows the login form
    public function showLoginForm()
    {
        return view('login');
    }

    // handles user login
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = $this->userModel->findByCredentials(
            $request->username,
            $request->password
        );

        if ($user) {
            session(['user_id' => $user->id]); 
            return redirect()->route('products.index')->with('success', 'Login successful!');
        } else {
            return redirect()->route('login')->withErrors(['login' => 'Invalid username or password.']);
        }
    }

    // shows the registration form
    public function showRegistrationForm()
    {
        return view('register');
    }

    // handles user registration
    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|unique:users,username',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $this->userModel->create([
            'username' => $request->username,
            'password' => $request->password,
        ]);

        return redirect()->route('login')->with('success', 'Account created successfully! Please log in.');
    }
}