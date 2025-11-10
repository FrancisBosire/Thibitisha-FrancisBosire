<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')
                 ->paginate(env('PAGINATION_COUNT', 10));

    return view('users.index', compact('users'));
    }
    
    public function create()
    {
        $roles = Role::all();
        return view('users.create', compact('roles'));
    }
    public function store(StoreUserRequest $request)
    {
        $user = new User();
        $user->name = $request->get('name');
        $user->email = $request->get('email');
        $user->role_id = $request->get('role_id');
        $user->password = Hash::make(env('USER_DEFAULT_PASSWORD', 'th1bit1sha')); // Default password
        $user->save();

        return redirect()->route('users.index')->with('success', 'User Added successfully.');
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        return view('users.edit', compact('user', 'roles'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $user->name = $request->get('name');
        $user->email = $request->get('email');
        $user->role_id = $request->get('role_id');
        $user->save();

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {

        $user->delete();
        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }

    public function resetPassword(User $user)
    {
        $user->password = Hash::make(env('USER_DEFAULT_PASSWORD', 'th1bit1sha')); // Reset to default password
        $user->save();
        //@TODO:Notify user via email about password reset
        return redirect()->route('users.index')
            ->with('success', 'User Password Reset Succesfully');

        return redirect()->route('users.index')->with('success', 'Password reset successfully.');
    }
    public function login()
    {
        return view('auth.login');
    }
    public function authenticate(Request $request)
    {
        //validate 
     $request->validate([
         'email' => 'required|email',
         'password' => 'required'
     ]);
         //get credentials  
        $credentials = $request->only('email', 'password');
        
        //try login
        if (Auth::attempt($credentials)) {
            //redirect to intended page
            return redirect()->intended('/users');
        } else {
            //back to login with error message
            return redirect()->route('login')->withErrors(['General' => 'Wrong email and/or password']);
        }
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
