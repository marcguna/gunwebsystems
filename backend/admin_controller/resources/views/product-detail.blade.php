@extends('layouts.mainFronend')

@section('content')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<link href="http://www.jqueryscript.net/css/jquerysctipttop.css" rel="stylesheet" type="text/css">

<!-- CSS alertiry js -->
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css"/>
<!-- Default theme -->
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/default.min.css"/>

<style type="text/css">

div#decoration_chosen {
         width: 100% !important;
    }
    
    .chosen-container-multi .chosen-choices li.search-choice {
    position: relative;
    padding: 3px 20px 3px 5px;
    border: 1px solid #aaa;
    border-radius: 3px;
    background-color: #e7fbd2 !important;
    background-image: none !important;
    color: #333;
    line-height: 13px;
}

li.search-choice span {
    font-size: 12px !important;
}

#QuickQuote_PrintColours {
    font-size: 13px !important;
}
	</style>

<style type="text/css">
    .overview .add-to-cart-panel
    {
        border-color: transparent; !important;
    }

    .master-column-wrapper .box-body
    {
        display: inline-block;
        width: 50%;
    }

/* carousel */
.media-carousel
{
  margin-bottom: 0;
  padding: 0 0px 30px 0px;
  margin-top: 311px;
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
  margin-top: 30px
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
  margin-top: 30px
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
  width: 100px;
  height: 100px;
}

.col-md-3.alt-img {
    padding: 10px;
}

/* End carousel */
div#quickTab-specifications {
    border: none !important;
}
div#quickTabs {
    border: none !important;
}
.ui-widget-content {
    background: none !important;
}
.ui-widget-header {
    background: none !important;
    border: none !important;
}
.write-review .form-fields {
    overflow: inherit !important;
    margin-top: 0px !important;
}
div#quickTab-reviews {
    margin-top: 36px;
}

.ui-tabs .ui-tabs-nav .ui-tabs-anchor {
    padding: 7.5px 1em;
}
.ui-tabs .ui-tabs-nav li.ui-tabs-active {
    background: #5da213;
}
.media-carousel img
{
  width: 100%;
  height: auto;
    aspect-ratio: 3/2;
    object-fit: contain;
    mix-blend-mode: darken;
}

.item{
    margin-top: 15px;
}

.col-md-3.alt-img {
    padding: 3px;
}
</style>


<!--image set start-->
<!--multidecoration loading style start-->
<style>
.lds-facebook {
  display: inline-block;
  position: relative;
  width: 80px;
  height: 80px;
}
.lds-facebook div {
  display: inline-block;
  position: absolute;
  left: 8px;
  width: 16px;
  background: #000;
  animation: lds-facebook 1.2s cubic-bezier(0, 0.5, 0.5, 1) infinite;
}
.lds-facebook div:nth-child(1) {
  left: 8px;
  animation-delay: -0.24s;
}
.lds-facebook div:nth-child(2) {
  left: 32px;
  animation-delay: -0.12s;
}
.lds-facebook div:nth-child(3) {
  left: 56px;
  animation-delay: 0;
}
@keyframes lds-facebook {
  0% {
    top: 8px;
    height: 64px;
  }
  50%, 100% {
    top: 24px;
    height: 32px;
  }
}

.dec-loding-main-div {
    position: absolute; 
    padding: 4% 40%; 
    background: rgba(214, 244, 217, 0.9); 
    width: 100%;
    display: none;
}
</style>
<!--multidecoration loading style start-->
<!--custom calc style start-->
<style>
body {
  font-family: 'Lato', sans-serif;
}

.overlay {
  height: 0%;
  width: 100%;
  position: fixed;
  z-index: 1002;
  top: 0;
  left: 0;
  background-color: rgb(0,0,0);
  background-color: rgba(0,0,0, 0.9);
  overflow-y: hidden;
  transition: 0.5s;
  overflow: scroll;
}

.overlay-content {
  position: relative;
  width: 100%;
  text-align: center;
  margin-top: 30px;
}

.overlay a {
  padding: 8px;
  text-decoration: none;
  font-size: 36px;
  color: #818181;
  display: block;
  transition: 0.3s;
}

.overlay a:hover, .overlay a:focus {
  color: #f1f1f1;
}

.overlay .closebtn {
  position: absolute;
  top: 20px;
  right: 45px;
  font-size: 60px;
  z-index: 999999;
}

@media screen and (max-height: 450px) {
  .overlay {overflow-y: auto;}
  .overlay a {font-size: 20px}
  .overlay .closebtn {
  font-size: 40px;
  top: 15px;
  right: 35px;
  }
}

input.button-1.add-to-cart-button {
    width: 100% !important;
}
.header .search-box .search-box-button {
    width: 40px !important;
}
body {
    border-radius: 0 !important;
    margin: 0 !important;
}

#customers {
  font-family: Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

#customers td, #customers th {
  border: 1px solid #ddd;
  padding: 8px;
}

#customers tr:nth-child(even){background-color: #f2f2f2;}

#customers tr:hover {background-color: #ddd;}

#customers th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: center;
  background-color: {{$Site_Settings->site_th_color}};
  color: white;
}

.qtytip {
    display: inline-block;
}

.qtytip .qtytiptext {
    visibility: hidden;
    width: 320px;
    background-color: #09b9be;
    text-align: center;
    padding: 6px 20px;
    border-radius: 6px;
    border: 1px solid #333;
    top: 30px;
    font-size: 12px;
    position: absolute;
    z-index: 1;
    right: 10px;
    color: #fff;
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
}

.table-dark td{
    background-color: {{$Site_Settings->site_tb_color}} !important;
    color: #225933 !important;
    text-align: center;
    font-weight: bold;
}

.bn632-hover {
  width: 200px;
  font-size: 14px;
  font-weight: 600;
  color: #fff;
  cursor: pointer;
  margin: 20px;
  height: 40px;
  text-align:center;
  border: none;
  background-size: 300% 100%;
  border-radius: 50px;
  moz-transition: all .4s ease-in-out;
  -o-transition: all .4s ease-in-out;
  -webkit-transition: all .4s ease-in-out;
  transition: all .4s ease-in-out;
}

.bn632-hover:hover {
  background-position: 100% 0;
  moz-transition: all .4s ease-in-out;
  -o-transition: all .4s ease-in-out;
  -webkit-transition: all .4s ease-in-out;
  transition: all .4s ease-in-out;
}

.bn632-hover:focus {
  outline: none;
}

.bn632-hover.bn22 {
  background-image: linear-gradient(
    to right,
    {{$Site_Settings->site_th_color}},
    {{$Site_Settings->site_th_color}},
    #30dd8a,
    #2bb673
  );
  box-shadow: 0 4px 15px 0 rgb(93, 162, 19);
}

.close-button, .close-button-1, .close-button-2 {
  width: 30px;
  height: 30px;
  border-radius: 0;
  margin-bottom: -1px;
  float: right;
  margin-right: 1px;
}

</style>
<!--customcalc style end-->

<!--New alternative image style lightslider 07052023 start-->
<link rel='stylesheet' href='https://sachinchoolur.github.io/lightslider/dist/css/lightslider.css'>
<link rel='stylesheet' href='https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800&display=swap'>
<style>

.picture2 ul {
    list-style: none outside none;
    padding-left: 0;
    margin-bottom:0;
}
.picture2 li {
    display: block;
    float: left;
    margin-right: 6px;
    cursor:pointer;
}
.picture2 img {
    display: block;
    height: auto;
    max-width: 100%;
}

