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
@endsection

@section('content')



<div class="master-wrapper-content">
    <div class="ajax-loading-block-window" style="display: none">
        <div class="loading-image">
        </div>
    </div>
    <div class="master-column-wrapper">
        <div class="box-body">
            @if(session()->has('message'))
                <div class="alert alert-success alert-dismissible col-md-9">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true" style="margin-left:95% !important;">&times;</button>
                    <p style="text-align:left;color:#fff;fontweight:bold;">{{ session()->get('message') }}</p>
                </div>
            @endif
            
            @if(session()->has('warmessage'))
                <div class="alert alert-success alert-dismissible col-md-9" style="background:#FFBF00;">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true" style="margin-left:95% !important;">&times;</button>
                    <p style="text-align:left;color:#fff;fontweight:bold;">{{ session()->get('warmessage') }}</p>
                </div>
            @endif
            
            @if(session()->has('errmessage'))
                <div class="alert alert-success alert-dismissible col-md-9" style="background:#FF3737;">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true" style="margin-left:95% !important;">&times;</button>
                    <p style="text-align:left;color:#fff;fontweight:bold;">{{ session()->get('errmessage') }}</p>
                </div>
            @endif
        </div>
        <div class="center-1">
            <div class="page login-page">
                <div class="page-title">
                    <h1>Create an Account!</h1>
                </div>
                <strong>If you already have an account with us, please login at the <a href="{{url('client_login')}}" style="color: #428bca;">Login Page.</a></strong>
                <div class="page-body">
                    <div class="customer-blocks">
                        <div class="returning-wrapper">
                            <!--<div class="title">-->
                            <!--    <strong>Returning Customer</strong>-->
                            <!--</div>-->
                            <form action="{{route('FrontClient.store')}}" method="post" onsubmit="return validate();">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <div class="form-fields">
                                    
                                    <div class="inputs">
                                        <label>First Name</label>
                                        <input class="email" placeholder="Please enter your first Name" id="clie_fname" name="clie_fname" type="text"/>
                                    </div>

                                    <div class="inputs">
                                        <label>Last Name</label>
                                        <input class="email" placeholder="Please enter your last Name" id="clie_lname" name="clie_lname" type="text"/>
                                    </div>

                                    <div class="inputs">
                                        <label>Company</label>
                                        <input class="email" placeholder="Please enter your Company" id="clie_company" name="clie_company" type="text"/>
                                    </div>

                                    <div class="inputs">
                                        <label for="Email">Email</label>
                                        <input class="email" placeholder="Please enter your email" id="email" name="email" type="text"/>
                                    </div>

                                    <div class="inputs">
                                        <label for="Email">Telephone</label>
                                        <input class="email" placeholder="Please enter your telephone number" id="clie_telephone" name="clie_telephone" type="number" maxlength="15"/>
                                    </div>

                                    <div class="inputs">
                                        <label for="Email">Fax</label>
                                        <input class="email" placeholder="Please enter your fax number" id="clie_fax" name="clie_fax" type="number" maxlength="15"/>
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
                                        <input class="email" placeholder="Address Line 1" id="clie_address1" name="clie_address1" type="text"/>
                                    </div>

                                    <div class="inputs">
                                        <label for="Email">Address Line 2</label>
                                        <input class="email" placeholder="Address Line 2" id="clie_address2" name="clie_address2" type="text"/>
                                    </div>

                                    <div class="inputs">
                                        <label for="Email">Address Line 3</label>
                                        <input class="email" placeholder="Address Line 3" id="clie_address3" name="clie_address3" type="text"/>
                                    </div>

                                    <div class="inputs">
                                        <label for="Email">City</label>
                                        <input class="email" placeholder="City" id="clie_city" name="clie_city" type="text"/>
                                    </div>

                                    <div class="inputs">
                                        <label for="Email">Region/State</label>
                                        <input class="email" placeholder="Region/State" id="clie_state" name="clie_state" type="text"/>
                                    </div>

                                    <div class="inputs">
                                        <label for="Email">Post Code</label>
                                        <input class="email" placeholder="Post Code" id="clie_postcode" name="clie_postcode" type="text"/>
                                    </div>
                                    <input class="email" id="clie_level" name="clie_level" type="hidden" value="5"/>
                                    <div class="inputs">
                                        <label for="Email">Country</label>
                                        <select class="email" id="clie_country" name="clie_country" type="text">
                                            <option>Select your country</option>
                                            @foreach($country as $coun)
                                                <option value="{{$coun->id}}">{{$coun->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="inputs reversed">
                                        <input id="clie_newslatter" name="clie_newslatter" type="checkbox" value="true" />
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
</div>
@endsection

