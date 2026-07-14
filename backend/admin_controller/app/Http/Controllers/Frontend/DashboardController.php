<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;

use App\enquiry_basket;
use App\enquiry_basket_details;
use App\country;
use App\client;

class DashboardController extends Controller
{
    public function index()
    {
        
        $country = country::all()->sortBy('id');
        
        $clients = client::where('id',Auth::guard('client')->user()->id)->first();
        
        $enquiryBasket = enquiry_basket_details::where('ebd_payment_type','=','Paid by PayPal')->orderBy('qn_number', 'DESC')->paginate(10);

        $enquiryBasketDetails = [];
        foreach ($enquiryBasket as $ebd) {
            $details = DB::table('enquiry_basket_details')
                ->join('enquiry_basket', 'enquiry_basket.qn_number', '=', 'enquiry_basket_details.qn_number')
                ->select(
                    'eb_pro_code','eb_pro_seo','eb_pro_name','eb_print_colours','eb_pro_qty','eb_pro_price','eb_decoration','eb_requiredby',
                    'eb_notes','enquiry_basket_details.qn_number','ebd_name','ebd_email','ebd_state','ebd_company','ebd_contact','ebd_address','ebd_cart','ebd_status',
                    'ebd_sub_tot','ebd_total','ebd_transaction_id','ebd_payment_status','ebd_payment_type'
                )->where('ebd_payment_type','=','Paid by PayPal')
                ->where('enquiry_basket_details.qn_number', $ebd->qn_number)
                ->orderBy('qn_number', 'DESC')
                ->paginate(10);
    
            $enquiryBasketDetails[$ebd->qn_number] = $details;
        }
    
        return view('dashboard', compact('enquiryBasket', 'enquiryBasketDetails','country','clients'));
        
    }
    
    public function PasswordChange(Request $request)
    {
        
        //dd($request->clientId);
        
        $token = $request->input('g-recaptcha-response');

        if(strlen($token)>0)
        {
            $user = Client::where('email', $request->clientId)->first();

            if (!$user) {
                return redirect()->back()->with('error', 'User not found.');
            }
            
            if (!Hash::check($request->old_password, $user->password)) {
                return redirect()->back()->with('error', 'The old password is incorrect.');
            }
            
            $user->update([
                'password' => Hash::make($request->new_password)
            ]);
            
            // Clear the user's session to ensure the new password takes effect
            Auth::guard('client')->logout();
        
            return redirect()->route('Home')->with('message','Password is Successfully changed.');
            
        }else{
            return redirect()->back()->with('message','Please make sure your not a robot');
        }

        // return redirect()->route('home')->with('success', 'Password changed successfully.');
    }
}