.lSAction > a {
background-image: url("{{ asset('frontend_assets/lightSlider/controls.png') }}");
}

#product_details thead tr th, #product_details thead tr td, #product_details tbody tr th {
  color: #000 !important;
}
</style>
<!--New alternative image style lightslider 07052023 end-->

@section('seo')

{{--    @php $newKayValue=""; @endphp--}}
{{--    @foreach($pro as $proList)--}}
{{--        @php $keyWords = str_replace(",","",$proList->product_name); $newKayValue .= $keyWords.","; @endphp--}}
{{--    @endforeach--}}

    <title>{{$product->product_name}} | {{$Site_Settings->site_name}}</title>
        @php $descri = strip_tags($product->prod_long_description) @endphp
    <meta name="description" content="{{substr(strip_tags($descri), 0, 150)}}">
    <meta name="og:description" property="og:description" content="{{substr(strip_tags($descri), 0, 150)}}">
    <meta name="og:title" property="og:title" content="{{$product->product_name}} | {{$Site_Settings->site_name}}">

    <meta name="keywords" content="{{$descri}}">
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
<div class="side-2">
    <div class="block filter-block block-category-navigation">
                    <form action="{{route('SearchProduct')}}" method="get" id="configform">
                        <div class="title" style="margin-bottom: 2px;">
                            <strong>Product Search</strong>
                        </div>
                        <input type="text" name="proName" style="width: 100%;" placeholder="Enter keyword(s)">
                        <select id="subCate" name="subCate" style=" width: 100%; margin-bottom: 2px;">
                            <option selected="selected" value="">Sub Categories List</option>
                            @foreach($subCateList as $subCateOne)
                                <option value="{{$subCateOne->id}}">{{$subCateOne->suco_name}}</option>
                            @endforeach
                        </select>
                        <select id="suppCode" name="suppCode" style=" width: 100%; margin-bottom: 2px;">
                            <option value="">Range List</option>
                            @foreach($suppList as $suppList)
                                <option value="{{$suppList->supp_code}}">{{$suppList->supp_name}}</option>
                            @endforeach
                        </select>
                        <div data-role="page">
                            <div data-role="main" class="ui-content">
                                <div class="rangeslider">
                                    <p id="amount" style="text-align: center; font-size: 21px;margin-bottom: 0px !important;color: #000000; font-weight: unset;" ></p>
                                    <div id="slider-range"></div>
                                </div>
                            </div>
                        </div>
                        <br>
                        <input type="hidden" id="priceRangeMinValueInput" name="range_1_min" />
                        <input type="hidden" id="priceRangeMaxValueInput" name="range_1_max" />
                        <button class="btn btn-primary" type="submit" style="margin-right: 20px; background: #63b2df; border: none;">GO</button>
                    </form>
                </div>

                <div data-role="page">
  <!--<div data-role="header">-->
  <!--  <h1>Range Slider</h1>-->
  <!--</div>-->

