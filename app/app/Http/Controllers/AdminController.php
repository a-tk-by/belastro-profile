<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    protected function ensureOwnerOrAdmin(){
        $me = Auth::user();
        if(!$me || !$me->isAdmin()){
            abort(403);
        }
    }

    public function index(){
        $this->ensureOwnerOrAdmin();
        $users = User::orderBy('id','desc')->get();
        return view('admin.users', compact('users'));
    }

    public function promote($id){
        $this->ensureOwnerOrAdmin();
        $me = Auth::user();
        $u = User::findOrFail($id);
        if($me->id === $u->id) return back();
        $u->role = 'admin';
        $u->save();
        return back();
    }

    public function demote($id){
        $this->ensureOwnerOrAdmin();
        $me = Auth::user();
        $u = User::findOrFail($id);
        if($me->id === $u->id) return back();
        $u->role = 'user';
        $u->save();
        return back();
    }

    public function ban($id){
        $this->ensureOwnerOrAdmin();
        $u = User::findOrFail($id);
        $u->banned = true;
        $u->save();
        return back();
    }

    public function unban($id){
        $this->ensureOwnerOrAdmin();
        $u = User::findOrFail($id);
        $u->banned = false;
        $u->save();
        return back();
    }

    public function resetPassword(Request $request, $id){
        $this->ensureOwnerOrAdmin();
        $u = User::findOrFail($id);
        $data = $request->validate(['password' => 'required|min:8']);
        $u->password = Hash::make($data['password']);
        $u->must_change_password = true;
        $u->save();
        return back()->with('status','Password reset');
    }
}
