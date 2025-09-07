<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;

class MailController extends Controller
{
    function notice(){
            // Mail::to('gastbryy2@gmail.com')->send(new MyEmail("Test name"));
        return view('mail.verification');
    }
    function verify(){
        // return view('Hey verify');
    }
    function resend(){
        // return view('Hey resend');
    }
}
