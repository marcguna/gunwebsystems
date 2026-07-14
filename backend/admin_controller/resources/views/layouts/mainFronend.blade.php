

<!DOCTYPE html>
<html class="html-product-details-page" lang="en">
<head>
    
    <!-- Custom Client Code Start Here  -->
    @if(isset($CodeSnippetsHeader->code_snippets))
        {!! $CodeSnippetsHeader->code_snippets !!}
    @endif
    <!-- Custom Client Code End Here -->

    <meta property="og:url" content="https://promowebsites.com.au" />
    <meta property="og:type" content="store" />
    <meta property="og:image" content="{{asset('public/'.$Site_Settings->site_logo)}}" />

    <meta http-equiv="Content-type" content="text/html;charset=UTF-8" />
        @yield('seo')
    <!-- favicon -->
    <link rel="icon" href="{{asset('public/'.$Site_Settings->site_fav_logo)}}" sizes="50x50" type="image/png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimum-scale=1.0, maximum-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://kit.fontawesome.com/5bea147d22.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <link href="//netdna.bootstrapcdn.com/bootstrap/3.0.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
    <script src="//netdna.bootstrapcdn.com/bootstrap/3.0.0/js/bootstrap.min.js"></script>
    <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jqueryui/1.11.2/jquery-ui.js"></script>

     <link href="{{asset('frontend_assets/css/jquery-ui.css')}}" rel="stylesheet" type="text/css" />
     <link href="{{asset('frontend_assets/css/style.css')}}" rel="stylesheet" type="text/css" />
     <link href="{{asset('frontend_assets/css/styles.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('frontend_assets/css/tables.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('frontend_assets/css/mobile-only.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('frontend_assets/css/480.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('frontend_assets/css/768.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('frontend_assets/css/980.css')}}" rel="stylesheet" type="text/css" />
     <link href="{{asset('frontend_assets/css/promo.css')}}" rel="stylesheet" type="text/css" />
     <script src="{{asset('frontend_assets/js/promo.js')}}" type="text/javascript"></script>

<style>

body, a, h1, h2, h3, h4, h5, h6, p, li, span {
    font-family: Verdana !important;
}

.header-menu-parent .header-menu, .block .title {
    background-color: {{$Site_Settings->site_common_color}};
}

.footer-middle {
	overflow: hidden;
	background: {{$Site_Settings->site_common_color}};
	padding: 20px 0;
	font-size: 0;
}

input.button-1.contact-us-button {
    width: 16%;
}
input.button-2 {
    width: 18%;
}
input#send-contact-us-form1 {
    width: 20%;
}
input.button-1.add-to-cart-button {
    width: 100%;
    font-weight: 500;
    padding: 13px;
}
  input[type="submit"] {
    margin-top: 0 !important;
}

    input[type='range'] {
  width: 88%;
  height: 30px;
  overflow: hidden;
  cursor: pointer;
    outline: none;
}
input[type='range'],
input[type='range']::-webkit-slider-runnable-track,
input[type='range']::-webkit-slider-thumb {
  -webkit-appearance: none;
    background: none;
}
input[type='range']::-webkit-slider-runnable-track {
  width: 200px;
  height: 1px;
  background: #003D7C;
}

input[type='range']:nth-child(2)::-webkit-slider-runnable-track{
  background: none;
}

input.button-2.product-box-add-to-cart-button {
    width: 100%;
}

input[type='range']::-webkit-slider-thumb {
  position: relative;
  height: 15px;
  width: 15px;
  margin-top: -7px;
  background: #fff;
  border: 1px solid #003D7C;
  border-radius: 25px;
  z-index: 1;
}


input[type='range']:nth-child(1)::-webkit-slider-thumb{
  z-index: 2;
}

.rangeslider{
        padding: 5px 17px !important;
    border: 1px solid #cccccc;
    position: relative;
    height: 60px;
    width: 100%;
    display: inline-block;
    margin-top: 3px;
    margin-bottom: 2px;
    margin-left: 0;
    border-radius: 6px;
}
.rangeslider input{
    position: absolute;
}
/*.rangeslider{*/
/*    position: absolute;*/
/*}*/

.rangeslider span{
    position: absolute;
    margin-top: 30px;
    /*left: 13px;*/
}

.rangeslider .right{
   position: relative;
   float: right;
   margin-right: -3px;
}
</style>


    <style>
        .product-details-page .full-description {
            display: none;
        }
        .product-details-page .ui-tabs .full-description {
            display: block;
        }
        .product-details-page .tabhead-full-description {
            display: none;
        }
        .product-details-page .product-specs-box {
            display: none;
        }
        .product-details-page .ui-tabs .product-specs-box {
            display: block;
        }
        .product-details-page .ui-tabs .product-specs-box .title {
            display: none;
        }
        .product-details-page .product-no-reviews,
        .product-details-page .product-review-links {
            display: none;
        }
        .item-box .picture {
            box-shadow: 7px 8px 29px -6px #5f5b5b;
            overflow: hidden;
            background: #fff;
        }

        .title {
            border-radius: 10px 10px 0px 0px !important;
        }
        @media (max-width: 680px){
            .header-logo a img {
                float: none !important;
            }
            h1, .h1 {
                font-size: 16px !important;
            }
            li.cart-menu-mob {
                display: none;
            }
            a.product-menu-sub{
                cursor: default;
                pointer-events: none;        
                text-decoration: none;
            }
            a.MainCat {
                text-transform: uppercase;
                color: #a3d400;
                font-size: 14px;
                display: block;
            }
            .justAFixingDivBefore, .header-menu,.header-menu .sublist-wrap{
                background: #fff !important;
            }
            i.fa.fa-angle-right.mobile-only {
                display: block !important;
            }
            p.mcat {
                padding: 13px 0 !important;
                margin: 0 !important;
                border-bottom: 1px dotted #333;
            }
            p.mcat a:hover {
                background: #fff !important;
                color:#000 !important;
            }
            .master-column-wrapper {
                width: 100% !important;
            }
            .category-item div.picture {
                display: none;
            }
            
        }
        
        @media (min-width: 700px){
        
            .category-div-block{
                display:block !important;
            }
         }
         
        .block .title {
    background-color: {{$Site_Settings->site_common_color}}  !important;
}
.responsive-nav-wrapper{
    background-color: #5da113 !important;
}
        .pagination {
            margin: auto !important;
            display: table !important;
        }
        .pagination>.active>a, .pagination>.active>span, .pagination>.active>a:hover, .pagination>.active>span:hover, .pagination>.active>a:focus, .pagination>.active>span:focus {
            background-color: {{$Site_Settings->site_common_color}} !important;
            border-color: {{$Site_Settings->site_common_color}} !important;
        }

        ul.mega-menu li a:hover {
    background: #F8F8F8 !important;
}
.footer-powered-by a:hover {
    color: {{$Site_Settings->site_common_color}}  !important;
}
.footer-powered-by a { 
    text-decoration: none !important;
}
.header-menu > ul > li > a, .header-menu > ul > li > span{
    color: {{$Site_Settings->site_font_color}} !important;
    font-weight: {{$Site_Settings->site_font_weight}} !important;
    font-size: {{$Site_Settings->site_font_size}} !important;
    font-family: {{$Site_Settings->site_font_family}} !important;
    
}

