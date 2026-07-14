<?php

namespace App\Http\Controllers\Frontend;


use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;

use App\cart;
use App\quick_quote_request;
use App\Mail\quickQuoteMail;
use App\Mail\sendEnquiryMail;
use App\Mail\sendOrderMail;

use App\product;
use App\quantity_break;
use App\enquiry_basket;
use App\enquiry_basket_details;
use App\quote_number;
use App\sysmaster;
use App\client;


class CartController extends Controller
{

    public function showCartDetails()
    {
        $cart = DB::table('cart')
                ->join('product','prod_product_code','=','cart_product_code')
                ->select('product.prod_product_code','product.product_name','prod_supplier_code','prod_seo_title','product.prod_image1','product.pro_ref_code','cart.id as cartId','cart.cart_product_qty','cart.cart_decoration')
                ->where('cart_session_id','=',session()->get('custom_session_key_11'))->where('cart_buy_now','=','1')
                ->get();

        $clients = client::where('clie_flag','!=','0')->get();

        $cartCount = DB::table('cart')
            ->select(DB::raw('count(DISTINCT(cart_product_code)) as total'))
            ->where('cart_session_id','=',session()->get('custom_session_key_11'))->where('cart_buy_now','=','1')->first();

        $buttonValidation = sysmaster::where('sysm_def_id','button_login')->first();
        $referencecode = sysmaster::where('sysm_def_id','reference_code_show')->first();
        $productcode = sysmaster::where('sysm_def_id','product_code_show')->first();

        if($buttonValidation->sysm_value=="on")
        {
            if(isset(Auth::guard('client')->user()->clie_fname) || isset(Auth::user()->user_name)!='')
                return view('cart')->with(['cartView'=>$cart,'cart'=>$cartCount,'clients'=>$clients,'ref_code_show'=>$referencecode->sysm_value,'pro_code_show'=>$productcode->sysm_value]);
            else
                return view('client_login');
        }else{
            return view('cart')->with(['cartView'=>$cart,'cart'=>$cartCount,'clients'=>$clients]);
        }
    }

    public function showBuyNowCartDetails()
    {
        $BuyNow = DB::table('cart')
                ->join('product','prod_product_code','=','cart_product_code')
                ->select('product.prod_product_code','product.product_name','prod_supplier_code','prod_seo_title','product.prod_image1','cart.id as cartId','cart.cart_product_qty','cart.cart_product_price','cart.cart_decoration')
                ->where('cart_session_id','=',session()->get('custom_session_key_11'))->where('cart_buy_now','=','2')
                ->get();

        $BuyNowCount = DB::table('cart')
            ->select(DB::raw('count(DISTINCT(cart_product_code)) as total'))
            ->where('cart_session_id','=',session()->get('custom_session_key_11'))->where('cart_buy_now','=','2')->first();

        $clients = client::where('clie_flag','!=','0')->get();

        $buttonValidation = sysmaster::where('sysm_def_id','button_login')->first();

        if($buttonValidation->sysm_value=="on")
        {
            if(isset(Auth::guard('client')->user()->clie_fname) || isset(Auth::user()->user_name)!='')
                return view('buynow')->with(['BuyNowView'=>$BuyNow,'BuyNowCount'=>$BuyNowCount,'clients'=>$clients]);
            else
                return view('client_login');
        }else
        {
            return view('buynow')->with(['BuyNowView'=>$BuyNow,'BuyNowCount'=>$BuyNowCount,'clients'=>$clients]);
        }
    }

    public function destroyCart($id)
    {
        //dd($id);

        cart::destroy($id);

        $cart = DB::table('cart')
            ->join('product','prod_product_code','=','cart_product_code')
            ->select('product.prod_product_code','product.product_name','prod_supplier_code','prod_seo_title','product.prod_image1','cart.id as cartId','cart.cart_product_qty')
            ->where('cart_session_id','=',session()->get('custom_session_key_11'))
            ->get();

        // Disconnect to close idle connection early
        DB::disconnect();

        return redirect()->back()->with(['cartView'=>$cart])->with('message','Successfully Removed from the cart');
    }