</div>
           <div class="block block-category-navigation">
                    <div class="title">
                        <strong>Categories <i class="fa fa-angle-down" class="mobile-icon" style="display:none;"></i></strong>
                    </div>
                    <div class="listbox">
                        <input type="hidden" id="mainCategorySelectedValue" value="">
                        <input type="hidden" id="mainCategorySelectedValueCounter" value="0">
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
                                <!--
                                this is for first main category spam value 
                                here I did like if the main first main category and searched category are same then this will list down the all sub category 
                                if not it will hide the sub category 
                                
                                here the logic is each and every spam main category has one jquery click function
                                
                            -->
                                   
                                    <script type="text/javascript">
                                        $(document).ready(function(){
                                            $("#{{$cateList->top_cat_id}}{{$cateList->subCateId}}").hide();
                                            $("span.{{$cateList->top_cat_id}}{{$cateList->subCateId}}").click(function(){
                                                $("ul.viewSubCatList").hide(250);
                                                $(".fa-plus").show();
                                                $(".fa-minus").hide();
                                                if($("#mainCategorySelectedValue").val() == {{$cateList->top_cat_id}}{{$cateList->subCateId}}){
                                                    var myCounter = $("#mainCategorySelectedValueCounter").val();
                                                    if(myCounter > 0){
                                                        $("#{{$cateList->top_cat_id}}{{$cateList->subCateId}}_plus").hide(0);
                                                        $("#{{$cateList->top_cat_id}}{{$cateList->subCateId}}_minus").show(250);
                                                        $("ul#{{$cateList->top_cat_id}}{{$cateList->subCateId}}").toggle(250);
                                                        $("#mainCategorySelectedValueCounter").val(0);
                                                    } else {
                                                        $("#mainCategorySelectedValueCounter").val(++myCounter);
                                                    }
                                                } else {
                                                    $("#{{$cateList->top_cat_id}}{{$cateList->subCateId}}_plus").hide(0);
                                                    $("#{{$cateList->top_cat_id}}{{$cateList->subCateId}}_minus").show(250);
                                                    $("ul#{{$cateList->top_cat_id}}{{$cateList->subCateId}}").toggle(250);
                                                    $("#mainCategorySelectedValueCounter").val(0);
                                                }
                                                    
                                                $("#mainCategorySelectedValue").val({{$cateList->top_cat_id}}{{$cateList->subCateId}});
                                            });
                                        });
                                    </script>
                                    
                                @if($i==0)
                                    <ul class="list">
                                        <li class="">
                                                <span id="showHideMenu" class="{{$cateList->top_cat_id}}{{$cateList->subCateId}}" style=" padding-left: 0; " >
                                                    <i class="fa fa-plus" id="{{$cateList->top_cat_id}}{{$cateList->subCateId}}_plus" aria-hidden="true" style="float:left;padding: 4px 6px;color: #888;font-size: 9px;margin-top: 11px;"></i>
                                                    <i class="fa fa-minus" aria-hidden="true" id="{{$cateList->top_cat_id}}{{$cateList->subCateId}}_minus" style="display:none;float:left;padding: 4px 6px;color: #888;font-size: 9px;margin-top: 11px;"></i>
                                                    <a>{{$cateList->tolc_name}}</a>
                                                </span>
                                            <ul class="viewSubCatList" id="{{$cateList->top_cat_id}}{{$cateList->subCateId}}" style="margin-left: 30px;">
                                                <i class="fa fa-minus" aria-hidden="true" style="float:left;padding: 4px 6px;color: #888;font-size: 9px;margin-top: 11px;"></i>
                                                <li class="">
                                                    <a id="showHideMenu2" href="{{route('ProductsList',['mID'=>$cateList->tolc_seo_title,'id'=>$cateList->suco_seo_title])}}">{{$cateList->suco_name}}</a>
                                                </li>



                                                @php
                                                    $mainCategoryId1 = $cateList->top_cat_id;
                                                @endphp
                                                @endif

                                                @if($i!=0)

                                                    <i class="fa fa-minus" aria-hidden="true" style="float:left;padding: 4px 6px;color: #888;font-size: 9px;margin-top: 11px;"></i>
                                                    <li class="">
                                                        <a id="showHideMenu2" href="{{route('ProductsList',['mID'=>$cateList->tolc_seo_title,'id'=>$cateList->suco_seo_title])}}">{{$cateList->suco_name}}</a>
                                                    </li>

                                                @endif

                                                @else
                                            </ul>
                                                
                                            <script type="text/javascript">
                                                $(document).ready(function(){
                                                    $("#{{$cateList->subCateId}}{{$cateList->top_cat_id}}").hide();
                                                    $("span.{{$cateList->subCateId}}{{$cateList->top_cat_id}}").click(function(){
                                                        $(".fa-plus").show();
                                                        $(".fa-minus").hide();
                                                        $("ul.viewSubCatList").hide(250);
                                                        if($("#mainCategorySelectedValue").val() == {{$cateList->top_cat_id}}{{$cateList->subCateId}}){
                                                            var myCounter = $("#mainCategorySelectedValueCounter").val();
                                                            if(myCounter > 0){
                                                                $("#{{$cateList->subCateId}}{{$cateList->top_cat_id}}_plus").hide(0);
                                                                $("#{{$cateList->subCateId}}{{$cateList->top_cat_id}}_minus").show(250);
                                                                $("ul#{{$cateList->subCateId}}{{$cateList->top_cat_id}}").toggle(250);
                                                                $("#mainCategorySelectedValueCounter").val(0);
                                                            } else {
                                                                $("#mainCategorySelectedValueCounter").val(++myCounter);
                                                            }
                                                        } else {
                                                            $("#{{$cateList->subCateId}}{{$cateList->top_cat_id}}_plus").hide(0);
                                                            $("#{{$cateList->subCateId}}{{$cateList->top_cat_id}}_minus").show(250);
                                                            $("ul#{{$cateList->subCateId}}{{$cateList->top_cat_id}}").toggle(250);
                                                            $("#mainCategorySelectedValueCounter").val(0);
                                                        }
                                                            
                                                        $("#mainCategorySelectedValue").val({{$cateList->top_cat_id}}{{$cateList->subCateId}});
                                                    });
                                                });


                                            </script>
                                            
                                            <ul class="list">
                                                <li class="">

                                        <span id="showHideMenu" class="{{$cateList->subCateId}}{{$cateList->top_cat_id}}" style=" padding-left: 0; " >
                                            <i class="fa fa-plus" aria-hidden="true" id="{{$cateList->subCateId}}{{$cateList->top_cat_id}}_plus" style="float:left;padding: 4px 6px;color: #888;font-size: 9px;margin-top: 11px;"></i>
                                            <i class="fa fa-minus" aria-hidden="true" id="{{$cateList->subCateId}}{{$cateList->top_cat_id}}_minus" style="display:none;float:left;padding: 4px 6px;color: #888;font-size: 9px;margin-top: 11px;"></i>
                                            <a>{{$cateList->tolc_name}}</a>
                                        </span>
                                                    <ul class="viewSubCatList" id="{{$cateList->subCateId}}{{$cateList->top_cat_id}}" style="margin-left: 30px;">
                                                        <i class="fa fa-minus" aria-hidden="true" style="float:left;padding: 4px 6px;color: #888;font-size: 9px;margin-top: 11px;"></i>
                                                        <li class="">
                                                            <a id="showHideMenu2" href="{{route('ProductsList',['mID'=>$cateList->tolc_seo_title,'id'=>$cateList->suco_seo_title])}}">{{$cateList->suco_name}}</a>
                                                        </li>

                                                        {{--                                            </ul>--}}
                                                        {{--                                        </li>--}}
                                                        @php
                                                            $mainCategoryId1 = $cateList->top_cat_id;
                                                        @endphp
                                                        @endif


                                                        @php
                                                            $i++;
                                                        @endphp
                                                        @endforeach
                                                    </ul>
                    </div>
                </div>
            </div>
        <div class="center-2">
            <!--product breadcrumb-->

            <div class="breadcrumb">
                <ul>
                    <li>
                  <span itemscope itemtype="">
                  <a href="#" itemprop="url">
                  <strong class="current-item">Home</strong>
                  </a>
                  </span>
                        <span class="delimiter">/</span>
                    </li>
                    <li>
                        <strong class="current-item">{{$breadcrumb->suco_name}}</strong>
                        <span class="delimiter">/</span>
                    </li>
                    <li>
                        <strong class="current-item">{{$product->product_name}}</strong>
                    </li>
                </ul>
            </div>

            @php
            
            
                    if($product->prod_image1!="")
                    {
                        $proNAme = explode('/',$product->prod_image1);
                        
                            if($product->supp_product_image_path=="image_server_path")
                            {
                            
                                $serverPath = env('server_path').$product->prod_supplier_code.'/'.$proNAme[3];
                                
                            }else if($product->supp_product_image_path=="image_local_path")
                            {
                            
                                $serverPath = env('local_path').$product->prod_image1;
                                
                            }
                            
                    }else if($product->prod_image2!=""){
                    
                   
                        $proNAme = explode('/',$product->prod_image2);
                    
                       
                            if($product->supp_product_image_path=="image_server_path")
                            {
                                $serverPath = env('server_path').$product->prod_supplier_code.'/'.$proNAme[3];
                                
                            }else if($product->supp_product_image_path=="image_local_path")
                            {
                                $serverPath = env('local_path').$product->prod_image2;
                            }
                    }else{
                        
                        $serverPath = 'frontend_assets/images/No-image-available.png';
                    }
                   
            @endphp
            

            <div class="page product-details-page">
                <div class="page-body">
                    <form action="{{route('EnquiryBasket')}}" id="product-details-form" method="post">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div itemscope itemtype="" data-productid="29743">
                            <div class="product-essential">
                                
                                <div class="gallery">
                                    <div class="picture2">
                                        <ul id="lightSlider">
                                        </ul>
                                        
                                        <textarea id="hiddenInputAlternativeImageArray" style="display:none;" >{{ $newAlternativeImageStoreString }}</textarea>
                                        <input type="hidden" id="hiddenDefaultMainImageValue" value="{{$serverPath}}" />
                                    </div>
                                </div>
                                
                                <div class="overview">
                                    <div class="product-name">
                                        <h2 itemprop="name">
                                            {{$product->product_name}}
                                        </h2>
                                        @if($referencecodeflag->sysm_value != "OFF")
                                            <h4><strong>Ref Code:</strong> {{$product->pro_ref_code}}</h4>
                                        @endif
                                        <input type="hidden" id="main_product_code" name="proCode" value="{{$product->prod_product_code}}">
                                        <input type="hidden" name="proSeo" value="{{$product->prod_seo_title}}">
                                    </div>

                                    <div class="short-description">
                                        {!! $longDescription !!}
                                    </div>

                                    <!--SKU, MAN, GTIN, vendor-->
                                    <div class="additional-details">
                                    </div>
                                    <!--delivery-->
                                    
                                    
                                    <textarea id="DecoAPIString" style="display:none;">{{$decorationlistString}}</textarea>
                                    

                                    

                                        <div class="product-name">
                                             <br/>
                                             <h5><b>Decoration Option:</b></h5>
                                            <select style="width:45%;" id="decoration" name="decoration[]" data-placeholder="Begin typing a name to filter..." multiple class="chosen-select">
                                                <!--<option value="">Select Decoration</option>-->
                                                
                                                    @foreach($decorationlist as $decoration => $values)
                                                        <option value="{{$decoration}}">{{$values["decoration_name"]}} - {{$values["decoration_code"]}}</option>
                                                    @endforeach
                                                
                                            </select>
                                            <input type="hidden" name="DecprodCode" id="DecprodCode" value="{{$product->prod_product_code}}">
                                        </div>


                                    <div class="prices" itemprop="offers" itemscope itemtype="http://schema.org/Offer">
                                        <div class="product-price">
                                            @if(($sysfromPrice->sysm_value!='off') || (isset(Auth::user()->user_name)!=''))
                                            <table border="0" cellspacing="1" cellpadding="0" class="table" style=" font-size: 12px; color: #000; ">
                                                <thead>
{{--                                                <tr>--}}
{{--                                                    <th align="left">Quantity</th>--}}

