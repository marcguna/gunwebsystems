@extends('layouts.mainFronend')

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
</style>

@section('seo')
    <title>Contact Us | {{$Site_Settings->site_name}}</title>
    @php $descri = strip_tags($contactusPage->webp_content) @endphp
    <meta name="description" content="{{substr(strip_tags($descri), 0, 150)}}">
    <meta name="og:description" property="og:description" content="{{substr(strip_tags($descri), 0, 150)}}">
    <meta name="og:title" property="og:title" content="Contact Us | {{$Site_Settings->site_name}}">

{{--    @php $newKayValue=""; @endphp--}}
{{--    @foreach($subCate as $subCateOne)--}}
{{--        @php $keyWords = str_replace(",","",$subCateOne->suco_name); $newKayValue .= $keyWords.","; @endphp--}}
{{--    @endforeach--}}

    <meta name="keywords" content="Contactus,call,message,email,number,contact,form">
    <meta name="robots" content="index, follow">
    
    <link rel="canonical" href="{!! request()->url() !!}">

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
            </div>

            <div class="center-1">
                <div class="page contact-page">
                    <div class="page-title">
                        <h1>Contact Us</h1>
                    </div>
                    <div class="topic-block">
                        <div class="topic-block-body">
                            {!! $Site_Settings->site_address !!}
                        </div>
                    </div>

                    <div class="page-body">

                        <form action="{{route('ContactEmail')}}" method="post" id="form">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <div class="form-fields">
                                    @auth('client')
                                    <div class="inputs-left">
                                        <div class="inputs">
                                            <label for="FullName">Your name</label>
                                            <div class="input-box">
                                                <input class="fullname" data-val="true" data-val-required="Enter your name" id="FullName" name="FullName" placeholder="Enter your name" type="text" value="{{ Auth::guard('client')->user()->clie_fname }} {{ Auth::guard('client')->user()->clie_lname }}" required/>
                                                <span class="required">*</span>
                                            </div>
                                            <span class="field-validation-valid" data-valmsg-for="FullName" data-valmsg-replace="true"></span>
                                        </div>
                                        <div class="inputs">
                                            <label for="Email">Your email</label>
                                            <div class="input-box">
                                                <input class="email" data-val="true" data-val-email="Wrong email" data-val-required="Enter email" id="Email" name="Email" placeholder="Enter your email address" type="text" value="{{ Auth::guard('client')->user()->email }}" required/>
                                                <span class="required">*</span>
                                            </div>
                                            <span class="field-validation-valid" data-valmsg-for="Email" data-valmsg-replace="true"></span>
                                        </div>
                                        <div class="inputs">
                                            <label for="Email">Your Phone Number</label>
                                            <div class="input-box">
                                                <input class="text" id="Number" name="Number" placeholder="Enter your Phone Number" type="text" value="{{ Auth::guard('client')->user()->clie_telephone }}" required/>
                                                <span class="required">*</span>
                                            </div>
                                        </div>

                                    </div>
                                    @else
                                    
                                    <div class="inputs-left">
                                        <div class="inputs">
                                            <label for="FullName">Your name</label>
                                            <div class="input-box">
                                                <input class="fullname" data-val="true" data-val-required="Enter your name" id="FullName" name="FullName" placeholder="Enter your name" type="text" required/>
                                                <span class="required">*</span>
                                            </div>
                                            <span class="field-validation-valid" data-valmsg-for="FullName" data-valmsg-replace="true"></span>
                                        </div>
                                        <div class="inputs">
                                            <label for="Email">Your email</label>
                                            <div class="input-box">
                                                <input class="email" data-val="true" data-val-email="Wrong email" data-val-required="Enter email" id="Email" name="Email" placeholder="Enter your email address" type="text"  required/>
                                                <span class="required">*</span>
                                            </div>
                                            <span class="field-validation-valid" data-valmsg-for="Email" data-valmsg-replace="true"></span>
                                        </div>
                                        <div class="inputs">
                                            <label for="Email">Your Phone Number</label>
                                            <div class="input-box">
                                                <input class="text" id="Number" name="Number" placeholder="Enter your Phone Number" type="text" required/>
                                                <span class="required">*</span>
                                            </div>
                                        </div>

                                    </div>
                                    
                                    @endauth
                                    <div class="inputs-right inputs">
                                        <label for="Enquiry">Enquiry</label>
                                        <div class="input-box">
                                <textarea class="enquiry" cols="20" data-val="true" data-val-required="Enter enquiry" id="Enquiry" name="Enquiry" placeholder="Enter your enquiry" rows="2" required>
</textarea>
                                            <span class="required">*</span>
                                        </div>
                                        <span class="field-validation-valid" data-valmsg-for="Enquiry" data-valmsg-replace="true"></span>
                                    </div>
                                    <div class="g-recaptcha" data-sitekey="6LdempQaAAAAAEhd4WIgxViWJHwHn98Q-mdaP4ZO" style=" margin: auto; display: table; "></div>
                                </div>
                            </div>
                            <div class="buttons">
                                <input type="submit" name="send-email" class="button-1 contact-us-button" value="Submit" />
                            </div>
                        </form>
                    </div>
                </div>


            </div>

        </div>

    </div>

@endsection
