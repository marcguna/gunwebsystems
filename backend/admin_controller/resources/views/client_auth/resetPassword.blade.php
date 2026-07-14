@extends('layouts.mainFronend')

@section('content')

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
                
                @if(session()->has('error'))
                    <div class="alert alert-success alert-dismissible col-md-6" style="background-color: #ffffff;border: 0;">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        {{ session()->get('error') }}
                    </div>
                @endif
            </div>
        
        <div class="center-1">
            <div class="page login-page">
                <div class="page-title">
                    <h1>Reset Password</h1>
                </div>
                <div class="page-body">
                    <div class="customer-blocks">
                        <div class="returning-wrapper">
                            <!--<div class="title">-->
                            <!--    <strong>Returning Customer</strong>-->
                            <!--</div>-->
                            <form action="{{ route('reset.password.post') }}" method="post">
                                @csrf
                                <div class="form-fields">
                                    <div class="message-error">
                                    </div>
                                    <div class="inputs">
                                        <label for="Email">Email:</label>
                                        <input  id="email" name="email" type="text"/></br>
                                                                          @if ($errors->has('email'))

                                      <span class="text-danger">{{ $errors->first('email') }}</span>

                                  @endif
                                    </div>
                                    <input type="hidden" name="token" value="{{ $token }}">
                                    <div class="inputs">
                                        <label for="Password">Password</label>
                                        <input class="password" id="password" name="password" type="password" placeholder="Please enter your password"/></br>
                                                                          @if ($errors->has('password'))

                                      <span class="text-danger">{{ $errors->first('password') }}</span>

                                  @endif
                                    </div>

                                    <div class="inputs">
                                        <label for="Password">Confirm Password</label>
                                        <input class="password" id="confirm_password" name="confirm_password" type="password" placeholder="Please enter your password"/></br>
                                                                          @if ($errors->has('password_confirmation'))

                                      <span class="text-danger">{{ $errors->first('password_confirmation') }}</span>

                                  @endif
                                    </div></br>
                                    
                                </div>
                                <div class="buttons">
                                    <input class="button-1 login-button" type="submit" value="Reset" />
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