{{--                                                        <th align="left">{{$qtyBreak->qty}}</th>--}}


{{--                                                </tr>--}}
                                                </thead>
                                                <tbody>

                                                <tr>


                                                        @php
                                                          if($product->prod_supp_margin!='0.00')
                                                                    {
                                                                          $totPrice = ($product->prod_supp_margin * $product->prod_from_price);
                                                                          $finalTot = number_format($totPrice,2);

                                                                    }elseif($product->prod_supp_margin=='0.00' AND $product->supp_margin!='' AND $product->supp_margin!='0.00')
                                                                      {
                                                                          $totPrice = ($product->supp_margin * $product->prod_from_price);
                                                                          $finalTot = number_format($totPrice,2);
                                                                      }else
                                                                  {
                                                                      $totPrice = (1 * $product->prod_from_price);
                                                                      $finalTot = number_format($totPrice,2);
                                                                  }
                                                        @endphp
                                                        <th align="left" style="text-align:left !important;">Price From : <span id="fromPrice" style="font-size: 12px!important;">${{$finalTot}}</span></th>



                                                </tr>

                                                <tr>
{{--                                                    <td align="left">Select</td>--}}


                                                        <td align="left"><input type="hidden" name="qty_price[]" value="{{$MinQty->qty}}-{{$finalTot}}"></td>


                                                </tr>
                                                </tbody>
                                            </table>
                                            
                                            
                                            
                                            @if($prodStockCount["stocker"]!="")
                                            <a href="JavaScript:void(0);" id="displayStockbtn"><button class="bn632-hover bn22" type="button">Display Stock Count</button></a>
                                            @endif
                                            
                                            @if($prodSpecSheet["specsheet"]!="")
                                                @if(is_array($prodSpecSheet["specsheet"]))
                                                    <a href="JavaScript:void(0);" id="multiSpecSheetBtn"><button class="bn632-hover bn22" type="button">Spec Sheet</button></a>
                                                @else
                                                    @php $document = $prodSpecSheet["specsheet"]; @endphp
                                                    <a href="JavaScript:void(0);" id="specSheet"><button class="bn632-hover bn22" onclick="window.open('{{$document}}','_blank')" type="button">Spec Sheet</button></a>
                                                @endif
                                            @endif
                                            
                                            @if(isset(Auth::user()->user_name)!='')
                                                @if($sysMasterCrossPrice->sysm_value!="off")
                                                    @if($prodCrossPrice["pricelist"]!="")
                                                        <a href="JavaScript:void(0);" id="displayCrossPricebtn"><button class="bn632-hover bn22" type="button">Cross Check Price</button></a>
                                                    @endif
                                                @endif
                                            @endif
                                            
                                            @if($CatWalk["catWalkVideo"]!="")
                                            <a href="{{$CatWalk["catWalkVideo"]}}" target="_blank"><button class="bn632-hover bn22" type="button">Cat Walk Video</button></a>
                                            @endif
                                            
                                            
                                            <div id="displayStock" style="display:none;">
                                                <button class="close-button" aria-label="Close alert" type="button" data-close>
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                    					        @if($prodStockCount["stocker"]!="")
                                                    {!! $prodStockCount["stocker"] !!}
                                                @else
                                                    <p>Stock is not available</p>
                                                @endif
                                            </div>
                                            
                                            <div id="multiSpecSheetList" style="display:none;">
                                                <button class="close-button-2" aria-label="Close alert" type="button" data-close>
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                                @if (is_array($prodSpecSheet["specsheet"]) || is_object($prodSpecSheet["specsheet"]))
                                                    <table class="table table-dark">
                                                        <thead>
                                                            <tr>
                                                              <th scope="col">Description</th>
                                                              <th scope="col">Spec Sheet</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($prodSpecSheet["specsheet"] as $specSheetList)
                                                                <tr>
                                                                  <td style="color: #225933 !important;">{{$specSheetList["name"]}}</td>
                                                                  <td style="color: #225933 !important;"><a href="{{$specSheetList["url"]}}" target="_blank" download>Download</a></td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                @endif
                                            </div>
                                            
                                            <div id="displayCrossPriceList" style="display:none;">
                                                
                                                <button class="close-button-1" aria-label="Close alert" type="button" data-close>
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                    					        @if($prodCrossPrice["pricelist"]!="")
                                                    {!! $prodCrossPrice["pricelist"] !!}
                                                @else
                                                    <p>Price is not available</p>
                                                @endif
                                                
                                                </table>
                                            </div>
                                        
                                            
                                            <script>
                                                $( "#displayStockbtn" ).click(function() {
                                                      $( "#displayStock" ).show( "slow", function() {
                                                        // Animation complete.
                                                      });
                                                });
                                                
                                                $( ".close-button" ).click(function() {
                                                      $( "#displayStock" ).hide( "slow", function() {
                                                        // Animation complete.
                                                      });
                                                });
                                            </script>
                                            
                                            <script>
                                                $( "#displayCrossPricebtn" ).click(function() {
                                                      $( "#displayCrossPriceList" ).show( "slow", function() {
                                                        // Animation complete.
                                                      });
                                                });
                                                
                                                $( ".close-button-1" ).click(function() {
                                                      $( "#displayCrossPriceList" ).hide( "slow", function() {
                                                        // Animation complete.
                                                      });
                                                });
                                            </script>
                                            
                                            <script>
                                                $( "#multiSpecSheetBtn" ).click(function() {
                                                      $( "#multiSpecSheetList" ).show( "slow", function() {
                                                        // Animation complete.
                                                      });
                                                });
                                                
                                                $( ".close-button-2" ).click(function() {
                                                      $( "#multiSpecSheetList" ).hide( "slow", function() {
                                                        // Animation complete.
                                                      });
                                                });
                                            </script>
                                            
                                            
                                            <!--<div class="add-to-cart-panel" style="margin-left: 0px;">-->
                                            <!--    <a type="button" class="api-button">Display Stock Count</a>-->
                                            <!--</div>-->
                                            
                                            @endif
                                                <input type="hidden" name="qty_price[]" value="{{$MinQty->qty}}-{{$product->prod_from_price}}">

                                                @if(($sysQtyPrice->sysm_value!='off' || $product->prod_buy_now=='1' || $product->supp_buy_now=='1'))
                                                <table border="0" cellspacing="1" cellpadding="0" class="table table-with-decoration-cost" id="customers" style="font-size: 14px !important;">
                                                    <div class="dec-loding-main-div">
                            					        <div class="lds-facebook"><div></div><div></div><div></div></div>
                            					    </div>
                                                    <thead>
                                                    <tr>
                                                        <th align="center">Quantity</th>

                                                        @foreach($qtyDetail as $qtbr)
                                                            <th align="center"> {{$qtbr->quab_quantity}}</th>
                                                        @endforeach

                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @if($sysSuppMargin->sysm_value=="ON")
                                                    <tr>
                                                        <td align="center">Unit Price</td>

                                                        @foreach($qtyDetail as $qtbr)

                                                            @php

                                                                if(!empty($qtbr->suppm_margin))
                                                            {
                                                                if($qtbr->suppm_margin!='')
                                                                    {
                                                                        $totPrice = ($qtbr->suppm_margin * $qtbr->quab_price);
                                                                        $finalTot = number_format($totPrice,2);
                                                                    }elseif($product->supp_margin!='' AND $product->supp_margin!='0.00')
                                                                    {
                                                                        $totPrice = ($product->supp_margin * $qtbr->quab_price);
                                                                        $finalTot = number_format($totPrice,2);
                                                                    }else
                                                                        {
                                                                            $totPrice = (1 * $qtbr->quab_price);
                                                                            $finalTot = number_format($totPrice,2);
                                                                        }
                                                            }else{
                                                                if($product->supp_margin!='' AND $product->supp_margin!='0.00')
                                                                    {
                                                                        $totPrice = ($product->supp_margin * $qtbr->quab_price);
                                                                        $finalTot = number_format($totPrice,2);
                                                                    }else
                                                                        {
                                                                            $totPrice = (1 * $qtbr->quab_price);
                                                                            $finalTot = number_format($totPrice,2);
                                                                        }
                                                            }
                                                            @endphp

                                                            <td align="center"> {{$finalTot}}</td>
                                                        @endforeach

                                                    </tr>
                                                     
                                                    <tr>
                                                        <td align="center">Select</td>

                                                        @foreach($qtyDetail as $qtbr)

                                                            @php

                                                                if(!empty($qtbr->suppm_margin))
                                                            {
                                                                if($qtbr->suppm_margin!='')
                                                                    {
                                                                        $totPrice = ($qtbr->suppm_margin * $qtbr->quab_price);
                                                                        $finalTot = number_format($totPrice,2);
                                                                    }elseif($product->supp_margin!='' AND $product->supp_margin!='0.00')
                                                                    {
                                                                        $totPrice = ($product->supp_margin * $qtbr->quab_price);
                                                                        $finalTot = number_format($totPrice,2);
                                                                    }else
                                                                        {
                                                                            $totPrice = (1 * $qtbr->quab_price);
                                                                            $finalTot = number_format($totPrice,2);
                                                                        }
                                                            }else{
                                                                if($product->supp_margin!='' AND $product->supp_margin!='0.00')
                                                                    {
                                                                        $totPrice = ($product->supp_margin * $qtbr->quab_price);
                                                                        $finalTot = number_format($totPrice,2);
                                                                    }else
                                                                        {
                                                                            $totPrice = (1 * $qtbr->quab_price);
                                                                            $finalTot = number_format($totPrice,2);
                                                                        }
                                                            }
                                                            @endphp
                                                            @if($loop->iteration=='1')
                                                            <td align="center"><input type="checkbox" id="quantity" name="quantity[]" value="{{$qtbr->quab_quantity}}-{{$finalTot}}" checked></td>
                                                            @else
                                                            <td align="center"><input type="checkbox" id="quantity" name="quantity[]" value="{{$qtbr->quab_quantity}}-{{$finalTot}}"></td>
                                                            @endif
                                                        @endforeach

                                                    </tr>
                                                    @else
                                                        <tr>
                                                        <td align="center">Unit Price</td>

                                                        @foreach($qtyDetail as $qtbr)

                                                            @php

                                                                
                                                                            $totPrice = $qtbr->quab_sell_price;
                                                                            $finalTot = number_format($totPrice,2);
                                                                        
                                                            @endphp

                                                            <td align="center"> {{$finalTot}}</td>
                                                        @endforeach

                                                    </tr>
                                                    
                                                        <tr>
                                                        <td align="center">Select</td>

                                                        @foreach($qtyDetail as $qtbr)

                                                            @php
                                                                $totPrice = $qtbr->quab_sell_price;
                                                                $finalTot = number_format($totPrice,2);
                                                            @endphp
                                                            @if($loop->iteration=='1')
                                                            <td align="center"><input type="checkbox" id="quantity" name="quantity[]" value="{{$qtbr->quab_quantity}}-{{$finalTot}}" checked></td>
                                                            @else
                                                            <td align="center"><input type="checkbox" id="quantity" name="quantity[]" value="{{$qtbr->quab_quantity}}-{{$finalTot}}"></td>
                                                            @endif
                                                        @endforeach

                                                    </tr>
                                                    @endif
                                                    </tbody>
                                                </table>
                                                @endif

                                        </div>
                                        <meta itemprop="priceCurrency" content="AUD" />
                                    </div>
                                    
                                    @if($product->prod_buy_now=='1' || $product->supp_buy_now=='1')
                                    <div class="custom_qty_div" style="height:auto;position:relative;margin-bottom:34px;float:right;">
                                        <input type="button" id="" name="ss" class="custom_qty_btn" onclick="showHide2('custom_qty_table_div','fruitspan2')" value="Custom Qty" style="padding:5px;border-radius:3px;">
                                            <div class="qtytip">
                                                <i class="fa fa-question-circle fa-lg" aria-hidden="true"></i>
                                                <span class="qtytiptext">Click the Custom Qty button to write in any qty you like above the minimum qty shown above to work out the correct price</span>
                                            </div>
                                    </div>
                                    
                                    <div id="custom_qty_table_div" style="display: none;">
                                        <input type="hidden" name="min_qty_value" id="min_qty_value" value="10">
                                            <table border="0" cellspacing="1" cellpadding="0" class="table table-bordered" style="width: auto;">
                                            <tbody><tr>
                                            <th>&nbsp;Enter&nbsp;the&nbsp;quantity&nbsp;required&nbsp;</th>
                                            <td><input type="text" name="insert_qty" id="insert_qty" size="4"><input type="hidden" name="insertMinQty" id="insertMinQty" value="{{$MinQty->qty}}"></td>
                                            <td><input type="button" name="find_qty_price" id="find_qty_price" value="calculate price" class="button" onclick="javascript:return find_user_qty_ajax('{{$product->prod_product_code}}');" style="padding: 7px 5px;"></td>
                                            </tr>
                                            </tbody></table>
                                        <br>
                                        <div id="user_qty_price_div"></div>
                                    </div></br></br></br></br>
                                    @endif
                                    
                                    <div class="add-to-cart">
                                            <div class="add-to-cart-panel" style="margin-left: 0px;">
                                                <input type="button" id="add-to-cart-button-29743" class="button-1 add-to-cart-button" onclick="openNav()" value="Custom Calc" data-productid="29743" />
                                                <input type="hidden" id="customCalcViewFun" value="{{ $calcFun }}" /> 
                                            </div>
                                        
                                        <div class="add-to-cart-panel" style="margin-left: 0px;">
                                            <input type="submit" id="add-to-cart-button-29743" class="button-1 add-to-cart-button" value="Enquiry Basket" data-productid="29743" />
                                        </div>
                                        @if($product->prod_buy_now=='1' || $product->supp_buy_now=='1')
                                        <div class="add-to-cart-panel" style="margin-left: 0px;">
                                            <input type="submit" id="add-to-cart-button-29743" class="button-1 add-to-cart-button" value="Buy Now" onclick="chgAction('ProdBuyNow');" />
                                        </div>
                                        @endif
                                        @if($sysLogo->sysm_value!='off')
                                            <div class="add-to-cart-panel" style="margin-left: 6px;">
                                                <a href="https://promowebsites.com.au/Editor/production?ref={{asset('https://www.mypromosearch.com.au/vcquotesystem/resources/product_images/'.$product->prod_supplier_code.'/'.$proNAme[3])}}" id="editorLinkTag" target="_blank">
                                                    <input type="button" id="" class="button-1 add-to-cart-button" value="Add Logo" />
                                                </a>
                                            </div>
                                        @endif
                                    </div>

                                </div>
                                <!--gift card-->
                            </div>

                        </div>
                    </form>

                            <div data-ajaxenabled="false" class="productTabs ui-tabs ui-widget ui-widget-content ui-corner-all" id="quickTabs">
                                <div class="productTabs-header">
                                    <ul class="ui-tabs-nav ui-helper-reset ui-helper-clearfix ui-widget-header ui-corner-all" role="tablist" style="float: left;display: block;">
                                        <li class="ui-state-default ui-corner-top ui-tabs-active ui-state-active" role="tab" tabindex="0" aria-controls="quickTab-specifications" aria-labelledby="ui-id-2" aria-selected="true">
                                            <a href="#quickTab-specifications" class="ui-tabs-anchor" role="presentation" tabindex="-1" id="ui-id-2">More Details</a>
                                        </li>
                                        <li class="ui-state-default ui-corner-top" role="tab" tabindex="-1" aria-controls="quickTab-reviews" aria-labelledby="ui-id-3" aria-selected="false">
                                            <a href="#quickTab-reviews" class="ui-tabs-anchor" role="presentation" tabindex="-1" id="ui-id-3">Quick Quote</a>
                                        </li>
                                        
                                        @if(isset(Auth::user()->user_name)!='')
                                            @if($prodStockCount["stocker"]!="")
                                                <li class="ui-state-default ui-corner-top" role="tab" tabindex="-1" aria-controls="quickTab-AdminOnly" aria-labelledby="ui-id-5" aria-selected="false">
                                                    <a href="#quickTab-StockCount" class="ui-tabs-anchor" role="presentation" tabindex="-1" id="ui-id-5">Supplier Stock Count</a>
                                                </li>
                                            @endif
                                        @endif

                                        @if(isset(Auth::user()->user_name)!='')
                                        <li class="ui-state-default ui-corner-top" role="tab" tabindex="-1" aria-controls="quickTab-AdminOnly" aria-labelledby="ui-id-4" aria-selected="false">
                                            <a href="#quickTab-AdminOnly" class="ui-tabs-anchor" role="presentation" tabindex="-1" id="ui-id-4">Admin Only</a>
                                        </li>
                                        @endif
                                    </ul>
                                    <a href="{{url('contactus')}}" style="float: left;padding: 10px 27px;font-size: 14px;">Contact</a>
                                </div>
                                <div class="productTabs-body">
                                    <div id="quickTab-specifications" aria-labelledby="ui-id-2" class="ui-tabs-panel ui-widget-content ui-corner-bottom" role="tabpanel" style="display: block;" aria-expanded="true" aria-hidden="false" aria-live="polite">
                                        <div class="product-specs-box">
                                            <div class="table-wrapper">
                                                <table class="data-table">
                                                    <colgroup>
                                                        <col width="25%">
                                                        <col>
                                                    </colgroup>
                                                    <tbody>
                                                    <tr class="odd">
                                                        <td class="spec-name">
                                                            Min Order Quantity
                                                        </td>
                                                        <td class="spec-value">
                                                            {{$MinQty->qty}}
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    @auth('client')
                                    <div id="quickTab-reviews" aria-labelledby="ui-id-3" class="ui-tabs-panel ui-widget-content ui-corner-bottom" role="tabpanel" style="display: none;" aria-expanded="false" aria-hidden="true" aria-live="polite">
                                        <div class="product-reviews-page" id="updateTargetId">
                                            <form action="{{route('QuickQuoteEmail')}}" method="get" id="form">
                                            <div class="write-review">
                                                <div class="form-fields">
                                                    <div class="inputs">
                                                        <label for="QuickQuote_FullName">Full name</label>
                                                        <input type="text" placeholder="Full name" name="QuickQuote_FullName" id="QuickQuote_FullName" value="{{ Auth::guard('client')->user()->clie_fname }} {{ Auth::guard('client')->user()->clie_lname }}" data-val-required="Enter your name" data-val="true" class="contact_tab_fullname review-title" required>

                                                    </div>
                                                    <div class="inputs">
                                                        <label for="QuickQuote_Email">Email</label>
                                                        <input type="text" placeholder="Email" value="{{ Auth::guard('client')->user()->email }}" name="QuickQuote_Email" id="QuickQuote_Email" data-val-required="Enter email" data-val-email="Wrong email" data-val="true" class="contact_tab_email review-title" required>

                                                    </div>
                                                    <div class="inputs">
                                                        <label for="QuickQuote_Quantity">Quantity</label>
                                                        <input type="hidden" name="proCode" value="{{$product->prod_product_code}}">
                                                        <input type="hidden" name="proSeo" value="{{$product->prod_seo_title}}">
                                                        <input type="hidden" name="proName" value="{{$product->product_name}}">
                                                        <input type="text" placeholder="Quantity" value="{{$MinQty->qty}}" name="QuickQuote_Quantity" id="QuickQuote_Quantity" data-val-required="Enter Quantity" data-val="true" class="contact_tab_email review-title" required>
                                                    </div>
                                                    <div class="inputs">
                                                        <label for="QuickQuote_PrintColours">Select Print Colours</label>
                                                        <select name="QuickQuote_PrintColours" id="QuickQuote_PrintColours" data-val-required="Select Print Colours" data-val="true" required>
                                                            <option value="">Print Colours</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4 or More</option>
                                                        </select>

                                                    </div>
                                                   <div class="inputs">
                                                        <label for="QuickQuote_Company">Company</label>
                                                        <input type="text" placeholder="Company" value="{{ Auth::guard('client')->user()->clie_company }}" name="QuickQuote_Company" id="QuickQuote_Company" data-val-required="Enter Company" data-val="true" class="contact_tab_email review-title" required>

                                                    </div>
                                                    <div class="inputs">
                                                        <label for="QuickQuote_State">State</label>
                                                        <input type="text" placeholder="State" value="{{ Auth::guard('client')->user()->clie_state }}" name="QuickQuote_State" id="QuickQuote_State" data-val-required="Enter State" data-val="true" class="contact_tab_email review-title" required>

                                                    </div>
                                                    <div class="inputs">
                                                        <label for="QuickQuote_TelNumber">Tel Number</label>
                                                        <input type="text" placeholder="Tel Number" value="{{ Auth::guard('client')->user()->clie_telephone }}" name="QuickQuote_TelNumber" id="QuickQuote_TelNumber" data-val-required="Enter TelNumber" data-val="true" class="contact_tab_email review-title" required>

                                                    </div>

                                                    <div class="g-recaptcha" data-sitekey="6LdempQaAAAAAEhd4WIgxViWJHwHn98Q-mdaP4ZO" style=" margin: auto; display: table; "></div>

                                                </div>

                                                <div id="updateTargetId-please-wait" class="please-wait-small" style="display:none;"> Please wait</div>
                                                <div class="buttons">
                                                    <input type="submit" value="Send Enquiry" class="button-1 write-product-review-button" name="send-email" id="send-contact-us-form1">
                                                </div>
                                            </div>
                                            </form>
                                        </div>
                                    </div>
                                    @else
                                    <div id="quickTab-reviews" aria-labelledby="ui-id-3" class="ui-tabs-panel ui-widget-content ui-corner-bottom" role="tabpanel" style="display: none;" aria-expanded="false" aria-hidden="true" aria-live="polite">
                                        <div class="product-reviews-page" id="updateTargetId">
                                            <form action="{{route('QuickQuoteEmail')}}" method="get" id="form">
                                            <div class="write-review">
                                                <div class="form-fields">
                                                    <div class="inputs">
                                                        <label for="QuickQuote_FullName">Full name</label>
                                                        <input type="text" placeholder="Full name" name="QuickQuote_FullName" id="QuickQuote_FullName" data-val-required="Enter your name" data-val="true" class="contact_tab_fullname review-title" required>

                                                    </div>
                                                    <div class="inputs">
                                                        <label for="QuickQuote_Email">Email</label>
                                                        <input type="text" placeholder="Email" name="QuickQuote_Email" id="QuickQuote_Email" data-val-required="Enter email" data-val-email="Wrong email" data-val="true" class="contact_tab_email review-title" required>

                                                    </div>
                                                    <div class="inputs">
                                                        <label for="QuickQuote_Quantity">Quantity</label>
                                                        <input type="hidden" name="proCode" value="{{$product->prod_product_code}}">
                                                        <input type="hidden" name="proSeo" value="{{$product->prod_seo_title}}">
                                                        <input type="hidden" name="proName" value="{{$product->product_name}}">
                                                        <input type="text" placeholder="Quantity" value="{{$MinQty->qty}}" name="QuickQuote_Quantity" id="QuickQuote_Quantity" data-val-required="Enter Quantity" data-val="true" class="contact_tab_email review-title" required>
                                                    </div>
                                                    <div class="inputs">
                                                        <label for="QuickQuote_PrintColours">Select Print Colours</label>
                                                        <select name="QuickQuote_PrintColours" id="QuickQuote_PrintColours" data-val-required="Select Print Colours" data-val="true" required>
                                                            <option value="">Print Colours</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4 or More</option>
                                                        </select>

                                                    </div>
                                                   <div class="inputs">
                                                        <label for="QuickQuote_Company">Company</label>
                                                        <input type="text" placeholder="Company" name="QuickQuote_Company" id="QuickQuote_Company" data-val-required="Enter Company" data-val="true" class="contact_tab_email review-title" required>

                                                    </div>
                                                    <div class="inputs">
                                                        <label for="QuickQuote_State">State</label>
                                                        <input type="text" placeholder="State" name="QuickQuote_State" id="QuickQuote_State" data-val-required="Enter State" data-val="true" class="contact_tab_email review-title" required>

                                                    </div>
                                                    <div class="inputs">
                                                        <label for="QuickQuote_TelNumber">Tel Number</label>
                                                        <input type="text" placeholder="Tel Number" name="QuickQuote_TelNumber" id="QuickQuote_TelNumber" data-val-required="Enter TelNumber" data-val="true" class="contact_tab_email review-title" required>

                                                    </div>

                                                    <div class="g-recaptcha" data-sitekey="6LdempQaAAAAAEhd4WIgxViWJHwHn98Q-mdaP4ZO" style=" margin: auto; display: table; "></div>

                                                </div>

                                                <div id="updateTargetId-please-wait" class="please-wait-small" style="display:none;"> Please wait</div>
                                                <div class="buttons">
                                                    <input type="submit" value="Send Enquiry" class="button-1 write-product-review-button" name="send-email" id="send-contact-us-form1">
                                                </div>
                                            </div>
                                            </form>
                                        </div>
                                    </div>
                                    @endauth
                                    
                                    
                                    
                                    <div id="quickTab-StockCount" aria-labelledby="ui-id-5" class="ui-tabs-panel ui-widget-content ui-corner-bottom" role="tabpanel" style="display: none;" aria-expanded="false" aria-hidden="true" aria-live="polite">
                                        <div class="write-review" id="contact-us-tab"></br></br>
                                            <div id="">
                        					    @if($sysMasterStockCount->sysm_value!="off")
                        					        @if($prodStockCount["stocker"]!="")
                                                        {!! $prodStockCount["stocker"] !!}
                                                    @else
                                                        <p>Stock is not available</p>
                                                    @endif
                                                @endif
                        					</div>
                                        </div>
                                    </div>

                                    <div id="quickTab-AdminOnly" aria-labelledby="ui-id-4" class="ui-tabs-panel ui-widget-content ui-corner-bottom" role="tabpanel" style="display: none;" aria-expanded="false" aria-hidden="true" aria-live="polite">
                                        <div class="write-review" id="contact-us-tab"></br></br>
                                            <p>Product Code: {{$product->prod_product_code}}</p>
                                            <p>Supplier Code: {{$product->prod_supplier_code}}</p>
                                            <p>Supplier Name: {{$product->supp_name}}</p>

                                            <div id="">
                                                
                    					<table id="product_details" border="0" cellspacing="1" cellpadding="0" class="table">
                    						<thead>
                    							<tr>
                    								<th align="left">Quantity</th>

                                                    @foreach($qtyDetail as $qtybr)
                    								<th align="left"> {{$qtybr->quab_quantity}}</th>
                                                    @endforeach

                    							</tr>
                    						</thead>
                    						<tbody>
                                                @if($sysSuppMargin->sysm_value=="ON")
                    							<tr>
                    								<td align="left">Unit Price</td>

                                                    @foreach($qtyDetail as $qtyprice)

                                                        @php
                                                            if(!empty($qtyprice->suppm_margin))
                                                            {
                                                                if($qtyprice->suppm_margin!='')
                                                                    {
                                                                        $totPrice = ($qtyprice->suppm_margin * $qtyprice->quab_price);
                                                                        $finalTot = number_format($totPrice,2);
                                                                    }elseif($product->supp_margin!='' AND $product->supp_margin!='0.00')
                                                                    {
                                                                        $totPrice = ($product->supp_margin * $qtyprice->quab_price);
                                                                        $finalTot = number_format($totPrice,2);
                                                                    }else
                                                                        {
                                                                            $totPrice = (1 * $qtyprice->quab_price);
                                                                            $finalTot = number_format($totPrice,2);
                                                                        }
                                                            }else{
                                                                if($product->supp_margin!='' AND $product->supp_margin!='0.00')
                                                                    {
                                                                        $totPrice = ($product->supp_margin * $qtyprice->quab_price);
                                                                        $finalTot = number_format($totPrice,2);
                                                                    }else
                                                                        {
                                                                            $totPrice = (1 * $qtyprice->quab_price);
                                                                            $finalTot = number_format($totPrice,2);
                                                                        }
                                                            }
                                                        @endphp

                                                        <th align="left"> {{$finalTot}}</th>
                                                    @endforeach

                    							</tr>
                                                @else
                                                    <tr>
                    								<td align="left">Unit Price</td>

                                                    @foreach($qtyDetail as $qtyprice)

                                                        @php
                                                            $totPrice = $qtyprice->quab_sell_price;
                                                            $finalTot = number_format($totPrice,2);
                                                        @endphp      

                                                        <th align="left"> {{$finalTot}}</th>
                                                    @endforeach

                    							</tr>
                                                @endif

                    						</tbody>
                    					</table>
                    					</div>

                                        </div>
                                    </div>

                                </div>
                            </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!--caltom calc model start-->
