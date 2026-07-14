

@extends('layouts.mainFronend')

@section('script')
    <script>
        function validate(){

            var a = document.getElementById("password").value;
            var b = document.getElementById("confirm_password").value;
            if (a!=b) {
                alert("Passwords do no match");
                return false;
            }
        }
    </script>
    
    
    <script>
        function passwordvalidate(){

            var a = document.getElementById("new_password").value;
            var b = document.getElementById("confirm_password").value;
            if (a!=b) {
                alert("Passwords do no match");
                return false;
            }
        }
    </script>
@endsection

@section('content')


<style>
@media (max-width: 680px){
    .footer {
    margin-top: 770px !important;
    }
}

.topic-block-body p {
    color: #565656;
    font-family: Montserrat, sans-serif;
    font-size: 17px;
}
.topic-block-body h5 {
    font-size: 17px !important;
}

#exTab1 .tab-content {
  color: black;
background-color: #fff;
padding: 5px 15px;
border: 1px solid #000;
box-shadow: 0 10px 30px 0px #000;
}

.nav-pills > li.active > a, .nav-pills > li.active > a:hover {
  color: #fff !important;
  background-color: #98c314 !important;
}

#exTab2 h3 {
  color : white;
  background-color: #428bca;
  padding : 5px 15px;
}

/* remove border radius for the tab */

#exTab1 .nav-pills > li > a {
  border-radius: 0;
  box-shadow: 0 0px 10px 0px #98c314 !important;
}

/* change border radius for the tab , apply corners on top*/

#exTab3 .nav-pills > li > a {
  border-radius: 4px 4px 0 0 ;
}

#exTab3 .tab-content {
  color : white;
  background-color: #428bca;
  padding : 5px 15px;
}

.table-dark {
  font-family: arial, sans-serif !important;
  border-collapse: collapse !important;
  width: 100% !important;
  font-size: 14px !important;
}

 .table-dark th {
  border: 1px solid #dddddd !important;
  text-align: center !important;
  padding: 8px !important;
  background-color: {{$Site_Settings->site_th_color}} !important;
  color: #fff !important;
  font-size: 11px !important;
}

.table-dark td{
    background-color: {{$Site_Settings->site_tb_color}} !important;
    color: #fff !important;
    text-align: center;
    font-weight: bold;
}

</style>

<style>
  .grid-container {
    display: grid;
    grid-template-columns: repeat(3, 1fr); /* Adjust the number of columns as needed */
    gap: 10px; /* Adjust the gap between cells as needed */
    border: 1px solid #ccc;
    padding: 10px;
  }

  .grid-item {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: center;
    font-size: 15px;
  }
</style>

@section('seo')
    <title>Client Dashboard | {{$Site_Settings->site_name}}</title>
    <meta name="description" content="">
    <meta name="og:description" property="og:description" content="">
    <meta name="og:title" property="og:title" content="Client Dashboard | {{$Site_Settings->site_name}}">

    <meta name="keywords" content="Contactus,call,message,email,number,contact,form">
    <meta name="robots" content="index, follow">
