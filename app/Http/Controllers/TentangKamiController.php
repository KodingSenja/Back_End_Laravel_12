<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class TentangKamiController extends Controller
{
    public function tampil()
    {
        $users = User::all();
        // 
        return view ('tentang-kami',compact('users'));

    }

    public function tampilAPI ()
    {
        $users = User::all();
        return response()->json($users); 
    }
}
