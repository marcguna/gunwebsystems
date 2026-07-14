<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\SentMessage;
use Illuminate\Support\Str;
use DB; 
use Carbon\Carbon; 

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use App\Mail\ResetPasswordLinkMail;

use App\sysmaster;
use App\client;

class ClientForgotPasswordController extends Controller
{
      /**
       * Write code on Method
       *
       * @return response()
       */

      public function showForgetPasswordForm()
      {
         return view('client_auth/forgetPassword');
      }

      /**
       * Write code on Method
       *
       * @return response()
       */

      public function submitForgetPasswordForm(Request $request)
      {
          $request->validate([
              'email' => 'required|email|exists:users',
          ]);

          $token = Str::random(64);

          DB::table('client_password_resets')->insert([
              'email' => $request->email, 
              'token' => $token, 
              'created_at' => Carbon::now()
            ]);
            
            $userName = DB::table('users')->select('user_name')->where('email','=',$request->email)->first();
            
            $data = array(
              'token'=>  $token,
              'Name'=>   $userName->user_name,
            );
            
            Mail::to($request->email)->send(new ResetPasswordLinkMail($data));

        //   Mail::send('client_auth.forgetPasswordEmail', ['token' => $token], function ($message) use ($request, $data) {
        //         $message->to($request->email);
        //         $message->subject('Reset Password');
        //         $message->send(new ResetPasswordLinkMail($data)); // Send the Mailable here
        //     });

          return back()->with('message', 'We have e-mailed your password reset link!');
      }

      /**
       * Write code on Method
       *
       * @return response()
       */

      public function showResetPasswordForm($token) 
      { 
         return view('client_auth/resetPassword', ['token' => $token]);
      }
      
      /**
       * Write code on Method
       *
       * @return response()
       */

      public function submitResetPasswordForm(Request $request)
      {
          
          //dd($request->token);
          
        //   $request->validate([
        //       'email' => 'required|email|exists:clients',
        //       'password' => 'required|string|min:6|confirmed',
        //       'confirm_password' => 'required'
        //   ]);
          
          $updatePassword = DB::table('client_password_resets')
                              ->where([
                                'email' => $request->email, 
                                'token' => $request->token
                              ])
                              ->first();
                            

          if(!$updatePassword){

              return back()->withInput()->with('error', 'Invalid token!');

          }

          $user = client::where('clie_id', $request->email)
                      ->update(['password' => Hash::make($request->password)]);

          DB::table('client_password_resets')->where(['email'=> $request->email])->delete();

          return redirect(route('Client_Login'))->with('message', 'Your password has been changed!');

      }
}
