<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit(){
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request){
        $user = Auth::user();
        $data = $request->validate([
            'nickname' => 'nullable|unique:users,nickname,'.$user->id,
            'email' => 'required|email|unique:users,email,'.$user->id,
            'phone' => 'nullable|unique:users,phone,'.$user->id,
            'real_name' => 'nullable|string',
            'bio' => 'nullable|string',
            'contact' => 'nullable|string',
            'note' => 'nullable|string',
            'password' => 'nullable|min:8|confirmed'
        ]);

        $user->fill($data);
        if(!empty($data['password'])){
            $user->password = Hash::make($data['password']);
            $user->must_change_password = false;
        }
        $user->save();

        return redirect()->route('profile.edit')->with('status','Profile updated');
    }
}
