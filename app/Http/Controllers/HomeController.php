<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }
}




namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail; // مهم جداً
use App\Http\Controllers\Controller;

class TestController extends Controller
{
    public function testSendEmail()
    {
        $email = 'example@domain.com'; // البريد للتجربة
        $code = rand(100000, 999999); // رمز 6 أرقام

        Mail::raw("رمز التحقق الخاص بك هو: $code", function($message) use ($email) {
            $message->to($email)
                    ->subject('رمز التحقق من Laravel');
        });

        return "تم إرسال الرمز إلى $email";
    }
}