    public function quickQuoteEmail(Request $request, quick_quote_request $quick_quote_request)
    {
        $data = array(
            'qqr_client'=> $request->QuickQuote_FullName,
            'qqr_client_email'=> $request->QuickQuote_Email,
            'qqr_pro_code'=> $request->proCode,
            'qqr_pro_seo'=> $request->proSeo,
            'qqr_pro_name'=> $request->proName,
            'qqr_qty'=> $request->QuickQuote_Quantity,
            'qqr_print_color'=> $request->QuickQuote_PrintColours,
            'qqr_company'=> $request->QuickQuote_Company,
            'qqr_state'=> $request->QuickQuote_State,
            'qqr_contact'=> $request->QuickQuote_TelNumber,
        );

        $token = $request->input('g-recaptcha-response');

       if(strlen($token)>0)
       {
           quick_quote_request::insert($data);

           $quickQuoteemail = sysmaster::where('sysm_val_type','Quick_Enquiry_Email')->where('sysm_def_id','to')->first();

           $quickQuote = sysmaster::where('sysm_val_type','Quick_Enquiry_Email')->where('sysm_def_id','Cc')->first();
           $quickQuoteBcc = sysmaster::where('sysm_val_type','Quick_Enquiry_Email')->where('sysm_def_id','Bcc')->first();

           $array = explode(",", $quickQuoteBcc->sysm_value);

           if($quickQuote->sysm_value!=null && $quickQuoteBcc->sysm_value!=null)
           {
               Mail::to($quickQuoteemail->sysm_value)->cc([$quickQuote->sysm_value,$request->QuickQuote_Email])->bcc($array)->send(new quickQuoteMail($data));
           }elseif($quickQuote->sysm_value!=null && $quickQuoteBcc->sysm_value==null){
               Mail::to($quickQuoteemail->sysm_value)->cc([$quickQuote->sysm_value,$request->QuickQuote_Email])->send(new quickQuoteMail($data));
           }else{
               Mail::to($quickQuoteemail->sysm_value)->cc($request->QuickQuote_Email)->send(new quickQuoteMail($data));
           }

        // Disconnect to close idle connection early
        DB::disconnect();

           return redirect()->route('ProductDetail',$request->proSeo)->with('message','Thank you: Quote Request Successfully Sent');
       }else{

           // Disconnect to close idle connection early
        DB::disconnect();

           return redirect()->route('ProductDetail',$request->proSeo)->with('message','Please make sure your not a robot');
       }
    }


    public function enquiryCartDetail(Request $request)
    {
            $quNumber = DB::table('quote_number')->select('qn_number')->first();

            $cart = DB::table('cart')
                ->join('product','prod_product_code','=','cart_product_code')
                ->select('product.prod_product_code','product.product_name','prod_supplier_code','prod_seo_title','product.prod_image1','cart.id as cartId','cart.cart_product_qty','cart.cart_decoration')
                ->where('cart_session_id','=',session()->get('custom_session_key_11'))->where('cart_buy_now','=','1')
                ->get();

        $token = $request->input('g-recaptcha-response');

        if (strlen($token) > 0)
        {

            foreach ($cart as $key => $ebl) {

                    DB::table('enquiry_basket')->insert(array(
                        'qn_number' => $quNumber->qn_number,
                        'eb_pro_code' => $ebl->prod_product_code,
                        'eb_pro_seo' => $ebl->prod_seo_title,
                        'eb_pro_name' => $ebl->product_name,
                        'eb_print_colours' => $request->printColours[$key],
                        'eb_pro_qty' => $request->prodQty[$key],
                        'eb_decoration' =>  $ebl->cart_decoration,
                        'eb_requiredby' => $request->RequiredBy[$key],
                        'eb_notes' => $request->RequiredNotes[$key],
                    ));

                }



                if ($request->file('new_logo')!="") {
                        $imageName = $this->upload($request);
                    }else{
                        $imageName = "";
                    }

                $insertDate2 = array(
                    'qn_number' => $quNumber->qn_number,
                    'ebd_name' => $request->contact_name,
                    'ebd_email' => $request->email,
                    'ebd_state' => $request->state,
                    'ebd_company' => $request->companyName,
                    'ebd_contact' => $request->contact_num,
                    'ebd_address' => $request->address,
                    'ebd_new_logo' => $imageName,
                    'ebd_cart' => date('Y-m-d'),
                );

                enquiry_basket_details::insert($insertDate2);

                $updateNumber = $quNumber->qn_number + 1;

                quote_number::where('qn_number', $quNumber->qn_number)->update([
                    'qn_number' => $updateNumber,
                ]);


                $mailData = array(
                    'EnNumber' => $quNumber->qn_number,
                    'ebd_name' => $request->contact_name,
                    'ebd_email' => $request->email,
                );


                $quickQuoteemail = sysmaster::where('sysm_val_type', 'Enquiry_Basket_Email')->where('sysm_def_id', 'to')->first();

                $quickQuote = sysmaster::where('sysm_val_type', 'Enquiry_Basket_Email')->where('sysm_def_id', 'Cc')->first();

                $quickQuoteBcc = sysmaster::where('sysm_val_type', 'Enquiry_Basket_Email')->where('sysm_def_id', 'Bcc')->first();

                $array = explode(",", $quickQuoteBcc->sysm_value);

                if ($quickQuote->sysm_value!=null && $quickQuoteBcc->sysm_value!=null) {
                    Mail::to($quickQuoteemail->sysm_value)->cc([$quickQuote->sysm_value, $request->email])->bcc($array)->send(new sendEnquiryMail($mailData));
                }elseif($quickQuote->sysm_value!=null && $quickQuoteBcc->sysm_value==null){
                    Mail::to($quickQuoteemail->sysm_value)->cc([$quickQuote->sysm_value, $request->email])->send(new sendEnquiryMail($mailData));
                } else {
                    Mail::to($quickQuoteemail->sysm_value)->cc($request->email)->send(new sendEnquiryMail($mailData));
                }

                cart::where('cart_session_id', '=', session()->get('custom_session_key_11'))->delete();

                // Disconnect to close idle connection early
                DB::disconnect();

                return redirect()->back()->with(['cartView' => $cart, 'message' => 'Thank you for your enquiry. A member of our team will be in touch shortly']);

        }else{

            // Disconnect to close idle connection early
            DB::disconnect();

            return redirect()->back()->with(['cartView' => $cart, 'message' => 'Please make sure your not a robot']);
        }
    }

