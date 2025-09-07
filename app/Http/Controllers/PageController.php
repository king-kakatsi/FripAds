<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
     public function login()
    {
        return view('login');

    }

    /**
     * Displays the the registration page
     *
     */
    public function register(Request $request)
    {
        if (Auth::check()){
            return redirect()->route('home');
        } else {
            return view('register');
        }

    }



}