<div id="myNav" class="overlay">
  <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
  <div class="overlay-content">
     @include('calculater') 
  </div>
</div>
<!--custom calc model end-->
<!--custom calc script start-->

<!-- JavaScript alertiry js-->
<script src="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://cdn.rawgit.com/harvesthq/chosen/gh-pages/chosen.jquery.min.js"></script>
<link href="https://cdn.rawgit.com/harvesthq/chosen/gh-pages/chosen.min.css" rel="stylesheet"/>
<!--multidecoration price calculation start-->
<script>

    $("#Manualdecoration").chosen({
          no_results_text: "Oops, nothing found!"
        })

    $("#decoration").chosen({
        no_results_text: "Oops, nothing found!"
    }).change(function(evt, params) {
        var decoration = $("#decoration").chosen().val();
        decorationCallBack(decoration);
        var main_product_code = $("#main_product_code").val();
        find_user_qty_ajax(main_product_code);
    });
        
    function decorationCallBack(decList, cusQtyFlag=false)
    {
        var main_product_code = $('#main_product_code').val();
        var DecoAPIString = JSON.parse($('#DecoAPIString').val());
        var DecoAPIString_selected = new Array();
        var decorationFlag = true;
        // console.table(DecoAPIString);
        if(decList != null){
            $.each(decList , function(index, val) { 
            //   console.log(index, val);
              DecoAPIString_selected[index] = DecoAPIString[decList[index]];
            });
        } else {
            console.log("Decoration selector is empty");
            decorationFlag = false;
        }//console.table(DecoAPIString_selected);
        
        if(cusQtyFlag == true){
            return JSON.stringify(DecoAPIString_selected);
        }
        
        $.ajax({
            url:"{{ route('getDecoPrice') }}",
            type:"GET",
            data:{'decoList': JSON.stringify(DecoAPIString_selected), 'main_product_code': main_product_code, 'decorationFlag': decorationFlag},
            beforeSend:function(){
                $(".dec-loding-main-div").show();
            },
            success: function (data)
            {
                //alert(data);
                $(".dec-loding-main-div").hide();
                $(".table-with-decoration-cost").html(data);
            }
        });
    }
