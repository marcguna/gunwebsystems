<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

use App\client;


class ClientLoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest:client', ['except' => ['logout']]);
    }


    public function showLogin()
    {
        return view('client_login');
    }

    public function login(Request $request)
    {

        //dd($request->password);

        // Retrieve the user record by email
        $user = client::where('email', $request->email)->first();

        Log::info('Login attempt:', [
            'email' => $request->email,
            'entered_org_password' => $request->password,
            'entered_password' => Hash::make($request->password),
            'hashed_password' => $user->password,
        ]);


        if(Auth::guard('client')->attempt(['email'=>$request->email,'password'=>$request->password],$request->remember))
        {
          return redirect('/')->withMessage('Successfully Logged In');
        }else{
            return redirect(route('Client_Login'))->with('Error');
        }

        return redirect()->back()->withInput($request->only('email'));
    }

    public function logout()
    {
        Auth::guard('client')->logout();
        return redirect(route('Client_Login'));
    }

}
