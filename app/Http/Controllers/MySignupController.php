<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


use Illuminate\Http\Request;

class MySignupController extends Controller
{

    public function index(){
        return view('notes.index');
    }
    public function create()
    {
        return view('signup'); 
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed|min:6',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        session()->put('user_id', $user->id); // ✅ User ID in session

    session()->flash('success', 'Signup successful!'); // ✅ Flash message

        Auth::login($user); 

        return redirect('/notes.index'); 
    }
}
