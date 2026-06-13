<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\User;

Route::middleware('auth:api')->group(function(){
    // Retrieve certain users' information by ids (internal id, nickname, details fields)
    Route::post('/users/info', function(Request $request){
        $ids = $request->input('ids', []);
        $user = $request->user();

        $rows = User::whereIn('id', $ids)->get()->map(function($u) use ($user){
            if($user->untrusted){
                return ['id' => $u->id, 'nickname' => $u->nickname];
            }
            return [
                'id' => $u->id,
                'nickname' => $u->nickname,
                'real_name' => $u->real_name,
                'bio' => $u->bio,
                'contact' => $u->contact,
                'note' => $u->note,
            ];
        });
        return response()->json($rows);
    });

    // Active users list
    Route::get('/users/active', function(Request $request){
        $user = $request->user();
        if($user->untrusted){
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $rows = User::where('banned', false)->get()->map(function($u){
            return ['id' => $u->id, 'nickname' => $u->nickname, 'real_name' => $u->real_name];
        });
        return response()->json($rows);
    });
});