.header-menu > ul > li:hover > a, .header-menu > ul > li:hover > span
{
    background: rgba(0, 0, 0, 0.3) !important;
}

.block.filter-block .title{
    color: {{$Site_Settings->site_font_color}} !important;
    font-weight: {{$Site_Settings->site_font_weight}} !important;
    font-size: {{$Site_Settings->site_font_size}} !important;
}

.block.filter-block.block-category-navigation button {
  color: {{$Site_Settings->site_font_color}} !important;
}

.title strong, .bn632-hover.bn22, table tr th, input.button-1.add-to-cart-button {
    color: {{$Site_Settings->site_font_color}} !important;
    font-weight: {{$Site_Settings->site_font_weight}} !important;
    font-size: {{$Site_Settings->site_font_size}} !important;
}
    
    </style>
 
    <style type="text/css">input[type="button"],
        input[type="submit"],
        button,
        .button-1,
        .button-2,
        #goToTop,
        .header-links li > span,
        .new_select > span:after,
        .cart-wrapper .cart-qty,
        .theme-selector:after,
        .block .title,
        .block .list a:before,
        .block .year strong:before,
        .home-page-category-grid .title a,
        .sub-category-grid .title a,
        .manufacturer-grid .title a,
        .download-sample a,
        .ui-tabs .ui-tabs-nav li.ui-tabs-selected a,
        .ui-tabs .ui-state-active.ui-tabs-active a,
        .compare-products-page .clear-list,
        .order-progress a:before,
        .opc .active .step-title,
        .opc .step-title span,
        .news-items .buttons a,
        .variant-overview .add-to-cart-panel,
        .quick-view-button a,
        .promo-jcarousel .button,
        .promo-jcarousel .jcarousel-prev-horizontal,
        .promo-jcarousel .jcarousel-next-horizontal,
        .jcarousel-skin-thumbs .jcarousel-prev-horizontal,
        .jcarousel-skin-thumbs .jcarousel-next-horizontal,
        .ui-slider-handle,
        .ui-slider-handle:last-child,
        .filtersDropDownPanel .select-wrap .select-box:after,
        .ajaxFilters .k-window-actions .k-icon,
        .promoAjaxFilters7Spikes .close-filters,
        .ajax-cart-button-wrapper,
        .miniProductDetailsView .add-to-cart,
        .promo-jcarousel.vertical-holder .carousel-title span,
        .promo-jcarousel .jcarousel-prev,
        .promo-jcarousel .jcarousel-next,
        .user-agreement-page .button-1,
        .previous-product a,
        .next-product a,
        .sale-of-the-day-offer .go-to-product-page,
        .sale-of-the-day-offer .owl-dot.active 
        {
            background-color: {{$Site_Settings->site_common_color}};
        }
        
        .overview .add-to-cart-panel{
            background-color: {{$Site_Settings->site_btn_color}};
        }
        
        .eu-cookie-bar-notification button,
        .footbox .title,
        .block .list > li,
        .block .sublist,
        .block .tags,
        .poll-options,
        .poll-results,
        .product-review-item .review-item-head,
        .free-shipping,
        .overview .add-to-cart-panel,
        .variant-overview .add-to-cart-panel,
        .ui-tabs .ui-tabs-panel,
        .mega-menu .title,
        .mega-menu .topic-wrapper strong,
        .ajax-cart-button-wrapper,
        .miniProductDetailsView .add-to-cart {
            border-color: #3f4444;
        }
        .eu-cookie-bar-notification button,
        .eu-cookie-bar-notification a,
        .block .list a:hover,
        .block .list a.active,
        .block .list > li.active > a,
        .block .sublist .sublist .active a,
        .block .view-all a,
        .product-tags-all-page li a,
        .block .tags li a:hover,
        .product-tags-all-page li a:hover,
        .poll strong,
        .poll .buttons input,
        .breadcrumb a:hover *,
        .vendor-list li a,
        .overview .value a,
        .variant-overview .value a,
        .product-no-reviews a,
        .product-review-links a,
        .product-tags-list a:hover,
        .product-reviews-page h1 a,
        .product-review-item .review-info a:hover,
        .product-review-helpfulness .vote:hover,
        .compare-products-page .button-2,
        .email-a-friend-page .title h2,
        .accept-privacy-policy a,
        .registration-result-page .result,
        .login-page .forgot-password a:hover,
        .address-list-page .info .name,
        .return-request-list-page .details a,
        .selected-checkout-attributes,
        .cart-collaterals .title,
        .cart-footer .terms-of-service .read,
        .sitemap-page a,
        .post-title,
        .news-title,
        .blog-page .tags a,
        .blogpost-page .tags a,
        .news-list-homepage .view-all a,
        .free-shipping,
        .product-review-item .review-item-head,
        .cart a,
        .data-table a,
        .compare-products-table a,
        .forums-table-section a,
        .quickViewWindow .product-name,
        .mega-menu .box li a:hover,
        .footbox li a:hover,
        .sale-of-the-day-offer .product-name h4:hover,
        .category-description a,
        .manufacturer-description a,
        .full-description a,
        .topic-html-content a,
        .topic-page a,
        .post-body a,
        .news-body a,
        .custom-tab a,
        .selected-options-list > li span {
            color: #3f4444;
        }

        .eu-cookie-bar-notification button,
        .free-shipping {
            background-color: rgba(63, 68, 68, 0.1);
        }
        .mega-menu .dropdown {
            background-color: rgba(63, 68, 68, 0.9);
        }
        button.btn.btn-primary {
            background: {{$Site_Settings->site_common_color}} !important;
        }
        @media all and (max-width: 1000px) {
            .responsive-nav-wrapper,
            .header-menu .close-menu,
            .header-menu .back-button {
                background-color: {{$Site_Settings->site_common_color}};
            }
            .header-menu > ul li,
            .header-menu .plus-button {
                border-color: #3f4444;
            }
        }
        @media all and (min-width: 1001px) {
            .mini-shopping-cart .name {
                color: #3f4444;
            }
            .header-menu,
            .block .title {
                background-color: #3f4444;
            }
            i.fa.fa-angle-right {
                display: none;
            }
        }
        .topic-block .topic-block-body .homepage_text {  background-color: #CB333B; }

        a.MainCat {
            text-transform: uppercase;
            color: {{$Site_Settings->site_common_color}} ;
            font-size: 14px;
        }

        span#showHideMenu {
            display: inline-block;
            /*margin-left: -18px;*/
        }

        i#showHideMenu {
            margin-top: 12px !important;
            margin-right: 3px !important;
            float: left !important;
            display: block !important;
        }
        /*.sublist-wrap {*/
        /*    height: 500px;*/
        /*    overflow-x: scroll;*/
        /*}*/

        /*.product-price {*/
        /*    overflow-x: scroll;*/
        /*}*/


        a#showHideMenu2 {
            font-size: 13px !important;
        }
        .block .list > li {
        border-bottom: none !important;
        }
        ul.list {
            text-align: left;
            margin-bottom: 0 !important;
        }
        .block .list a{
            color: #716e6e !important;
        }
        i.fa.fa-minus {
            color: #62b1df !important;
        }
        .col-md-3.menu-div {
    margin-top: 31px;
}
/*        .listbox {*/
/*    border: 1px solid #949494 !important;*/
/*}*/