</script>
<!--multidecoration price calculation end-->

<!-- Manual multi decoration price calculation start -->
<script>
    $( "#Manualdecoration" ).change(function() {
        //var decoCode = $('#Manualdecoration').val();
        
        var selectednumbers = [];
            $('#Manualdecoration :selected').each(function(i, selected) {
                selectednumbers[i] = $(selected).val();
            });
        
        var main_product_code = $('#main_product_code').val();
        
        $.ajax({
            url:"{{ route('getDecoManualPrice') }}",
            type:"GET",
            data:{'decoList':JSON.stringify(selectednumbers), 'main_product_code': main_product_code},
            // beforeSend:function(){
            //     $(".dec-loding-main-div").show();
            // },
            success: function (data)
            {
                alert(data);
                // $(".dec-loding-main-div").hide();
                // $(".table-with-decoration-cost").html(data);
            }
        });
    });
    
</script>

<!-- Manual multi decoration price calculation end -->

<script>
$(document).ready(function(){
    if($("#customCalcViewFun").val() == "customcalc"){
        document.getElementById("myNav").style.height = "100%";
    }
});
function openNav() {
  document.getElementById("myNav").style.height = "100%";
}

function closeNav() {
  document.getElementById("myNav").style.height = "0%";
}
</script>
<!--custom calc script end-->
<script src="{{asset('frontend_assets/js/Drift.js')}}"></script>
	<script>
		new Drift(document.querySelector('.drift-demo-trigger'), {
			paneContainer: document.querySelector('.detail'),
			inlinePane: 900,
			inlineOffsetY: -85,
			containInline: true,
			hoverBoundingBox: true
		});
	</script>
