@extends('layouts.mainFronend')

@section('content')

<!-- CSS alertiry js -->
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css"/>
<!-- Default theme -->
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/default.min.css"/>


    @if($BuyNowCount->total!='0')
        @php $heading = "display:inline-table"; @endphp
    @else
        @php $heading = "display:none"; @endphp
    @endif


<style>
 @media (max-width: 680px){
    div#cart_partial {
    overflow-x: scroll !important;
}
}


</style>

    @section('seo')

        <title>Order Cart | {{$Site_Settings->site_name}}</title>
        <meta name="description" content="">
        <meta name="og:description" property="og:description" content="">
        <meta name="og:title" property="og:title" content="Order Cart | {{$Site_Settings->site_name}}">
    
        <meta name="keywords" content="">
        <meta name="robots" content="index, follow">
        
        <link rel="canonical" href="{!! request()->url() !!}">

    @endsection

    <div class="master-wrapper-content">
        <div class="ajax-loading-block-window" style="display: none">
            <div class="loading-image">
            </div>
        </div>
        <div class="master-column-wrapper">

            <div class="box-body">
                @if(session()->has('message'))
                    <div class="alert alert-success alert-dismissible col-md-6" style="background-color: #ffffff;border: 0;">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        {{ session()->get('message') }}
                    </div>
                @endif
            </div>
            
            @php
            if(isset(Auth::user()->user_name)!='')
            {
               $style = "display:none";
               $clie = "display:block";
            
            }else{
               $style = "display:block";
               $clie = "display:none";
            }
            @endphp

            <div class="center-1">
                
                <div id="clie_dropdown" class="inputs" style="{{$clie}}">
                    <label for="Email">Select Client</label>
                    <select class="email" id="clie_id" name="clie_id">
                        <option>Select your client</option>
                        @foreach($clients as $cli)
                            <option value="{{$cli->id}}">{{$cli->clie_fname}} {{$cli->clie_lname}}</option>
                        @endforeach
                    </select>
                </div>
                
                <div id="enquiryBasket" class="page shopping-cart-page" style="{{$style}}">
                    <div class="page-title">
                        <h1>Order Cart</h1>
                    </div>
                    <div class="page-body">
                        <div class="order-summary-content">
                            <form action="{{route('SaveBuyNowCart')}}" method="post" id="buyNow_form" enctype="multipart/form-data">
                                <input type="hidden" id="token" name="_token" value="{{ csrf_token() }}">
                                <div id="cart_partial">
                                    <div class="table-wrapper">
                                        <table class="cart default footable-loaded footable" style="{{$heading}}">
                                            <colgroup>
                                                <col width="1">
                                                <col width="1">
                                                <col width="1">
                                                <col>
                                                <col width="1">
                                                <col width="1">
                                                <col width="1">
                                            </colgroup>
                                            <thead>
                                            <tr class="cart-header-row">
                                                <th class="footable-first-column">
                                                    <span class="item-count">#</span>
                                                </th>
                                                <th class="remove-from-cart">
                                                    Remove
                                                </th>
                                                <th class="product-picture"></th>
                                                <th class="product">
                                                    Product(s)
                                                </th>
                                                 <th class="quantity">
                                                    No. of print colours
                                                </th>
                                                <th class="subtotal">
                                                    Required by
                                                </th>
                                                <th class="subtotal footable-last-column">
                                                    Notes
                                                </th>
                                                <th class="quantity">
                                                    Qty.
                                                </th>
                                                <th class="quantity">
                                                    Price.
                                                </th>
                                                
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @php $total = 0; @endphp    
                                            @foreach($BuyNowView as $BuyNowDetail)
                                                @php
                                                    $proNAme = explode('/',$BuyNowDetail->prod_image1);
                                                @endphp
                                                <tr class="cart-item-row">
                                                    <td class="footable-first-column"><span class="footable-toggle"></span><span class="item-count">{{$loop->iteration}}</span></td>
                                                    <td class="remove-from-cart">
                                                        <label class="td-title">Remove:</label>
                                                        <a href="javascript:void(0)" title="click for delete" onclick="$('#CartDeleteForm{{$BuyNowDetail->cartId}}').submit()" style="color: red;font-weight: bold;">X</a>
                                                    </td>
                                                    <td class="product-picture" style=" width: 10%; ">
                                                        <a href="">
                                                            @if(file_exists("public/".$BuyNowDetail->prod_image1))
                                                                <img alt="{{$BuyNowDetail->product_name}}" src="{{asset("public/".$BuyNowDetail->prod_image1)}}" title="{{$BuyNowDetail->product_name}}" itemprop="image" style=" width: 100%; "/>
                                                            @else
                                                                <img alt="{{$BuyNowDetail->product_name}}" src="{{asset('https://www.mypromosearch.com.au/vcquotesystem/resources/product_images/'.$BuyNowDetail->prod_supplier_code.'/'.$proNAme[3])}}" title="{{$BuyNowDetail->product_name}}" itemprop="image" style=" width: 100%; "/>
                                                            @endif
                                                        </a>
                                                    </td>
                                                    <td class="product">
                                                        <a href="" class="product-name">{{$BuyNowDetail->prod_product_code}}</br>{{$BuyNowDetail->product_name}}</a>
                                                    </td>
                                                    
                                                    <td class="printColours">
                                                        <input id="printColours" name="printColours[]" type="text">
                                                    </td>
                                                    <td class="subtotal">
                                                        <input id="RequiredBy" name="RequiredBy[]" type="text">
                                                    </td>
                                                    <td class="subtotal footable-last-column">
                                                        <textarea cols="20" id="RequiredNotes" name="RequiredNotes[]" rows="2"></textarea>
                                                    </td>
                                                    <td class="quantity">
                                                        <label class="td-title">Qty.:</label>
                                                        <input class="qty-input" id="prodQty" name="prodQty[]" type="text" value="{{$BuyNowDetail->cart_product_qty}}" required>
                                                    </td>
                                                    <td class="quantity">
                                                        <label class="td-title">Price.:</label>
                                                        <input type="hidden" name="prodPrice[]" id="prodPrice" value="{{$BuyNowDetail->cart_product_price}}">
                                                        <p>{{$BuyNowDetail->cart_product_price}}</p>
                                                    </td>
                                                </tr>
                                                 <tr class="cart-item-row">
                                                     <td class="product" colspan="9">
                                                        <a href="" class="product-name">{!! $BuyNowDetail->cart_decoration !!}</a>
                                                    </td>
                                                </tr>
                                                @php $total += $BuyNowDetail->cart_product_price; @endphp
                                            @endforeach
                                             <tr class="cart-item-row">
                                                 <input type="hidden" name="subTot" id="subTot" value="{{$total}}">
                                                 <td colspan="8" style=" text-align: right; ">Sub Total:</td>
                                                 <td>{{$total}}</td>
                                             </tr>
                                             <tr class="cart-item-row">
                                                 <input type="hidden" name="gTotal" id="gTotal" value="{{$total}}">
                                                 <td colspan="8" style=" text-align: right; ">Total:</td>
                                                 <td>{{$total}}</td>
                                             </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                
                                @auth('client')

                                <div class="page email-a-friend-page">
                                    <div class="fieldset">
                                        <div class="form-fields">
                                            <div class="inputs">
                                                <label for="">Company Name</label>
                                                <input id="companyName" name="companyName" placeholder="Company Name" type="text" value="{{ Auth::guard('client')->user()->clie_company }}" required>
                                            </div>
                                            <div class="inputs">
                                                <label for="">Email</label>
                                                <input id="email" name="email" placeholder="Email" type="text" value="{{ Auth::guard('client')->user()->email }}" required>
                                            </div>
                                            <div class="inputs">
                                                <label for="">State</label>
                                                <input  id="state" name="state" placeholder="State" type="text" value="{{ Auth::guard('client')->user()->clie_state }}" required>
                                            </div>
                                            <div class="inputs">
                                                <label for="">Contact Name</label>
                                                <input id="contact_name" name="contact_name" placeholder="Contact Name" type="text" value="{{ Auth::guard('client')->user()->clie_fname }} {{ Auth::guard('client')->user()->clie_lname }}" required>
                                            </div>
                                            <div class="inputs">
                                                <label for="">Tel Number</label>
                                                <input id="contact_num" name="contact_num" placeholder="Tel Number" type="text" value="{{ Auth::guard('client')->user()->clie_telephone }}" required>
                                            </div>
                                            <div class="inputs">
                                                <label for="">Address</label>
                                                <textarea cols="20" id="address" name="address" placeholder="Address" rows="2" required>{{ Auth::guard('client')->user()->clie_address1 }}</textarea>
                                            </div>
                                            <div class="inputs">
                                                <label for="" style="margin-right: -35px;margin-bottom: 15px;margin-top: 15px;">Optional Artwork upload (Note: Vectorized PDF,</br>EPS & AI Formats Preferred. 2MB maximum)</label>
                                                <input type="file" name="new_logo" id="new_logo" style="margin-left: 437px;margin-bottom: 15px;">
                                            </div>
                                            <div class="g-recaptcha" id="g-recaptcha" data-sitekey="6LdempQaAAAAAEhd4WIgxViWJHwHn98Q-mdaP4ZO" style=" margin: auto; display: table; "></div></br></br></br>
                                            
                                            <div id="paypal-button-container" style="text-align:center;width:15px;margin:0 500px;"></div>
                                            
                                        </div>
                                    </div>
                                    
                                    <input id="paymentId" name="paymentId" placeholder="Payment ID" type="hidden" value="" required>
                                    <input id="paymentStatus" name="paymentStatus" placeholder="Payment Status" type="hidden" value="" required>
                                    <input id="paymentMode" name="paymentMode" placeholder="Payment Mode" type="hidden" value="" required>
                                    
                                </div>
                                
                                @else
                                
                                <div class="page email-a-friend-page">
                                    <div class="fieldset">
                                        <div class="form-fields">
                                            <div class="inputs">
                                                <label for="">Company Name</label>
                                                <input id="companyName" name="companyName" placeholder="Company Name" type="text" value="" required>
                                            </div>
                                            <div class="inputs">
                                                <label for="">Email</label>
                                                <input id="email" name="email" placeholder="Email" type="text" value="" required>
                                            </div>
                                            <div class="inputs">
                                                <label for="">State</label>
                                                <input  id="state" name="state" placeholder="State" type="text" value="" required>
                                            </div>
                                            <div class="inputs">
                                                <label for="">Contact Name</label>
                                                <input id="contact_name" name="contact_name" placeholder="Contact Name" type="text" value="" required>
                                            </div>
                                            <div class="inputs">
                                                <label for="">Tel Number</label>
                                                <input id="contact_num" name="contact_num" placeholder="Tel Number" type="text" value="" required>
                                            </div>
                                            <div class="inputs">
                                                <label for="">Address</label>
                                                <textarea cols="20" id="address" name="address" placeholder="Address" rows="2" required></textarea>
                                            </div>
                                            <div class="inputs">
                                                <label for="" style="margin-right: -35px;margin-bottom: 15px;margin-top: 15px;">Optional Artwork upload (Note: Vectorized PDF,</br>EPS & AI Formats Preferred. 2MB maximum)</label>
                                                <input type="file" name="new_logo" id="new_logo" style="margin-left: 437px;margin-bottom: 15px;">
                                            </div>
                                            <div class="g-recaptcha" id="g-recaptcha" data-sitekey="6LdempQaAAAAAEhd4WIgxViWJHwHn98Q-mdaP4ZO" style=" margin: auto; display: table; "></div></br></br></br>
                                            
                                            <div id="paypal-button-container" style="text-align:center;width:15px;margin:0 500px;"></div>
                                            
                                        </div>
                                    </div>
                                    
                                    <input id="paymentId" name="paymentId" placeholder="Payment ID" type="hidden" value="" required>
                                    <input id="paymentStatus" name="paymentStatus" placeholder="Payment Status" type="hidden" value="" required>
                                    <input id="paymentMode" name="paymentMode" placeholder="Payment Mode" type="hidden" value="" required>
                                    
                                </div>
                                
                                @endauth
                                
                            </form>
                            @foreach($BuyNowView as $BuyNowDetail)
                                <form onsubmit="confirm('Sure Are You Want To Delete?')" action="{{route('DeleteCart',$BuyNowDetail->cartId)}}" method="POST" id="CartDeleteForm{{$BuyNowDetail->cartId}}">
                                    @method('DELETE')
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                </form>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- JavaScript alertiry js-->
    <script src="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>
    
    <!-- JavaScript alertiry js-->
    <script src="https://www.paypal.com/sdk/js?client-id=ARIya8a3f75-PuCt4XInoVXedCQDOpJRVbyXa384wznPbUPOcbmg_AJboo3-N-wsGRzv9pogzhrvMwKo&disable-funding=credit,card"></script>
    
    <script>
        paypal.Buttons({
            
            style: {
                            layout: 'horizontal',
                            size: 'small',
                            color:  'blue',
                            label:  'pay',
                            height: 40,
                            tagline: 'false'
                        },
                        
          createOrder: function(data, actions) {
                // This function sets up the details of the transaction, including the amount and line item details.
                return actions.order.create({
                  purchase_units: [{
                    amount: {
                      value: '0.01'
                    }
                  }]
                });
              },
          onApprove: function(data, actions) {
            // This function captures the funds from the transaction.
            return actions.order.capture().then(function(details) {
                // console.log(details);
                // console.log(details.purchase_units[0].payments.captures[0].id);
                // This function shows a transaction success message to your buyer.
                
                document.getElementById("paymentId").value = details.purchase_units[0].payments.captures[0].id;
                document.getElementById("paymentStatus").value = details.status;
                document.getElementById("paymentMode").value = "Paid by PayPal";
                
                $('#buyNow_form').submit();
                return true;
                
            });
          }
           
        }).render('#paypal-button-container');
        //$('#buttons-container').prop("disabled",true);
        //This function displays payment buttons on your web page.
    </script>
    
    <script>
         $(document).ready(function() {       
            $('#new_logo').bind('change', function() {
                var a=(this.files[0].size);
                var t= (a / 1024 / 1024);
                
                if(a > 2000000) {
                    
                    alertify.alert('Large File', "You uploaded file size is "+ parseFloat(t).toFixed(2) +"MB Please upload less than 2MB");
                    $('#new_logo').val('');
                };
            });
        });
    </script>
    
    <script>
        $("#prodQty").on("keyup", function () {               
          if ($(this).val() == 0) {
          $(this).val(null);                                     
          }                
        });
    </script>
    
    <script>
        $("#clie_id").change(function(){
            var selected = $('#clie_id option:selected').val();
            $.ajax({
                url:"{{route('getClientDetails')}}",
                type:"GET",
                data:{'clientId':selected},
                format:"json",
                success: function (data) {
                    document.getElementById("clie_dropdown").style.display = "none";
                    document.getElementById("enquiryBasket").style.display = "block";
                    var x = JSON.parse(data);
                    console.log(data);
                    $('#companyName').val(x["clie_company"]);
                    $('#email').val(x["email"]);
                    $('#state').val(x["clie_state"]);
                    $('#contact_name').val(x["clie_fname"] + " " + x["clie_lname"]);
                    $('#contact_num').val(x["clie_telephone"]);
                    $('#address').val(x["clie_address1"] + "\n" + x["clie_address2"] + "\n" + x["clie_city"] + "\n" + x["clie_state"] + "\n" + x["clie_postcode"]);
                }
            });          
        });
    </script>

@endsection