.footlist.new a:before{
    background:transparent !important;
}
.footlist a {
        margin-right: 0px;
    margin-left: 0px;

}
.footlist.new a i{
        /*margin-right: 14px;*/
    font-size: 30px !important;
        display: block;
}
p.mobil-no2 i {
    font-size: 25px;
    margin-left: 10px;
}
p.mobil-no {
    margin-top: 5px;
    float:left;
    text-align: left;
    font-size: 15px;
    color: {{$Site_Settings->site_common_color}} ;
}
p.mobil-no2 {
    text-align: right;
    font-size: 15px;
}
p.mobil-no2 a {
    padding: 2px 5px;
    font-size: 16px;
    color: {{$Site_Settings->site_common_color}} ;
}
@media all and (max-width: 680px) {
    p.mobil-no {
    text-align: center !important;
    /*font-size: 26px;*/
    }
    .side-2 {
        margin-top: 25px !important;
    }
    .block.block-category-navigation {
    margin-top: 16px !important;
    display:none;
}
.item-box .picture img,img.middle-area-cat {
    width: 100% !important;
    height: auto !important;
}
div#myCarousel {
    display: none !important;
}

p#loginDetails{
    width: 80% !important;
    line-height: 2 !important;
}

div#announcement{
    width: 80% !important;
    line-height: 1.2 !important;
}

}

@media all and (max-width: 800px) {
    p#loginDetails{
    width: 80% !important;
    line-height: 2 !important;
}

div#announcement{
    width: 80% !important;
    line-height: 1.2 !important;
}

.block
{
    display:none !important;
}
}


.icon-bar {
    z-index: 9999999;
  position: fixed;
  top: 50%;
  -webkit-transform: translateY(-50%);
  -ms-transform: translateY(-50%);
  transform: translateY(-50%);
}

.icon-bar a {
  display: block;
  text-align: center;
  padding: 16px;
  transition: all 0.3s ease;
  color: white;
  font-size: 20px;
}

.icon-bar a:hover {
  background-color: #000;
}

.facebook {
  background: #3B5998;
  color: white;
}

.twitter {
  background: #55ACEE;
  color: white;
}

.google {
  background: #dd4b39;
  color: white;
}

.linkedin {
  background: #007bb5;
  color: white;
}

.youtube {
  background: #bb0000;
  color: white;
}
.icon-bar a:hover {
     width: 180%;
    background-color: #000;
}

.about span {
    font-size: 16px !important;
    font-weight: normal !important;
}

.block.filter-block.block-category-navigation button
{
    color: #fff !important;
}

@media (max-width: 1280px){
.item-box .picture img, img.middle-area-cat {
    width: 100% !important;
    height: auto !important;
}
}

@media only screen and (max-width: 800px) and (min-width: 700px) {
.item-box {
	width: 48% !important; /*two per row*/
	margin: 0 1% 30px;
    float: left;
}
.product-selectors span {
    margin-top: 9px;
    float: left !important;
}
}

@media only screen and (max-width: 1300px) and (min-width: 700px) {
    .about {
        padding: 32px 0 0px 0 !important;
    }
    .item-box {
    min-height: 350px !important;
}
a.left.carousel-control, a.right.carousel-control {
    line-height: 9 !important;
}
.header-logo a img {
    float: none !important;
}
}

        ul.search-drop
        {
            position: absolute;
            width: 100%;
            margin-top: 43px;
            text-align: left;
            background: #e6e6e6;
            border-radius: 12px;
            padding: 10px;
        }

        ul.search-drop li
        {
            border-bottom: 1px solid #c7c3c3c2;
            padding: 4px 0;
        }
.ui-slider-horizontal .ui-slider-handle {
    top: -2.2em !important;
}

.home-page-category-grid .picture {
    border: 0px !important;
}

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap');
*{
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
}

.wrapper-cookie{
  position: fixed;
  bottom: 100px;
  left: 80%;
  max-width: 365px;
  background: #fff;
  padding: 25px 25px 30px 25px;
  border-radius: 15px;
  box-shadow: 1px 7px 14px -5px rgba(0,0,0,0.15);
  text-align: center;
}
.wrapper-cookie.hide{
  opacity: 0;
  pointer-events: none;
  transform: scale(0.8);
  transition: all 0.3s ease;
}
::selection{
  color: #fff;
  background: #FCBA7F;
}
.wrapper-cookie img{
  max-width: 90px;
}
.content-cookie header{
  font-size: 25px;
  font-weight: 600;
}
.content-cookie{
  margin-top: 10px;
}
.content-cookie p{
  color: #858585;
  margin: 5px 0 20px 0;
}
.content-cookie .buttons-cookie{
  display: flex;
  align-items: center;
  justify-content: center;
}
.buttons-cookie button{
  padding: 10px 20px;
  border: none;
  outline: none;
  color: #fff;
  font-size: 16px;
  font-weight: 500;
  border-radius: 5px;
  background: {{$Site_Settings->site_common_color}} ;
  cursor: pointer;
  transition: all 0.3s ease;
}
.buttons-cookie button:hover{
  transform: scale(0.97);
}
.buttons-cookie .item-cookie{
  margin: 0 10px;
}
.buttons-cookie a{
  color: {{$Site_Settings->site_common_color}} ;
}

.footer-lower {
	position: relative;
	overflow: hidden;
	background: {{$Site_Settings->site_hf_color}};
	padding: 15px 10px;
	font-family: Arial, Helvetica, sans-serif;
	font-size: 11px;
	color: #fff;
}

#myDIV{
    background:{{$Site_Settings->site_hf_color}};
    height: 50px;
}

p#loginDetails{
    width: 65%;
    line-height: 4;
    margin: auto;
    color:#fff;
    font-weight:600;
}

#myDIVHidde p {
  color: #fff;
}

.cart-wrapper a span {
  font-size: 16px;
}

@media (min-width: 680px) {
           #main_side_menu{
            display: none;
        }
       }

