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

        input.button-2.product-box-add-to-cart-button
        {
            width: 15% !important;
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
            margin-top: 22px !important;
        }
        h4.terms-header {
            margin-top: 54px !important;
            font-size: 16px;
            font-weight: 600;
        }
    </style>

@section('seo')

    <title>301 | Promowebsites</title>
    <meta name="description" content="">
    <meta name="og:description" property="og:description" content="">
    <meta name="og:title" property="og:title" content="301 | Promowebsites">

    <meta name="keywords" content="">
    <meta name="robots" content="index, follow">

@endsection

<div class="master-wrapper-content">

    <div class="master-column-wrapper">
        <div class="center-1">
            <!--<div class="about" style="padding: 32px 175px 77px 175px;">-->
            <!--    <h3 style="text-align: center;font-size: 100px;">401</h3>-->
            <!--    <div class="short-description">-->
            <!--        <p style="text-align: center;"><span style="font-size: 24pt;">Oops!</span><br><span style="font-size: 24pt;">That page doesn't exist or is unavailable</span></p>-->
            <!--    </div>-->
            <!--</div>-->
            <h2 class="product-title">
                                <p style="font-size:14px;text-align: center;margin-top: 10%;">The product or page you are search for has not been found.</br> Please try searching again or contact our team for assistance.</p>
                            </h2>

                            <div class="header">
                                <div class="header-lower">
                                    <div class="center" style="max-width: 100%!important;margin: auto;display: grid;">

                                        <div class="search-box store-search-box">
                                            <form id="small-search-box-form" action="{{route('MainSearchProduct')}}" method="get">
                                                <input id="myNewSearchInput001" name="proSearch" class="search-box-text" autocomplete="off" type="text" placeholder="Search store">
                                                <input type="submit" class="button-1 search-box-button" value="Search" />
                                                <ul class="search-drop" id="result001" style="display: none; position: absolute;width: 100%;margin-top: 43px;text-align: left;background: #e6e6e6;border-radius: 12px;padding: 10px;">

                                                </ul>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
            <br/>
            <div class="buttons">
                <input style="margin-right:5px; font-size:14px;" onclick="window.location.href='{{route('Home')}}';" type="button" value="Go to Home Page" class="button-2 product-box-add-to-cart-button"/>
            </div>
        </div>
    </div>


@endsection