    public function BuyNowCartDetail(Request $request)
    {
            $quNumber = DB::table('quote_number')->select('qn_number')->first();

            $cart = DB::table('cart')
                ->join('product','prod_product_code','=','cart_product_code')
                ->select('product.prod_product_code','product.product_name','prod_supplier_code','prod_seo_title','product.prod_image1','cart.id as cartId','cart.cart_product_qty','cart.cart_decoration')
                ->where('cart_session_id','=',session()->get('custom_session_key_11'))->where('cart_buy_now','=','2')
                ->get();

        $token = $request->input('g-recaptcha-response');

        // if (strlen($token) > 0)
        // {

            foreach ($cart as $key => $ebl) {

                    DB::table('enquiry_basket')->insert(array(
                        'qn_number' => $quNumber->qn_number,
                        'eb_pro_code' => $ebl->prod_product_code,
                        'eb_pro_seo' => $ebl->prod_seo_title,
                        'eb_pro_name' => $ebl->product_name,
                        'eb_print_colours' => $request->printColours[$key],
                        'eb_pro_qty' => $request->prodQty[$key],
                        'eb_pro_price' => $request->prodPrice[$key],
                        'eb_decoration' => $ebl->cart_decoration,
                        'eb_requiredby' => $request->RequiredBy[$key],
                        'eb_notes' => $request->RequiredNotes[$key],
                    ));

                }

                if ($request->file('new_logo')!="") {
                        $imageName = $this->BuyNowupload($request);
                    }else{
                        $imageName = "";
                    }

                $insertDate2 = array(
                    'qn_number' => $quNumber->qn_number,
                    'ebd_name' => $request->contact_name,
                    'ebd_email' => $request->email,
                    'ebd_state' => $request->state,
                    'ebd_company' => $request->companyName,
                    'ebd_contact' => $request->contact_num,
                    'ebd_address' => $request->address,
                    'ebd_sub_tot' => $request->subTot,
                    'ebd_total' => $request->gTotal,
                    'ebd_transaction_id' => $request->paymentId,
                    'ebd_payment_status' => $request->paymentStatus,
                    'ebd_payment_type' => $request->paymentMode,
                    'ebd_new_logo' => $imageName,
                    'ebd_cart' => date('Y-m-d'),
                );

                enquiry_basket_details::insert($insertDate2);

                $updateNumber = $quNumber->qn_number + 1;

                quote_number::where('qn_number', $quNumber->qn_number)->update([
                    'qn_number' => $updateNumber,
                ]);


                $mailData = array(
                    'EnNumber' => $quNumber->qn_number,
                    'ebd_name' => $request->contact_name,
                    'ebd_email' => $request->email,
                );


                $quickQuoteemail = sysmaster::where('sysm_val_type', 'Enquiry_Basket_Email')->where('sysm_def_id', 'to')->first();

                $quickQuote = sysmaster::where('sysm_val_type', 'Enquiry_Basket_Email')->where('sysm_def_id', 'Cc')->first();

                if ($quickQuote->sysm_value!=null) {
                    Mail::to($quickQuoteemail->sysm_value)->cc([$quickQuote->sysm_value, $request->email])->send(new sendOrderMail($mailData));
                } else {
                    Mail::to($quickQuoteemail->sysm_value)->cc($request->email)->send(new sendOrderMail($mailData));
                }

                cart::where('cart_session_id', '=', session()->get('custom_session_key_11'))->delete();

                // Disconnect to close idle connection early
                DB::disconnect();

                return redirect()->back()->with(['cartView' => $cart, 'message' => 'Thank you for your enquiry. A member of our team will be in touch shortly']);
                //return response()->json(['message' => 'Thank you for your enquiry. A member of our team will be in touch shortly']);

        // }else{
        //     //return redirect()->back()->with(['cartView' => $cart, 'message' => 'Please make sure your not a robot']);

        //     return response()->json(['message' => 'Please make sure your not a robot']);
        // }
    }

    function getClient(request $request)
    {
          $client = client::where('id',$request->clientId)->first();

          return json_encode($client);
    }

    function upload(request $request)
    {
        $image = $request->file('new_logo');
        $new_name = rand() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path("new_logo_enquiry"), $new_name);
        return $new_name;
    }

    function BuyNowupload(request $request)
    {
        $image = $request->file('new_logo');
        $new_name = rand() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path("new_logo_enquiry"), $new_name);
        return $new_name;
    }

}