#main_side_menu ul.sublist {
    overflow: scroll;
}
#main_side_menu a.MainCat span {
    background: white;
    width: 100%;
    display: block;
    font-weight: 900 !important;
}
    </style>
    <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jquery/2.1.4/jquery.min.js"></script>
    <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jqueryui/1.11.4/jquery-ui.min.js"></script>
    <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/jqueryui-touch-punch/0.2.3/jquery.ui.touch-punch.min.js"></script>
    
    <link rel="shortcut icon" href="" />

    <!--<script type="text/javascript">var rl_siteid = "7578d825-76f9-4e7d-ac9a-50a7613d0cec";</script>-->
    <!--<script type="text/javascript" src=".//cdn.rlets.com/capture_static/mms/mms.js" async="async"></script>-->

    @yield('script')

</head>

<body class="notAndroid23">
<div class="header-menu ps-container" id="main_side_menu">
      <div class="close-menu">
        <span>Close</span>
      </div>
      <ul class="mega-menu">
        <li class="">
          <a href="{{route('Home')}}" class="" title="Home">
            <span> Home</span>
          </a>
        </li>
        <li class="has-sublist">
          <a class="" title="Home">
            <span class="with-subcategories single-item-categories labelfornextplusbutton">Products</span>
          </a>
          @if(count($cateInfo)!=0)
          <div class="sublist-wrap ps-container ps-active-y" style="width: 313px; z-index: 31;">
            <ul class="sublist">
              <li class="back-button">
                <span>back</span>
              </li>
              @endif

                        @php
                            $i=0;
                            $mainCategoryId1 ="";
                            $menuSubStr ="";
                        @endphp

                        @foreach($cateInfo as $cateList)

                            @if($i==0)
                                @php
                                    $mainCategoryId1 = $cateList->top_cat_id;
                                @endphp
                            @endif

                            @if($mainCategoryId1 == $cateList->top_cat_id)

                                @if($i==0)
              <div class="col-md-3 menu-div">
                <a class="MainCat" href="{{route('Category',$cateList->tolc_seo_title)}}">
                  <span>{{$cateList->tolc_name}}</span>
                </a>
                <li>
                  <a class="lastLevelCategory" href="{{route('ProductsList',['mID'=>$cateList->tolc_seo_title,'id'=>$cateList->suco_seo_title])}}">
                    <!--<i class="fa fa-angle-double-right"></I>-->
                    <span> {{$cateList->suco_name}}</span>
                  </a>
                </li>
                @php
                                            $mainCategoryId1 = $cateList->top_cat_id;
                                        @endphp
                                        @endif

                                        @if($i!=0)
                                        
                                        <li>
                  <a class="lastLevelCategory" href="{{route('ProductsList',['mID'=>$cateList->tolc_seo_title,'id'=>$cateList->suco_seo_title])}}">
                    <!--<i class="fa fa-angle-double-right"></I>-->
                    <span> {{$cateList->suco_name}}</span>
                  </a>
                </li>
                
                @endif

                                        @else
              </div>
              
              <div class="col-md-3 menu-div">
                <a class="MainCat" href="{{route('Category',$cateList->tolc_seo_title)}}">
                  <span>{{$cateList->tolc_name}}</span>
                </a>
                <li>
                  <a class="lastLevelCategory" href="{{route('ProductsList',['mID'=>$cateList->tolc_seo_title,'id'=>$cateList->suco_seo_title])}}">
                    <!--<i class="fa fa-angle-double-right"></I>-->
                    <span> {{$cateList->suco_name}}</span>
                  </a>
                </li>
                @php
                                            $mainCategoryId1 = $cateList->top_cat_id;
                                        @endphp
                                        @endif


                                        @php
                                            $i++;
                                        @endphp
                                        @endforeach
                                        @if(count($cateInfo)!=0)
                                    </div>
              
            </ul>
            <div class="ps-scrollbar-x-rail" style="left: 0px; bottom: 3px;">
              <div class="ps-scrollbar-x" style="left: 0px; width: 0px;"></div>
            </div>
            <div class="ps-scrollbar-y-rail" style="top: 0px; height: 812px; right: 3px;">
              <div class="ps-scrollbar-y" style="top: 0px; height: 65px;"></div>
            </div>
          </div>
           @endif
        </li>
        <li class="">
            <a href="{{route('BlogContent')}}" class="" title="Blog" ><span> Blog</span></a>
        </li>
        <li class="">
            <a href="{{url('contactus')}}" class="" title="Contact us" ><span> Contact us</span></a>
        </li>
        <li class="cart-menu-mob" style=" float: right; text-align: right; ">
          <div class="cart-wrapper" style=" margin-top: 13px; ">
            <div id="topcartlink">
              <a href="{{url('cart')}}" class="ico-cart" style=" color: #3f4444; ">
                <span class="cart-label">Enquiry Basket</span>
                <span class="cart-qty">0</span>
              </a>
            </div>
            <div id="flyout-cart" class="flyout-cart">
              <div class="mini-shopping-cart">
                <div class="count" style=" color: #000; "> You have no items in your shopping cart. </div>
              </div>
            </div>
          </div>
        </li>
      </ul>
      <div class="ps-scrollbar-x-rail" style="left: 0px; bottom: 3px;">
        <div class="ps-scrollbar-x" style="left: 0px; width: 0px;"></div>
      </div>
      <div class="ps-scrollbar-y-rail" style="top: 0px; right: 3px;">
        <div class="ps-scrollbar-y" style="top: 0px; height: 0px;"></div>
      </div>
    </div>