<script>
    var mainImageForEditor = document.getElementById("mainImage").src;
    var enc = window.btoa(mainImageForEditor);
    console.log(mainImageForEditor);
    $('#editorLinkTag').attr('href', 'https://promowebsites.com.au/Editor/EditorDemo01/production?ref='+enc);
</script>

<script>
    var i = 0;
    $('#quantity').click(function () {
           var arr = [];
           $('#quantity:checked').each(function () {
               arr[i++] = $('#quantity').val();
           });
           console.log(arr);
    });
</script>

<script>
        function chgAction(action_name)
        {
            //alert(action_name);
            if( action_name=="ProdBuyNow" ) {
                $('#product-details-form').attr('action', '{{route('BuyNow')}}');
                //$('#product-details-form').submit();
                //return true;
            }
        }
    </script>
    
<script>
    function showHide2(EL,PM)
       {
          ELpntr3=document.getElementById(EL);
          if (ELpntr3.style.display=='none')
          {
             ELpntr3.style.display='block';
          }
          else
          {
             ELpntr3.style.display='none';
          }
       }
</script>

<script>
    function find_user_qty_ajax(prodCode)
    {
        var prodCode = prodCode;
        var insertQty = $('#insert_qty').val();
        var insertMinQty = $('#insertMinQty').val();
        var selectedDec = decorationCallBack($("#decoration").chosen().val(), cusQtyFlag=true);
       
        $.ajax({
            url:"{{ route('getThePrice') }}",
            type:"GET",
            data:{prodCode:prodCode,insertQty:insertQty, selectedDec: selectedDec},
            success: function (data)
            {
                console.log(data);
                $('#user_qty_price_div').html(data.html);
            }
        });
    }
