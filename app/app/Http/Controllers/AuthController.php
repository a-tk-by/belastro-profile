<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister(){
        return view('auth.register');
    }

    public function register(Request $request){
        $data = $request->validate([
            'email' => 'required|email|unique:users,email',
            'nickname' => 'nullable|unique:users,nickname',
            'phone' => 'nullable|unique:users,phone',
            'password' => 'required|min:8|confirmed'
        ]);

        // Let the User model generate a salt and hash the password
        $user = User::create([
            'email' => $data['email'],
            'nickname' => $data['nickname'] ?? null,
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'],
            'untrusted' => true,
        ]);

        Auth::login($user);
        return redirect()->route('profile.edit');
    }

    public function showLogin(){
        return view('auth.login');
    }

    public function login(Request $request){
        $credentials = $request->validate([
            'identifier' => 'required|string',
            'password' => 'required|string'
        ]);

        // Determine field
        $identifier = $credentials['identifier'];
        $field = filter_var($identifier, FILTER_VALIDATE_EMAIL) ? 'email' : (preg_match('/^[0-9+\- ]+$/', $identifier) ? 'phone' : 'nickname');

        $user = User::where($field, $identifier)->first();
        if (!$user) {
            return back()->withErrors(['identifier' => 'Invalid credentials']);
        }

        $entered = $credentials['password'];

        // If user has a legacy MD5 hash, check it first and migrate on success
        if (!empty($user->legacy_password)) {
            if (md5($entered) !== $user->legacy_password) {
                return back()->withErrors(['identifier' => 'Invalid credentials']);
            }

            // legacy password matched: re-hash with salt and clear legacy field
            if (empty($user->salt)) {
                // ensure model will generate salt on saving
                $user->salt = null;
            }
            $user->password = $entered; // model will hash using salt on saving
            $user->legacy_password = null;
            $user->save();
        } else {
            // normal modern hashed password verification
            if (!Hash::check($user->salt . $entered, $user->password)) {
                return back()->withErrors(['identifier' => 'Invalid credentials']);
            }
        }
        if($user->banned){
            return back()->withErrors(['identifier' => 'User is banned']);
        }

        Auth::login($user);

        if($user->must_change_password){
            return redirect()->route('profile.edit')->with('message','Please change your password.');
        }

        return redirect()->intended('/');
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        return redirect()->route('login');
    }
}