<!--[if lte IE 7]>
      <div style="clear:both;height:59px;text-align:center;position:relative;">
         <a href="http://www.microsoft.com/windows/internet-explorer/default.aspx" target="_blank">
         <img src="{{asset('frontend_assets/img/ie_warning.jpg')}}" height="42" width="820" alt="You are using an outdated browser. For a faster, safer browsing experience, upgrade for free today." />
         </a>
      </div>
      <![endif]-->
    <div class="master-wrapper-page  ">
        <script type="text/javascript">
            AjaxCart.init(false, '.cart-wrapper .cart-qty', '.header-links .wishlist-qty', '#flyout-cart');
        </script>
    <div class="overlayOffCanvas"></div>
    
    @if(isset(Auth::user()->user_name)!='')
        <div id="myDIV">
            <p id="loginDetails">Logged in as Administrator ({{Auth::user()->user_name}}) |<a href="https://promowebsites.com.au/admin" target="_blank"> Admin Panel </a>|<a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" target="_blank" id="logout"> Logout</a></p>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" target="_blank" style="display: none;">
                @csrf
            </form>
        </div>
        
        <div id="myDIV">
            <p id="loginDetails">
                <a class="btn btn-primary" href="{{route('ClientCont.create')}}" type="button" style="margin-right: 20px; background: #5da213; border: none;text-transform: uppercase;">Select Client</a>
                <button class="btn btn-primary" type="button" style="margin-right: 20px; background: #5da213; border: none;text-transform: uppercase;">Start a new quote</button>
                <a class="btn btn-primary" type="button" href="{{route('ClientCont.create')}}" style="margin-right: 20px; background: #5da213; border: none;text-transform: uppercase;" target="_blank">Add Client</a>
                <a class="btn btn-primary" type="button" href="{{route('EnquiryBasketCount.index')}}" style="margin-right: 20px; background: #5da213; border: none;text-transform: uppercase;" target="_blank">Search Quotations</a>
                <a class="btn btn-primary" type="button" href="{{route('ProductCount.create')}}" style="margin-right: 20px; background: #5da213; border: none;text-transform: uppercase;" target="_blank">Add Quick-add-product</a>
            </p>
        </div>
    </div>
    @endif
    
    @if(isset($AnnouncementBar->announcement))
        <div style="background:{{$AnnouncementBar->background_color}};">
            <div id="announcement" style="width: {{$AnnouncementBar->announce_width}}; line-height: 2.5; margin: auto;">
                <p style="text-align: center;font-family:{{$AnnouncementBar->font_family}} !important;font-size:{{$AnnouncementBar->font_size}} !important; color:{{$AnnouncementBar->font_color}};padding: 7px 0;">
                    {!! $AnnouncementBar->announcement !!}
                </p>
            </div>
        </div>
    @endif
    
    <div class="header">
        <div class="header-lower">
            <div class="center">
                <div class="header-logo">
                    <a href="{{route('Home')}}" class="logo">
                        <img alt="" src="{{asset('public/'.$Site_Settings->site_logo)}}" /></a>
                </div>

                <div class="search-box store-search-box">
                    <p class="mobil-no"><a href="tel:{{$Site_Settings->site_tel_number}}"><i class="fa fa-phone"></i> {{$Site_Settings->site_tel_number}}</a></p>
                    <p class="mobil-no2">
                        @if($Site_Settings->site_facebook!="")
                        <a href="{{$Site_Settings->site_facebook}}" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
                        @endif
                        @if($Site_Settings->site_youtube!="")
                        <a href="{{$Site_Settings->site_youtube}}" target="_blank"><i class="fa-brands fa-youtube"></i></a>
                        @endif
                        @if($Site_Settings->site_linkedIn!="")
                        <a href="{{$Site_Settings->site_linkedIn}}" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
                        @endif
                        @if($Site_Settings->site_twitter!="")
                        <a href="{{$Site_Settings->site_twitter}}" target="_blank" style=" padding: 2px 0px; "><i class="fa-brands fa-twitter"></i></a>
                        @endif
                        
                        @if($Site_Settings->site_instagram!="")
                        <a href="{{$Site_Settings->site_instagram}}" target="_blank" style=" padding: 2px 0px; "><i class="fa-brands fa-square-instagram"></i>
                        @endif
                        
                        @if($Site_Settings->site_discord!="")
                        <a href="{{$Site_Settings->site_discord}}" target="_blank" style=" padding: 2px 0px; "><i class="fa-brands fa-discord"></i>
                        @endif
                        
                        @if($Site_Settings->site_snapchat!="")
                        <a href="{{$Site_Settings->site_snapchat}}" target="_blank" style=" padding: 2px 0px; "><i class="fa-brands fa-snapchat"></i></a>
                        @endif
                        
                        @if($Site_Settings->site_tikTok!="")
                        <a href="{{$Site_Settings->site_tikTok}}" target="_blank" style=" padding: 2px 0px; "><i class="fa-brands fa-tiktok"></i></a>
                        @endif
                        
                        @if($Site_Settings->site_pinterest!="")
                        <a href="{{$Site_Settings->site_pinterest}}" target="_blank" style=" padding: 2px 0px; "><i class="fa-brands fa-pinterest"></i></a>
                        @endif
                    </p>

                    <form id="small-search-box-form" action="{{route('MainSearchProduct')}}" method="get">
                        <input id="myNewSearchInput" name="proSearch" class="search-box-text" autocomplete="off" type="text" placeholder="Search store">
                        <input type="submit" class="button-1 search-box-button" value="Search" />
                        <ul class="search-drop" id="result" style="display: none;">

                        </ul>
                        
                    </form>
                    
                    <p style=" text-align: right; margin-top: 3px; "><a href="{{route('AdvanceSearch')}}" style=" text-decoration: none; ">Advanced search</a></p>
                </div>
            </div>
        </div>
    </div>
    <div class="responsive-nav-wrapper-parent">
        <div class="responsive-nav-wrapper" style=" padding: 0 10px; ">
            <div class="menu-title" style="float: left !important;margin: auto;margin-right: 0;margin-left: 0px; color: #fff !important;" id="menu_icon">
                <span>Menu</span>
            </div>
            <div class="" style=" float: right; margin-top: -3px;">
                <div class="cart-wrapper" style=" margin-top: 13px; ">
                    <div id="topcartlink"><a href="{{url('cart')}}" class="ico-cart" style=" color: #3f4444; ">
                        <span class="cart-label">Enquiry Basket</span>
                        <span class="cart-qty">{{$cart->total}}</span></a>
                    </div>
                </div>
                <div class="cart-wrapper" style=" margin-top: 13px; ">
                    <div id="topcartlink"><a href="{{url('cart')}}" class="ico-cart" style=" color: #3f4444; ">
                        <span class="cart-label">BuyNow</span>
                        <span class="cart-qty">{{$cart->total}}</span></a>
                    </div>
                </div>
            
                <div class="filters-button">
                    <span>Filters</span>
                </div>
            </div>
    </div>
    <div class="justAFixingDivBefore"></div>

    <div class="header-menu">
        <div class="close-menu">
            <span>Close</span>
        </div>
        <ul class="mega-menu" data-isRtlEnabled="false" data-enableClickForDropDown="false">
            <li class="">
                <a href="{{route('Home')}}" class="" title="Home" ><span> Home</span></a>
            </li>
            <li class="has-sublist">
                <a href="{{route('MainCategory')}}" class="product-menu-sub" title="Products" >
                    <span class="with-subcategories single-item-categories labelfornextplusbutton">Products</span>
                </a><i class="fa fa-angle-right mobile-only" style="float: right;font-size: 24px;margin-right: 15px;margin-top: -40px;display:none;"></i>
                
                <div class="sublist-wrap">
                    <div class="sublist container">
                        <div class="row masonry-grid">
                            
                        @php
                                    $forMainCat=0;
                                    $oldMainCat ="";
                                    $menuSubStr ="";
                                    $newCatArray=array();
                                    foreach($cateInfo as $object){
                                        $arrays[] =  (array) $object;
                                    }
                                    $eachCatCount = array_count_values(array_column($arrays, 'tolc_name'));
                                    //echo count($eachCatCount);
                                    //$afterDivition = (count($eachCatCount)/3);
                                    //$afterDivition =(int)$afterDivition;
                                    //$afterDivition = 55;
                                    
                                @endphp
                         @for($i=0;$i < 4; $i++)
                        
                          <div class="col-md-4 col-lg-4 masonry-column">
                            <ul style="padding-left: 15px; padding-right: 15px;">
                                
                                @foreach($cateInfo as $catKey=>$cateList)
                                
                                @php
                                $total = $eachCatCount[$cateList->tolc_name] + $forMainCat;
                                    if(($total > 70 || $forMainCat == 70) && $cateList->tolc_name != $oldMainCat){
                                        $forMainCat=0;
                                        break;
                                    }
                                @endphp
                                
                                    @if($cateList->tolc_name != $oldMainCat)
                                        @if($forMainCat!=0) </div>  @endif
                                        <p class="mcat"><a class="MainCat" href="{{route('Category',$cateList->tolc_seo_title)}}"><span>{{$cateList->tolc_name}}</span></a><i class="fa fa-angle-right mobile-only" style="float: right;font-size: 24px;margin-top: -23px; display:none;" id="M{{$cateList->top_cat_id}}"></i></p>
                                        <div id="S{{$cateList->top_cat_id}}" class="category-div-block">
                                    @endif
                                    
                                    <li>
                                        <a class="lastLevelCategory" href="{{route('ProductsList',['mID'=>$cateList->tolc_seo_title,'id'=>$cateList->suco_seo_title])}}">
                                            <span> {{$cateList->suco_name}}</span>
                                        </a>
                                    </li>
                                    
                                    
                                    
                                             <script>
                                        $(document).ready(function(){
                                            $("#S{{$cateList->top_cat_id}}").hide();
                                          $("#M{{$cateList->top_cat_id}}").click(function(){
                                            $("#S{{$cateList->top_cat_id}}").show(300);
                                            
                                            $("#M{{$cateList->top_cat_id}}").click(function(){
                                                $("#S{{$cateList->top_cat_id}}").hide(300);
                                              });
                                            
                                          });
                                        });
                                    </script>
                                    @php
                                        $oldMainCat = $cateList->tolc_name;
                                        array_forget($cateInfo, $catKey);
                                        $forMainCat++;
                                    @endphp
                                @endforeach    
                                
                               
                            </ul>
                          </div>
                          
                          @endfor

                        </div>
                        </div>
                </div>
            </li>
            <li class="">
                <a href="{{route('BlogContent')}}" class="" title="Blog" ><span> Blog</span></a>
            </li>
            
            @if(count($VPHead) > 0)
                @foreach($VPHead as $VPH)
                    @php  
                        $headpages = str_replace(' ', '-', $VPH->webp_page_name);
                        $lowerCase = strtolower($headpages);
                    @endphp
                    
                    <li class="">
                        <a href="{{route($lowerCase)}}" class="" title="{{$VPH->webp_page_name}}}" ><span> {{$VPH->webp_page_name}}</span></a>
                    </li>
               @endforeach
            @endif
            
            <li class="">
                <a href="{{url('contactus')}}" class="" title="Contact us" ><span> Contact us</span></a>
            </li>
            <li class="cart-menu-mob" style=" float: right; text-align: right; ">
                <div class="cart-wrapper" style=" margin-top: 13px; ">
                    <div id="topcartlink">
                        <a href="{{url('buynow')}}" class="ico-cart" style=" color: #3f4444; ">
                            <span class="cart-label">Buy Now</span>
                            <span class="cart-qty">{{$BuyNowTot->total}}</span>
                        </a>
                    </div>
                    <div id="flyout-cart" class="flyout-cart">
                        <div class="mini-shopping-cart">
                            <div class="count" style=" color: #000; ">
                                You have no items in your shopping cart.
                            </div>
                        </div>
                    </div>
                </div>
            </li>
            <li class="cart-menu-mob" style=" float: right; text-align: right; ">
                <div class="cart-wrapper" style=" margin-top: 13px; ">
                    <div id="topcartlink">
                        <a href="{{url('cart')}}" class="ico-cart" style=" color: #3f4444; ">
                            <span class="cart-label">Enquiry Basket</span>
                            <span class="cart-qty">{{$cart->total}}</span>
                        </a>
                    </div>
                    <div id="flyout-cart" class="flyout-cart">
                        <div class="mini-shopping-cart">
                            <div class="count" style=" color: #000; ">
                                You have no items in your shopping cart.
                            </div>
                        </div>
                    </div>
                </div>
            </li>
        </ul>
   
    </div>

    @yield('content')
    
    

    <div class="footer">

        <div class="footer-middle">
            <div class="footlist">
                <h3 class="title">Legal Information</h3>
                <ul>
                    <li><a href="{{route('privacy-policy')}}">Privacy policy</a></li>
                    <li><a href="{{route('terms-and-conditions-of-trade')}}">Terms and Conditions of Trade</a></li>
                    <li><a href="{{route('website-terms-and-conditions')}}">Website Terms and Conditions</a></li>
                </ul>
            </div>
            <div class="footlist">
                <h3 class="title">Shipping and Returns</h3>
                <ul>
                    <li><a href="{{route('return-&-shipping-policy')}}">Return & Shipping Policy</a></li>
                </ul>
            </div>
            <div class="footlist">
                <h3 class="title">Service and Support</h3>
                <ul>
                    <li><a href="{{route('testimonials')}}">Testimonials</a></li>
                    <li><a href="{{route('faq')}}">FAQ</a></li>
                </ul>
            </div>
            
            
            
            <div class="footlist new">
                <h3 class="title">Be Social</h3>
                <ul>
                    <li>
                        @if($Site_Settings->site_facebook!="")
                        &nbsp;&nbsp;<a href="{{$Site_Settings->site_facebook}}" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>&nbsp;&nbsp;
                        @endif
                        @if($Site_Settings->site_youtube!="")
                        &nbsp;&nbsp;<a href="{{$Site_Settings->site_youtube}}" target="_blank"><i class="fa-brands fa-youtube"></i></a>&nbsp;&nbsp;
                        @endif
                        @if($Site_Settings->site_linkedIn!="")
                        &nbsp;&nbsp;<a href="{{$Site_Settings->site_linkedIn}}" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>&nbsp;&nbsp;
                        @endif
                        @if($Site_Settings->site_twitter!="")
                        &nbsp;&nbsp;<a href="{{$Site_Settings->site_twitter}}" target="_blank" style=" padding: 2px 0px; "><i class="fa-brands fa-twitter"></i></a>&nbsp;&nbsp;
                        @endif
                        
                        @if($Site_Settings->site_instagram!="")
                        &nbsp;&nbsp;<a href="{{$Site_Settings->site_instagram}}" target="_blank" style=" padding: 2px 0px; "><i class="fa-brands fa-square-instagram"></i>&nbsp;&nbsp;
                        @endif
                        
                        @if($Site_Settings->site_discord!="")
                        &nbsp;&nbsp;<a href="{{$Site_Settings->site_discord}}" target="_blank" style=" padding: 2px 0px; "><i class="fa-brands fa-discord"></i>&nbsp;&nbsp;
                        @endif
                        
                        @if($Site_Settings->site_snapchat!="")
                        &nbsp;&nbsp;<a href="{{$Site_Settings->site_snapchat}}" target="_blank" style=" padding: 2px 0px; "><i class="fa-brands fa-snapchat"></i></a>&nbsp;&nbsp;
                        @endif
                        
                        @if($Site_Settings->site_tikTok!="")
                        &nbsp;&nbsp;<a href="{{$Site_Settings->site_tikTok}}" target="_blank" style=" padding: 2px 0px; "><i class="fa-brands fa-tiktok"></i></a>&nbsp;&nbsp;
                        @endif
                        
                        @if($Site_Settings->site_pinterest!="")
                        &nbsp;&nbsp;<a href="{{$Site_Settings->site_pinterest}}" target="_blank" style=" padding: 2px 0px; "><i class="fa-brands fa-pinterest"></i></a>&nbsp;&nbsp;
                        @endif
                    </li>
                </ul>
            </div>
        </div>
        
        @if($cookiePopup->sysm_value!='off')
          <div class="wrapper-cookie" id="wrapper-cookie">
            <img src="{{asset('frontend_assets/images/logo.png')}}" alt="">
            <div class="content-cookie">
              <header>Cookies Consent</header>
              <p>This website uses cookies or similar technologies, to enhance your browsing experience and provide personalized recommendations. By continuing to use our website.</p>
              <div class="buttons-cookie">
                <button class="item-cookie">Accept</button>
                <button class="item-cookie" onclick="cancelCookieConsent();">Cancel</button>
              </div>
            </div>
          </div>
        @endif  
        
        <div class="footer-lower">
            <div class="center">
                <div class="footer-disclaimer">
                    Copyright &copy; {{date('Y')}} Gun Web Systems. All rights reserved.
                </div>
                
                @if(!isset(Auth::guard('client')->user()->clie_fname))
                    <div class="footer-powered-by">
                        @if(isset(Auth::user()->user_name)!='')
                            <div id="myDIVHidde">
                                <p>Logged in as Administrator ({{Auth::user()->user_name}}) |<a href="https://promowebsites.com.au/admin" target="_blank"> Admin Panel </a>|<a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" target="_blank"> Logout</a></p>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" target="_blank" style="display: none;">
                                   @csrf
                                </form>
                            </div>
                        @else
                           <div id="myDIVShow"><a href="https://promowebsites.com.au/login" target="_blank"><i class="fa fa-lock" style="margin-right: 5px;"></i>Admin Login</a></div>
                        @endif
                    </div>
                @endif
                
                @if(!isset(Auth::user()->user_name))
                    <div class="footer-powered-by">
                        @auth('client')
                            <a href="{{ route('Client_Login.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"> {{ Auth::guard('client')->user()->clie_fname }} {{ Auth::guard('client')->user()->clie_lname }}</a>
                            <form id="logout-form" action="{{ route('Client_Login.logout') }}" method="POST" style="display: none;">--}}
                                @csrf
                            </form>
                            <a href="{{ url('dashboard') }}">Dashboard</a>
                        @else
                            <a href="{{route('FrontClient.index')}}" style=" margin-right: 11px; "><i class="fa fa-user"></i> Register</a>
                            <a href="{{route('Client_Login')}}"><i class="fa fa-lock"></i> Login</a>
                        @endauth
                    </div>
                @endif
                
            </div>
        </div>

    </div>