@endsection

    <div class="master-wrapper-content">
        <div class="master-column-wrapper">

            <div class="box-body">
                @if(session()->has('message'))
                    <div class="alert alert-success alert-dismissible col-md-6" style="background-color: #ffffff;border: 0;">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        {{ session()->get('message') }}
                    </div>
                @endif
                
                @if(session()->has('error'))
                    <div class="alert alert-success alert-dismissible col-md-6" style="background-color: #ffffff;border: 0;">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        {{ session()->get('error') }}
                    </div>
                @endif
            </div>

            <div class="center-1">
                <div class="page contact-page">
                    <div class="page-title">
                        <h1>Client Dashboard</h1>
                    </div>
                    <div class="topic-block">
                        <div class="topic-block-body">
                            
                        </div>
                    </div>

                    <div class="page-body">
                            <div id="exTab1" class="container">	
                            <ul  class="nav nav-pills">
                            			<li class="active">
                                    <a  href="#1a" data-toggle="tab">Enquiries</a>
                            			</li>
                            			<li><a href="#2a" data-toggle="tab">Account Detail</a>
                            			</li>
                            			<li><a href="#3a" data-toggle="tab">Update Password</a>
                            			</li>
                              		
                            		</ul>
                            
                        			<div class="tab-content clearfix">
                        			  <div class="tab-pane active" id="1a">
                                            <div class="grid-container">
                                                <div class="grid-item" style="background-color:#98c314;color: #fff;">Enquiry Number</div>
                                                <div class="grid-item" style="background-color:#98c314;color: #fff;">Status</div>
                                                <div class="grid-item" style="background-color:#98c314;color: #fff;">View</div>
                                            </div>
                                            <div class="grid-container">
                                                @foreach($enquiryBasket as $ebd)
                                                    <div class="grid-item">{{$ebd->qn_number}}</div>
                                                    <div class="grid-item">{{$ebd->ebd_status}}</div>
                                                    <div class="grid-item">
                                                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal{{$ebd->qn_number}}">View</button>
                                                    </div>
                                                    <!-- The Modal -->
                                                    <div class="modal" id="myModal{{$ebd->qn_number}}">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h4 class="modal-title">Enquiry Number {{$ebd->qn_number}}</h4>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <table class="table table-dark">
                                                                        <thead>
                                                                            <tr>
                                                                                <th>Item</th>
                                                                                <th>Product Code</th>
                                                                                <th>Product Name</th>
                                                                                <th>No. of Print Colours</th>
                                                                                <th>QTY</th>
                                                                                <th>Price</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @foreach($enquiryBasketDetails[$ebd->qn_number] as $detail)
                                                                                <tr>
                                                                                    <td>{{$loop->iteration}}</td>
                                                                                    <td>{{$detail->eb_pro_code}}</td>
                                                                                    <td>{{$detail->eb_pro_name}}</td>
                                                                                    <td>{{$detail->eb_print_colours}}</td>
                                                                                    <td>{{$detail->eb_pro_qty}}</td>
                                                                                    <td>{{$detail->eb_pro_price}}</td>
                                                                                </tr>
                                                                            @endforeach
                                                                        </tbody>
                                                                        <tfoot>
                                                        					  <tr>
                                                        						<th colspan="4"></th>
                                                        						<th class="text-right" style="width: 100px;"><h4><b style="font-size: 11px;">Sub-Total :</b></h4></th>
                                                        
                                                        						<th style="text-align:right;">
                                                        							<h4 style="font-size: 11px;">${{$detail->ebd_sub_tot}}</h4>
                                                        						</th>
                                                        					  </tr>
                                                        					  <tr>
                                                        						<th colspan="4"></th>
                                                        						<th class="text-right" style=""><h4><b style="font-size: 11px;">Total :</b></h4></th>
                                                        
                                                        						<th style="text-align:right;">
                                                        							<h4 style="font-size: 11px;">${{$detail->ebd_total}}</h4>
                                                        						</th>
                                                        					  </tr>
                                                        				</tfoot>
                                                                    </table>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                            {{$enquiryBasket->render()}}
                                        </div>
                        				<div class="tab-pane" id="2a">
                                                 <div class="center-1">
            <div class="page login-page">
                <div class="page-body">
                    <div class="customer-blocks">
                        <div class="returning-wrapper">
                            <!--<div class="title">-->
                            <!--    <strong>Returning Customer</strong>-->
                            <!--</div>-->
                            <form action="{{route('FrontClient.update',$clients->id)}}" method="post" onsubmit="return validate();">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                @method('PUT')
                                <div class="form-fields">
                                    
                                    <div class="inputs">
                                        <label>First Name</label>
                                        <input class="email" placeholder="Please enter your first Name" id="clie_fname" name="clie_fname" type="text" value="{{$clients->clie_fname}}"/>
                                    </div>

                                    <div class="inputs">
                                        <label>Last Name</label>
                                        <input class="email" placeholder="Please enter your last Name" id="clie_lname" name="clie_lname" type="text" value="{{$clients->clie_lname}}"/>
                                    </div>

                                    <div class="inputs">
                                        <label>Company</label>
                                        <input class="email" placeholder="Please enter your Company" id="clie_company" name="clie_company" type="text" value="{{$clients->clie_company}}"/>
                                    </div>

                                    <div class="inputs">
                                        <label for="Email">Email</label>
                                        <input class="email" placeholder="Please enter your email" id="email" name="email" type="text" value="{{$clients->email}}"/>
                                    </div>

                                    <div class="inputs">
                                        <label for="Email">Telephone</label>
                                        <input class="email" placeholder="Please enter your telephone number" id="clie_telephone" name="clie_telephone" type="number" maxlength="15" value="{{$clients->clie_telephone}}"/>
                                    </div>

                                    <div class="inputs">
                                        <label for="Email">Fax</label>
                                        <input class="email" placeholder="Please enter your fax number" id="clie_fax" name="clie_fax" type="number" maxlength="15" value="{{$clients->clie_fax}}"/>
                                    </div>

                                    <div class="inputs">
                                        <label for="Password">Password</label>
                                        <input class="password" id="password" name="password" type="password" placeholder="Please enter your password"/>
                                    </div>

                                    <div class="inputs">
                                        <label for="Password">Confirm Password</label>
                                        <input class="password" id="confirm_password" name="confirm_password" type="password" placeholder="Please enter your password"/>
                                    </div></br>

                                    <div class="inputs">
                                        <label for="Email">Address Line 1</label>
                                        <input class="email" placeholder="Address Line 1" id="clie_address1" name="clie_address1" type="text" value="{{$clients->clie_address1}}"/>
                                    </div>

                                    <div class="inputs">
                                        <label for="Email">Address Line 2</label>
                                        <input class="email" placeholder="Address Line 2" id="clie_address2" name="clie_address2" type="text" value="{{$clients->clie_address2}}"/>
                                    </div>

                                    <div class="inputs">
                                        <label for="Email">Address Line 3</label>
                                        <input class="email" placeholder="Address Line 3" id="clie_address3" name="clie_address3" type="text" value="{{$clients->clie_address3}}"/>
                                    </div>

                                    <div class="inputs">
                                        <label for="Email">City</label>
                                        <input class="email" placeholder="City" id="clie_city" name="clie_city" type="text" value="{{$clients->clie_city}}"/>
                                    </div>

                                    <div class="inputs">
                                        <label for="Email">Region/State</label>
                                        <input class="email" placeholder="Region/State" id="clie_state" name="clie_state" type="text" value="{{$clients->clie_state}}"/>
                                    </div>

                                    <div class="inputs">
                                        <label for="Email">Post Code</label>
                                        <input class="email" placeholder="Post Code" id="clie_postcode" name="clie_postcode" type="text" value="{{$clients->clie_postcode}}"/>
                                    </div>
                                    <input class="email" id="clie_level" name="clie_level" type="hidden" value="5"/>
                                    <div class="inputs">
                                        <label for="Email">Country</label>
                                        <select class="email" id="clie_country" name="clie_country" type="text">
                                            <option>Select your country</option>
                                            @foreach($country as $coun)
                                                <option value="{{$coun->id}}" @if($coun->id==$clients->clie_country) selected @endif>{{$coun->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="inputs reversed">
                                        <input id="clie_newslatter" name="clie_newslatter" type="checkbox" {{ $clients->clie_newslatter ? 'checked' : '' }}/>
                                        <input name="clie_newslatter" type="hidden" value="1" />
                                        <label for="RememberMe">Subscribe to our Newsletter</label>
                                    </div>
                                    
                                    <div class="g-recaptcha" data-sitekey="6LdempQaAAAAAEhd4WIgxViWJHwHn98Q-mdaP4ZO" style=" margin: auto; display: table; "></div>

                                </div>
                                <div class="buttons">
                                    <input class="button-1 login-button" type="submit" value="Register" />
                                </div>
                            </form>
                        </div>

                    </div>

                </div>
            </div>
        </div>
                        				</div>
                                <div class="tab-pane" id="3a">
                                    <form action="{{route('PasswordChange')}}" method="POST">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <div class="form-fields">
                                              <div class="inputs">
                                                    <label for="Email">Old Password</label>
                                                    <input class="email" placeholder="Old Password" id="old_password" name="old_password" type="password"/>
                                                    <input type="hidden" name="clientId" id="clientId" value="{{$clients->email}}">
                                                </div>
            
                                                <div class="inputs">
                                                    <label for="Email">New Password</label>
                                                    <input class="email" placeholder="New Password" id="new_password" name="new_password" type="password"/>
                                                </div>
            
                                                <div class="inputs">
                                                    <label for="Email">Confirm Password</label>
                                                    <input class="email" placeholder="Confirm Password" id="confirm_password" name="confirm_password" type="password"/>
                                                </div>
                                                
                                                <div class="g-recaptcha" data-sitekey="6LdempQaAAAAAEhd4WIgxViWJHwHn98Q-mdaP4ZO" style=" margin: auto; display: table; "></div>
                                        </div>
                                        <div class="buttons">
                                            <input class="button-1 login-button" type="submit" value="Update" style="width: 25%;"/>
                                        </div>
                                    </form>
                        				</div>
                        			</div>
                              </div>
                            
                    </div>
                </div>


            </div>

        </div>

    </div>
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
	<script src="//maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>

@endsection
