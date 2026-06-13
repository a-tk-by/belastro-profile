<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OAuthController extends Controller
{
    // List active personal access tokens (Passport)
    public function tokens(){
        $user = Auth::user();
        if(method_exists($user, 'tokens')){
            $tokens = $user->tokens()->get();
            return view('oauth.tokens', compact('tokens'));
        }
        return view('oauth.tokens', ['tokens' => []]);
    }

    // Revoke token by id
    public function revoke(Request $request){
        $user = Auth::user();
        $id = $request->input('token_id');
        if(method_exists($user, 'tokens')){
            $token = $user->tokens()->where('id', $id)->first();
            if($token){
                $token->revoke();
            }
        }
        return back();
    }
}
