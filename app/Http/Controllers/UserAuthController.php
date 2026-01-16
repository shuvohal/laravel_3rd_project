<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\UserRegistrationMail;


class UserAuthController
{
     public function showForm()
    {
        $categories =Category::orderBy('id','desc')->where('status',1)->get();
        return view('frontend.home.auth.login-register', compact('categories'));
    }
     public function userRegister(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'phone'    => 'required|string|max:20', // DB NOT NULL
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,   // MUST
            'password' => Hash::make($request->password),
        ]);

        // ✅ Send registration mail
          Mail::to($user->email)->send(new UserRegistrationMail($user));

        // Auto login after registration
        Auth::login($user);

        return redirect('/user/login-register')
            ->with('success', 'Registration completed successfully.');
    }

    /* =========================
       USER LOGIN
    ==========================*/
    public function userLogin(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();

            return redirect('/')
                ->with('success', 'Login successful.');
        }

        return back()
            ->with('error', 'Invalid email or password.');
    }


   
}