</div>

<div id="goToTop"></div>




<!-- Custom Client Code Start Here  -->
    @if(isset($CodeSnippetsFooter->code_snippets))
        {!! $CodeSnippetsFooter->code_snippets !!}
    @endif
<!-- Custom Client Code End Here -->

<script src="https://kit.fontawesome.com/5bea147d22.js" crossorigin="anonymous"></script>

<script>
    const cookieBox = document.querySelector(".wrapper-cookie"),
    acceptBtn = cookieBox.querySelector("button");

    acceptBtn.onclick = ()=>{
      //setting cookie for 1 month, after one month it'll be expired automatically
      document.cookie = "CookieBy=Promowebsite; max-age="+60*60*24*30;
      if(document.cookie){ //if cookie is set
        cookieBox.classList.add("hide"); //hide cookie box
      }else{ //if cookie not set then alert an error
        alert("Cookie can't be set! Please unblock this site from the cookie setting of your browser.");
      }
    }
    let checkCookie = document.cookie.indexOf("CookieBy=Promowebsite"); //checking our cookie
    //if cookie is set then hide the cookie box else show it
    checkCookie != -1 ? cookieBox.classList.add("hide") : cookieBox.classList.remove("hide");
    
    function cancelCookieConsent()
    {
        document.getElementById("wrapper-cookie").style.display = "none";
    }
  </script>

