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
                    <h1>Forgot Password</h1>
                </div>
                <div class="page-body">
                    <div class="customer-blocks">
                        <div class="returning-wrapper">
                            <!--<div class="title">-->
                            <!--    <strong>Returning Customer</strong>-->
                            <!--</div>-->
                            <form action="{{ route('forget.password.post') }}" method="post">
                                @csrf
                                <div class="form-fields">
                                    <div class="message-error">
                                    </div>
                                    <div class="inputs">
                                        <label for="Email">Email:</label>
                                        <input  id="email" name="email" type="text"/>
                                    </div>
                                    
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