</script>

<!--new alternative image script lightslider 07052023 start-->
<script src='https://sachinchoolur.github.io/lightslider/dist/js/lightslider.js'></script>
<script src='https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js'></script>
<script src="{{ asset('frontend_assets/Scripts/lightSliderZoom.js') }}"></script>
<script type="text/javascript">
$( document ).ready(function() {
    var imageDiv_1 = "";
    var defaultImageGet = document.getElementById("hiddenDefaultMainImageValue").value;
    if (document.getElementById("hiddenInputAlternativeImageArray").value != "") {
        var alternativeArray = document.getElementById("hiddenInputAlternativeImageArray").value;
        var alternativeArrayImages = JSON.parse(alternativeArray);
        for (var w=0; w < alternativeArrayImages.length; w++) {
            if (w == 2) {
                imageDiv_1 = imageDiv_1.concat('<li data-thumb="'+defaultImageGet+'"> <img src="'+defaultImageGet+'" /> </li>');
            }
            imageDiv_1 = imageDiv_1.concat('<li data-thumb="'+alternativeArrayImages[w]+'" > <img src="'+alternativeArrayImages[w]+'" /> </li>');
        }
    } else {
        imageDiv_1 = imageDiv_1.concat('<li data-thumb="'+defaultImageGet+'" > <img src="'+defaultImageGet+'" /> </li>');
    }
    $( "#lightSlider" ).append(imageDiv_1);
    
    var slider = $('#lightSlider').lightSlider({
        gallery: true,
        item: 1,
        loop:true,
        slideMargin: 0,
        thumbItem: 5,
        currentPagerPosition: 'middle',
        onSliderLoad: function (el) {
            el.find('li').zoom();
        }
    });
    slider.goToSlide(3);
});
</script>
<!--new alternative image script lightslider 07052023 start-->

@endsection