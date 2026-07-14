@extends('layouts.mainFronend')

@section('content')
    <style type="text/css">
        .item-box .picture {
            box-shadow: none !important;
        }
        h2.title {
            text-align: center !important;
        }

        @media (min-width: 1280px){
            .master-column-wrapper {
                width: 100% !important;
            }
        }



        /* carousel */
        .media-carousel
        {
            margin-bottom: 0;
            padding: 0 40px 30px 40px;
            margin-top: 30px;
        }
        /* Previous button  */
        .media-carousel .carousel-control.left
        {
            left: -12px;
            background-image: none;
            background: none repeat scroll 0 0 #222222;
            border: 4px solid #FFFFFF;
            border-radius: 23px 23px 23px 23px;
            height: 40px;
            width : 40px;
            margin-top: 125px
        }
        /* Next button  */
        .media-carousel .carousel-control.right
        {
            right: -12px !important;
            background-image: none;
            background: none repeat scroll 0 0 #222222;
            border: 4px solid #FFFFFF;
            border-radius: 23px 23px 23px 23px;
            height: 40px;
            width : 40px;
            margin-top: 125px
        }
        /* Changes the position of the indicators */
        .media-carousel .carousel-indicators
        {
            right: 50%;
            top: auto;
            bottom: 0px;
            margin-right: -19px;
        }
        /* Changes the colour of the indicators */
        .media-carousel .carousel-indicators li
        {
            background: #c0c0c0;
        }
        .media-carousel .carousel-indicators .active
        {
            background: #333333;
        }
        .media-carousel img
        {
            width: 250px;
            height: auto;
        }

        a.thumbnail {
            border: none;
        }
        a.btn-1{
            margin-top: 31px !important;
            border-radius: 16px;
            display: block;
            width: 36%;
            margin: auto;
            text-align: center;
            padding: 9px 8px;
            background: #5b6eb3 !important;
            color: #FFFFFF;
        }
        /* End carousel */
        @media (max-width: 680px){
            .about {
                padding: 5px 10px !important;
            }
            .title {
                width: 100% !important;
            }
            a.btn-1 {
                width: 70% !important;
            }
        }
        .short-description p {
    font-size: 14px;
    margin-bottom: 39px;
    /*font-weight: 600;*/
    margin-top: 22px !important;
}
h4.terms-header {
            margin-top: 54px !important;
            font-size: 16px;
            font-weight: 600;
        }
        ul.terms-list {
        list-style: disc;
        font-size: 14px;
        }
        ul.terms-list li {
            margin-bottom: 20px;
        }
    </style>

@section('seo')

{{--    @php $newKayValue=""; @endphp--}}
{{--    @foreach($pro as $proList)--}}
{{--        @php $keyWords = str_replace(",","",$proList->product_name); $newKayValue .= $keyWords.","; @endphp--}}
{{--    @endforeach--}}

    <title>Privacy Policy | {{$Site_Settings->site_name}}</title>
        @php $descri = strip_tags($contentPage->webp_content) @endphp
    <meta name="description" content="{{substr(strip_tags($descri), 0, 150)}}">
    <meta name="og:description" property="og:description" content="{{substr(strip_tags($descri), 0, 150)}}">
    <meta name="og:title" property="og:title" content="Privacy Policy | {{$Site_Settings->site_name}}">

    <meta name="keywords" content="">
    <meta name="robots" content="index, follow">
    
    <link rel="canonical" href="{!! request()->url() !!}">

@endsection

    <div class="master-wrapper-content">

        <div class="master-column-wrapper">
            <div class="center-1">
                <div class="about" style="padding: 32px 175px 77px 175px;">
                    <h3 style="text-align: center;">{{$contentPage->webp_page_name}}</h3>
                    <div class="short-description">
                        {!! $contentPage->webp_content !!}
                    </div>
                </div>
                <br/><br/>
            </div>
        </div>


@endsection

