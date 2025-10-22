<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    
    public function index()
    {
        return view('user.index');
    }


    public function register(Request $request)
    {
        $user = new User;

        $request->validate([
            'name' => 'required',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required',
            'role' => 'required',
            'image' => 'nullable|image|max:2048',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = $request->role;
        $image = $request->image;

        if ($image) {
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('images'), $imageName);
            $user->image = $imageName;
        }

        $user->save();

        return redirect()->route('login');
        


    }


    public function login()
    {
        return view('user.login');
    }



    // public function loginprocess(Request $request)
    // {

    //     $credential = $request->validate([
    //         'email' => 'required|email',
    //         'password' => 'required',
    //     ]);

    //     if (Auth::attempt($credential)) {
    //         return redirect()->route('dashboard');
    //     }
        

    // }

    public function loginprocess(Request $req)
{
    $req->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    if (Auth::attempt(['email' => $req->email, 'password' => $req->password])) {
        $user = Auth::user();

        if ($user->role == 'admin') {
            return redirect()->route('admindashboard');
        } elseif ($user->role == 'user') {
            return redirect()->route('dashboard');
        } else {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Invalid role');
        }
    } else {
        return redirect()->back()->with('error', 'Invalid credentials');
    }
}



    public function dashboard()
    {
        return view('user.dashboard');

    }


    public function admindashboard()
    {
        return view('admin.admindashboard');

    }



    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');

    }




}