<script>
     (function() {

        function addSeparator(nStr) {
            nStr += '';
            var x = nStr.split('.');
            var x1 = x[0];
            var x2 = x.length > 1 ? '.' + x[1] : '';
            var rgx = /(\d+)(\d{3})/;
            while (rgx.test(x1)) {
                x1 = x1.replace(rgx, '$1' + '.' + '$2');
            }
            return x1 + x2;
        }

        function rangeInputChangeEventHandler(e){
            var rangeGroup = $(this).attr('name'),
                minBtn = $(this).parent().children('.min'),
                maxBtn = $(this).parent().children('.max'),
                range_min = $(this).parent().children('.range_min'),
                range_max = $(this).parent().children('.range_max'),
                minVal = parseInt($(minBtn).val()),
                maxVal = parseInt($(maxBtn).val()),
                origin = $(this).context.className;

            if(origin === 'min' && minVal > maxVal-5){
                $(minBtn).val(maxVal-5);
            }
            var minVal = parseInt($(minBtn).val());
            $(range_min).html(addSeparator(minVal*1000) + ' $');


            if(origin === 'max' && maxVal-5 < minVal){
                $(maxBtn).val(5+ minVal);
            }
            var maxVal = parseInt($(maxBtn).val());
            $(range_max).html(addSeparator(maxVal*1000) + ' $');
        }

     $('input[type="range"]').on( 'input', rangeInputChangeEventHandler);
})();
</script>


<!-- side menu js-->
<!--<script type="text/javascript">-->
<!--    $(document).ready(function(){-->
<!--        $("#sub-menu-1").hide();-->
<!--        $("span#showHideMenu").click(function(){-->
<!--            $("ul#sub-menu-1").toggle(250);-->

<!--        });-->
<!--    });-->

