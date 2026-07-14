@extends('layouts.mainFronend')

@section('content')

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
        
        <div class="center-1">
            <div class="page login-page">
                <div class="page-title">
                    <h1>Log In</h1>
                </div>
                <div class="page-body">
                    <div class="customer-blocks">
                        <div class="returning-wrapper">
                            <!--<div class="title">-->
                            <!--    <strong>Returning Customer</strong>-->
                            <!--</div>-->
                            <form action="{{route('Client_Login.submit')}}" method="post">
                                @csrf
                                <div class="form-fields">
                                    <div class="message-error">
                                    </div>
                                    <div class="inputs">
                                        <label for="Email">Email:</label>
                                        <input  id="email" name="email" type="text"/>
                                    </div>
                                    <div class="inputs">
                                        <label for="Password">Password:</label>
                                        <input class="password" id="password" name="password" type="password" />
                                        <span class="field-validation-valid" data-valmsg-for="Password" data-valmsg-replace="true"></span>
                                    </div>
                                    <div class="inputs reversed">
                                        <label for="RememberMe">
                                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ?'checked' : 'checked'}}> Remember Me
                                        </label>
                                        <span class="forgot-password">
                                            <a href="{{route('forget.password.get')}}">Forgot password?</a>
                                        </span>
                                        <span class="forgot-password">
                                            |
                                        </span>
                                        <span class="forgot-password">
                                            <a href="{{route('FrontClient.index')}}">Register</a>
                                        </span>
                                    </div>
                                </div>
                                <div class="buttons">
                                    <input class="button-1 login-button" type="submit" value="Log in" />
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