<!--    $(document).ready(function(){-->
<!--        $("#sub-menu-2").hide();-->
<!--        $("a#showHideMenu2").click(function(){-->
<!--            $("ul#sub-menu-2").toggle(250);-->
<!--        });-->
<!--    });-->
<!--</script>-->

<script type="text/javascript">
    $(document).ready(function(){
        // Department Change
        $('#subCateProdList').change(function(){
            // Department id
            var id = $(this).val();
            //alert(id);
            // AJAX request
            $.ajax({
                url: "{{ route('getMaxCatePrice') }}?subcategoryName=" + id,
                type: 'get',
                dataType: 'json',
                success: function(response){
                   // Update maxValuePrice in JavaScript
                    var maxValuePrice = response; // Assuming the response is the new maximum price
                    // Now, update your slider using the new maxValuePrice
                    
                    var totalMaxValue = 500;
                    
                    $( "#slider-range" ).slider("option", "max", totalMaxValue);
                    $( "#priceRangeMaxValueInput" ).val(maxValuePrice);
                    $( "#amount" ).html( "$0.00 - $" + maxValuePrice.toFixed(2) );
                    // Optionally, update any other relevant UI elements
                }
            });
        });
    });
</script>

<script>
    @php
      if(request('mID')!="" AND request('id')!="")
      {
          $maxValuePrice = $maxprice->MaxPrice;
      }else{
          $maxValuePrice = $pricerange->sysm_value;
      }
    @endphp
    

 $(function() {

    @php
    if (Request::get('range_1_min')!="") {
    @endphp
        var minVal = {{ Request::get('range_1_min') }};
    @php
    } else {
    @endphp
        var minVal = 0;
    @php
    }
    @endphp

    @php
    if (Request::get('range_1_max')!="") {
    @endphp
        var maxVal = {{ Request::get('range_1_max') }};
    @php
    } else {
    @endphp
        var maxVal = {{$maxValuePrice}};
    @php
    }
    @endphp

    $( "#slider-range" ).slider({
      range: true,
      min: {{$pricerange->sysm_def_id}},
	  step: 0.10,
      max: 500,
      values: [ {{$pricerange->sysm_def_id}},500 ],
      slide: function( event, ui ) {
        $( "#amount" ).html( "$" + ui.values[ 0 ].toFixed(2) + " - $" + ui.values[ 1 ].toFixed(2) );
		$( "#priceRangeMinValueInput" ).val(ui.values[ 0 ]);
		$( "#priceRangeMaxValueInput" ).val(ui.values[ 1 ]);
      }
    });
    $( "#amount" ).html( "$" + $( "#slider-range" ).slider( "values", 0, minVal) +
     " - $" + $( "#slider-range" ).slider( "values", 1, maxVal) );

    $( "#amount" ).html( "$" + minVal.toFixed(2) + " - $" + maxVal.toFixed(2) );
    $( "#priceRangeMinValueInput" ).val(minVal);
	$( "#priceRangeMaxValueInput" ).val(maxVal);

  });

</script>


<script>

 $(function() {

    @php
    if (Request::get('range_1_min_advanced')!="") {
    @endphp
        var minVal = {{ Request::get('range_1_min_advanced') }};
    @php
    } else {
    @endphp
        var minVal = 0;
    @php
    }
    @endphp

    @php
    if (Request::get('range_1_max_advanced')!="") {
    @endphp
        var maxVal = {{ Request::get('range_1_max_advanced') }};
    @php
    } else {
    @endphp
        var maxVal = {{$pricerange_Advanced->sysm_value}};
    @php
    }
    @endphp

    $( "#slider-range-advanced" ).slider({
      range: true,
      min: {{$pricerange_Advanced->sysm_def_id}},
	  step: 0.10,
      max: {{$pricerange_Advanced->sysm_value}},
      values: [ {{$pricerange_Advanced->sysm_def_id}},{{$pricerange_Advanced->sysm_value}} ],
      slide: function( event, ui ) {
        $( "#amount-advanced" ).html( "$" + ui.values[ 0 ].toFixed(2) + " - $" + ui.values[ 1 ].toFixed(2) );
		$( "#priceRangeMinValueInput-advanced" ).val(ui.values[ 0 ]);
		$( "#priceRangeMaxValueInput-advanced" ).val(ui.values[ 1 ]);
      }
    });
    $( "#amount-advanced" ).html( "$" + $( "#slider-range-advanced" ).slider( "values", 0, minVal) +
     " - $" + $( "#slider-range-advanced" ).slider( "values", 1, maxVal) );

    $( "#amount-advanced" ).html( "$" + minVal.toFixed(2) + " - $" + maxVal.toFixed(2) );
    $( "#priceRangeMinValueInput-advanced" ).val(minVal);
	$( "#priceRangeMaxValueInput-advanced" ).val(maxVal);

  });

</script>

    <script>
        $('#configreset').click(function(){
            $('#configform')[0].reset();
        });
    </script>

@yield('blogScript')

    <script type="text/javascript">
    $( "#myNewSearchInput" ).keyup(function() {
        var query = $('#myNewSearchInput').val();
        //alert(query);
        $.ajax({
            url:"{{ route('MainSearchQuery') }}",
            type:"GET",
            data:{'proSearch':query},
            success: function (data) {
                if(query!='')
                {
                    $("#result").css("display", "block");
                    $('#result').html(data);
                }else{
                    $("#result").css("display", "none");
                }

            }
        });
    });
    $(document).on('click', 'li', function(){
        var value = $(this).text();
        $('#search').val(value);
        $('#result').html("");
    });
    </script>

    <script type="text/javascript">
        $( "#myNewSearchInput001" ).keyup(function() {
            var query = $('#myNewSearchInput001').val();
            $.ajax({
                url:"{{ route('MainSearchQuery') }}",
                type:"GET",
                data:{'proSearch':query},
                success: function (data) {
                    if(query!='')
                    {
                        $("#result001").css("display", "block");
                        $('#result001').html(data);
                    }else{
                        $("#result001").css("display", "none");
                    }

                }
            });
        });
        $(document).on('click', 'li', function(){
            var value = $(this).text();
            $('#search').val(value);
            $('#result001').html("");
        });
    </script>
    
    <script>
      $("#menu_icon").click(function() {
        $("#main_side_menu").addClass("open");
      });
      $(".close-menu").click(function() {
        $("#main_side_menu").removeClass("open");
      });
    </script>
    
    <script>
        $("#logout").on('click', function() {
              @if(isset(Auth::user()->user_name)!='')
                document.getElementById("myDIV").style.display = "none";
                document.getElementById("myDIVHidde").style.display = "none";
                document.getElementById("myDivShow").style.display = "block";
              @endif
        });
    </script>
</body>
</html>
