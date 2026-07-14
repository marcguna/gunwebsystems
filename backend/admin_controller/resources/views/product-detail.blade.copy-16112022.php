@extends('layouts.mainFronend')

@section('content')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<link href="http://www.jqueryscript.net/css/jquerysctipttop.css" rel="stylesheet" type="text/css">

<!-- CSS alertiry js -->
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css"/>
<!-- Default theme -->
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/default.min.css"/>

<!--zoom image style start here-->
<link rel="stylesheet" media="screen, projection" href="{{asset('frontend_assets/main/gws/assets/css/drift-basic.css')}}">
	<style type="text/css">
		body {
			font-family: Helvetica Neue, Arial, sans;
			/*margin-top: 2em;*/
			/*background: #FAFAFA;*/
		}

		.wrapper {
			margin: 0 auto;
			width: 860px;
		}

		.drift-demo-trigger {
			width: 100%;
			float: left;
		}
		
		.ui-widget select
		{
		    font-size: 12px;
            color: #757575;
		}

		.detail {
			position: relative;
			/*width: 55%;*/
			/*margin-left: 5%;*/
			float: left;
		}

		h1 {
			color: #013C4A;
			margin-top: 1em;
			margin-bottom: 1em;
		}

		/*p {*/
		/*	max-width: 32em;*/
		/*	margin-bottom: 1em;*/
		/*	color: #23637f;*/
		/*	line-height: 1.6em;*/
		/*}*/

		/*p:last-of-type {*/
		/*	margin-bottom: 2em;*/
		/*}*/



		.ix-link {
			display: block;
			margin-bottom: 3em;
		}

		@media (max-width: 900px) {
			.wrapper {
				text-align: center;
				width: auto;
			}

			.detail,
			.drift-demo-trigger {
				float: none;
			}

			.drift-demo-trigger {
				max-width: 100%;
				width: auto;
				margin: 0 auto;
			}

			.detail {
				margin: 0;
				width: auto;
			}

			/*p {*/
			/*	margin: 0 auto 1em;*/
			/*}*/

			.responsive-hint {
				display: none;
			}

			.drift-bounding-box {
				display: none;
			}
		}

		button.w3-button.w3-black.w3-display-right,button.w3-button.w3-black.w3-display-left {
    padding: 0;
    
    
}

	</style>
<!--zoom image end here-->

<style type="text/css">
		body {
			font-family: Helvetica Neue, Arial, sans;
			/*margin-top: 2em;*/
			background: #FAFAFA;
		}

		.wrapper {
			margin: 0 auto;
			width: 860px;
		}

		.drift-demo-trigger {
			width: 100%;
			float: left;
		}

		.detail {
		    position: relative;
            width: 90%;
            margin-left: 5%;
            float: left;
		}

		h1 {
			color: #013C4A;
			margin-top: 1em;
			margin-bottom: 1em;
		}

		p {
			max-width: 32em;
			margin-bottom: 1em;
			color: #23637f;
			line-height: 1.6em;
		}

		p:last-of-type {
			margin-bottom: 2em;
		}

		.ix-link {
			display: block;
			margin-bottom: 3em;
		}

		@media (max-width: 900px) {
			.wrapper {
				text-align: center;
				width: auto;
			}

			.detail,
			.drift-demo-trigger {
				float: none;
			}

			.drift-demo-trigger {
				max-width: 100%;
				width: auto;
				margin: 0 auto;
			}

			.detail {
				margin: 0;
				width: auto;
			}

			p {
				margin: 0 auto 1em;
			}

			.responsive-hint {
				display: none;
			}

			.drift-bounding-box {
				display: none;
			}
		}
		input[type="text"]:focus, input[type="password"]:focus, input[type="number"]:focus, textarea:focus, select:focus {
    border-color: #5da213 !important;
}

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
	</style>
<!--zoom image end here-->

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
</style>


<!--image set start-->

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
.rangeslider {
    display: none;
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
  background-color: #5da213;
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

</style>
<!--customcalc style end-->

<script>
    function setImageToMainPlace(img) {
        $('#mainImagePlace').attr('src', img);
        $('#mainImagePlace').attr('data-zoom', img);
        var encq = window.btoa(img);
        $('#editorLinkTag').attr('href', 'https://promowebsites.com.au/Editor/EditorDemo01/production?ref='+encq);
    }
</script>
<!--image set end-->

@section('seo')

{{--    @php $newKayValue=""; @endphp--}}
{{--    @foreach($pro as $proList)--}}
{{--        @php $keyWords = str_replace(",","",$proList->product_name); $newKayValue .= $keyWords.","; @endphp--}}
{{--    @endforeach--}}

    <title>{{$product->product_name}} | Gun Web Systems Australia</title>
        @php $descri = strip_tags($product->prod_long_description) @endphp
    <meta name="description" content="{{substr(strip_tags($descri), 0, 150)}}">
    <meta name="og:description" property="og:description" content="{{substr(strip_tags($descri), 0, 150)}}">
    <meta name="og:title" property="og:title" content="{{$product->product_name}} | Gun Web Systems Australia">

    <meta name="keywords" content="{{$descri}}">
    <meta name="robots" content="index, follow">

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
                                                        $("#{{$cateList->top_cat_id}}{{$cateList->subCateId}}_plus").hide(250);
                                                        $("#{{$cateList->top_cat_id}}{{$cateList->subCateId}}_minus").show(250);
                                                        $("ul#{{$cateList->top_cat_id}}{{$cateList->subCateId}}").toggle(250);
                                                        $("#mainCategorySelectedValueCounter").val(0);
                                                    } else {
                                                        $("#mainCategorySelectedValueCounter").val(++myCounter);
                                                    }
                                                } else {
                                                    $("#{{$cateList->top_cat_id}}{{$cateList->subCateId}}_plus").hide(250);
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
                                                                $("#{{$cateList->subCateId}}{{$cateList->top_cat_id}}_plus").hide(250);
                                                                $("#{{$cateList->subCateId}}{{$cateList->top_cat_id}}_minus").show(250);
                                                                $("ul#{{$cateList->subCateId}}{{$cateList->top_cat_id}}").toggle(250);
                                                                $("#mainCategorySelectedValueCounter").val(0);
                                                            } else {
                                                                $("#mainCategorySelectedValueCounter").val(++myCounter);
                                                            }
                                                        } else {
                                                            $("#{{$cateList->subCateId}}{{$cateList->top_cat_id}}_plus").hide(250);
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
                $proNAme = explode('/',$product->prod_image1);

                $serverImagePath = 'https://www.mypromosearch.com.au/vcquotesystem/resources/product_images/'.$product->prod_supplier_code.'/'.$proNAme[3];
            @endphp

            <div class="page product-details-page">
                <div class="page-body">
                    <form action="{{route('EnquiryBasket')}}" id="product-details-form" method="post">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div itemscope itemtype="" data-productid="29743">
                            <div class="product-essential">
                                <div class="gallery">
                                    <div class="picture2">
                                        <a href="#" title="{{$product->product_name}}" id="main-product-img-lightbox-anchor-29743">
                                            @if(file_exists("public/".$product->prod_image1))
                                        <div class="pro-img-details">
                                            <div style="position: relative;width:100%;height:100%;border: none;">
                                        			<div class="detail">
                                        			
                                        			<img id="mainImagePlace" class="drift-demo-trigger" data-zoom="{{asset("public/".$product->prod_image1)}}" src="{{asset("public/".$product->prod_image1)}}" alt="Image 1" style="width:100%;height:100%;">
                                        			</div>
                                    	    </div>
                                        </div>
                                                <!--<img id="mainImagePlace" alt="{{$product->product_name}}" src="{{asset("public/".$product->prod_image1)}}" title="{{$product->product_name}}" itemprop="image" />-->
                                            @php
                                            $defaultImage = "public/".$product->prod_image1;
                                            @endphp

                                            @elseif(@GetImageSize($serverImagePath))
                                            <div class="pro-img-details">
                                                <div style="position: relative;width:100%;height:100%;border: none;">
                                            			<div class="detail">
                                            			
                                            			<img id="mainImagePlace" class="drift-demo-trigger" data-zoom="{{asset('https://www.mypromosearch.com.au/vcquotesystem/resources/product_images/'.$product->prod_supplier_code.'/'.$proNAme[3])}}" src="{{asset('https://www.mypromosearch.com.au/vcquotesystem/resources/product_images/'.$product->prod_supplier_code.'/'.$proNAme[3])}}" alt="Image 1" style="width:100%;height:100%;">
                                            			</div>
                                        	    </div>
                                            </div>
                                                <!--<img id="mainImagePlace" alt="{{$product->product_name}}" src="{{asset('https://www.mypromosearch.com.au/vcquotesystem/resources/product_images/'.$product->prod_supplier_code.'/'.$proNAme[3])}}" title="{{$product->product_name}}" itemprop="image" />-->
                                            @else
                                            <img alt="{{$product->product_name}}" src="{{asset('frontend_assets/images/No-image-available.png')}}" title="{{$product->product_name}}" />

                                            @endif

                                            @php
                                                $defaultImage = 'https://www.mypromosearch.com.au/vcquotesystem/resources/product_images/'.$product->prod_supplier_code.'/'.$proNAme[3];

                                            @endphp
                                        </a>

                                    </div>
                                    <textarea id="alternativeImageStore" style="display:none;" >{{ $newAlternativeImageStoreString }}</textarea>
                                    <input type="hidden" id="alternativeImageDisplayCounter" value="4" />
                                    @php
                                                    $startCount=1;$endCount=4;
                                                    $alternativeImages = array($defaultImage);
                                                    if(!empty($alternativeViewList["Result"][0]["imges"])) {

                                                        $newSplidArrayImagename = explode("/", $defaultImage);
                                                        foreach($alternativeViewList["Result"][0]["imges"] as $images) {
                                                            $newSplidArrayAlternativeImagename = explode("/", $images);
                                                            if (end($newSplidArrayImagename) == end($newSplidArrayAlternativeImagename)) {
                                                                $alternativeImagesAfterMerge = $alternativeViewList["Result"][0]["imges"];
                                                                break;
                                                            } else {
                                                                $alternativeImagesAfterMerge = array_merge($alternativeImages, $alternativeViewList["Result"][0]["imges"]);
                                                            }
                                                        }
                                                    } else {
                                                        //$alternativeImagesAfterMerge = $alternativeImages;
                                                    }
                                    if (!empty($alternativeImagesAfterMerge)) {
                                    @endphp

                                    <div class='row'>
                                        <div class='col-md-12'>
                                          <div class="carousel slide media-carousel" id="media">
                                            <div class="carousel-inner" id="alternativeImageLinkSlider">

                                                @foreach($alternativeImagesAfterMerge as $images)

                                                @php
                                                    if($startCount==1) {
                                                @endphp

                                              <div class="item  active" >
                                                <div class="row" style=" margin: auto; ">

                                                @php
                                                    }
                                                @endphp

                                                  <div class="col-md-3 alt-img" >
                                                    <img alt="" class="thumbnail" src="{{$images}}" onclick="setImageToMainPlace(this.src)">
                                                  </div>
                                                 

                                                    @php
                                                        if ($endCount == sizeof($alternativeImagesAfterMerge) && $startCount==$endCount) {
                                                            print_r('</div></div>');
                                                        } else {
                                                            if($startCount==$endCount) {
                                                                print_r('</div></div><div class="item"><div class="row">');
                                                                $endCount += 4;
                                                            }
                                                            if ($startCount==sizeof($alternativeImagesAfterMerge)){
                                                                print_r('</div></div>');
                                                            }
                                                        }
                                                        $startCount++;
                                                    @endphp
                                                @endforeach

                                            </div>
                                            <a data-slide="prev" href="#media" class="left carousel-control">‹</a>
                                            <!--<a data-slide="next" href="#media" class="right carousel-control" style="display: {}">›</a>-->
                                            <a data-slide="next" href="#media" class="right carousel-control" id="moreImageLoadBtn" >›</a>
                                          </div>
                                        </div>
                                    </div>
                                    @php } @endphp
                                </div>
                                <div class="overview">
                                    <div class="product-name">
                                        <h1 itemprop="name">
                                            {{$product->product_name}}
                                        </h1>
                                        <input type="hidden" name="proCode" value="{{$product->prod_product_code}}">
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
                                    
                                    
                                    @if($decorationlist!=NULL)
                                        <div class="product-name">
                                             <br/>
                                             <h5><b>Decoration Option:</b></h5>
                                            <select style="width:45%;" id="decoration" name="decoration[]" data-placeholder="Begin typing a name to filter..." multiple class="chosen-select" required>
                                                <option value="">Select Decoration</option>
                                                @foreach($decorationlist as $decoration => $values)
                                                    <option value="{{$decoration}}">{{$values["decoration_name"]}} - {{$values["decoration_code"]}}</option>
                                                @endforeach
                                            </select>
                                            <input type="hidden" name="DecprodCode" id="DecprodCode" value="{{$product->prod_product_code}}">
                                        </div>
                                    @endif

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
                                                        <th align="left">Price From : <span id="fromPrice" style="font-size: 12px!important;">${{$finalTot}}</span></th>



                                                </tr>

                                                <tr>
{{--                                                    <td align="left">Select</td>--}}


                                                        <td align="left"><input type="hidden" name="qty_price[]" value="{{$MinQty->qty}}-{{$finalTot}}"></td>


                                                </tr>
                                                </tbody>
                                            </table>
                                            @endif

                                                <input type="hidden" name="qty_price[]" value="{{$MinQty->qty}}-{{$product->prod_from_price}}">

                                                @if(($sysQtyPrice->sysm_value!='off' || $product->prod_buy_now=='1' || $product->supp_buy_now=='1'))
                                                <table border="0" cellspacing="1" cellpadding="0" class="table" id="customers" style="font-size: 14px !important;">
                                                    <thead>
                                                    <tr>
                                                        <th align="center">Quantity</th>

                                                        @foreach($qtyDetail as $qtbr)
                                                            <th align="center"> {{$qtbr->quab_quantity}}</th>
                                                        @endforeach

                                                    </tr>
                                                    </thead>
                                                    <tbody>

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
                                    <div id="quickTab-reviews" aria-labelledby="ui-id-3" class="ui-tabs-panel ui-widget-content ui-corner-bottom" role="tabpanel" style="display: none;" aria-expanded="false" aria-hidden="true" aria-live="polite">
                                        <div class="product-reviews-page" id="updateTargetId">
                                            <form action="{{route('QuickQuoteEmail')}}" method="get" id="form">
                                            <div class="write-review">
                                                <div class="form-fields">
                                                    <div class="inputs">
                                                        <label for="QuickQuote_FullName">Full name</label>
                                                        <input type="text" value="" placeholder="Full name" name="QuickQuote_FullName" id="QuickQuote_FullName" data-val-required="Enter your name" data-val="true" class="contact_tab_fullname review-title" required>

                                                    </div>
                                                    <div class="inputs">
                                                        <label for="QuickQuote_Email">Email</label>
                                                        <input type="text" value="" placeholder="Email" name="QuickQuote_Email" id="QuickQuote_Email" data-val-required="Enter email" data-val-email="Wrong email" data-val="true" class="contact_tab_email review-title" required>

                                                    </div>
                                                    <div class="inputs">
                                                        <label for="QuickQuote_Quantity">Quantity</label>
                                                        <input type="hidden" name="proCode" value="{{$product->prod_product_code}}">
                                                        <input type="hidden" name="proSeo" value="{{$product->prod_seo_title}}">
                                                        <input type="hidden" name="proName" value="{{$product->product_name}}">
                                                        <input type="text" value="" placeholder="Quantity" name="QuickQuote_Quantity" id="QuickQuote_Quantity" data-val-required="Enter Quantity" data-val="true" class="contact_tab_email review-title" required>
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
                                                        <input type="text" value="" placeholder="Company" name="QuickQuote_Company" id="QuickQuote_Company" data-val-required="Enter Company" data-val="true" class="contact_tab_email review-title" required>

                                                    </div>
                                                    <div class="inputs">
                                                        <label for="QuickQuote_State">State</label>
                                                        <input type="text" value="" placeholder="State" name="QuickQuote_State" id="QuickQuote_State" data-val-required="Enter State" data-val="true" class="contact_tab_email review-title" required>

                                                    </div>
                                                    <div class="inputs">
                                                        <label for="QuickQuote_TelNumber">Tel Number</label>
                                                        <input type="text" value="" placeholder="Tel Number" name="QuickQuote_TelNumber" id="QuickQuote_TelNumber" data-val-required="Enter TelNumber" data-val="true" class="contact_tab_email review-title" required>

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

                                    <div id="quickTab-AdminOnly" aria-labelledby="ui-id-4" class="ui-tabs-panel ui-widget-content ui-corner-bottom" role="tabpanel" style="display: none;" aria-expanded="false" aria-hidden="true" aria-live="polite">
                                        <div class="write-review" id="contact-us-tab"></br></br>
                                            <p>Product Code: {{$product->prod_product_code}}</p>
                                            <p>Supplier Code: {{$product->prod_supplier_code}}</p>
                                            <p>Supplier Code: {{$product->supp_name}}</p>

                                            <div id="">
                    					<table border="0" cellspacing="1" cellpadding="0" class="table">
                    						<thead>
                    							<tr>
                    								<th align="left">Quantity</th>

                                                    @foreach($qtyDetail as $qtbr)
                    								<th align="left"> {{$qtbr->quab_quantity}}</th>
                                                    @endforeach

                    							</tr>
                    						</thead>
                    						<tbody>

                    							<tr>
                    								<td align="left">Unit Price</td>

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

                                                        <th align="left"> {{$finalTot}}</th>
                                                    @endforeach

                    							</tr>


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

<script>
    $(".chosen-select").chosen({
        no_results_text: "Oops, nothing found!"
    })
</script>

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
<script src="{{asset('frontend_assets/main/gws/assets/js/Drift.js')}}"></script>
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
<script type="text/javascript">

    //var i = 0;
    $( "#decoration" ).change(function() {
        var DecoAPIString = JSON.parse($('#DecoAPIString').val());
        
        var iopiiop = JSON.stringify(DecoAPIString[this.value]);//console.log(iopiiop);
        $.ajax({
            url:"{{ route('getDecoPrice') }}",
            type:"GET",
            data:{'decoList': iopiiop},
            success: function (data)
            {
                // alert(data);
                //document.write(data);
            }
        });
        
    });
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

<!--alternative image - new alternative image load with button clike-->
<script>
$( "#moreImageLoadBtn" ).click(function() {
    var alternativeImageStoreString = $.parseJSON($("#alternativeImageStore").val());
    var alternativeImageDisplayCounter = $("#alternativeImageDisplayCounter").val();
    if(alternativeImageDisplayCounter < alternativeImageStoreString.length){
        console.log(alternativeImageStoreString.length);
        console.log(alternativeImageDisplayCounter);
        
        var returnImgChunk="<div class=\"item\"><div class=\"row\" style=\" margin: auto; \">";
        for(var num = alternativeImageDisplayCounter; num < (Number(alternativeImageDisplayCounter) + 4);num++){
            returnImgChunk += "<div class=\"col-md-3 alt-img\"><img loading=\"lazy\" alt=\"\" class=\"thumbnail\" src=\""+ alternativeImageStoreString[num] +"\" onclick=\"setImageToMainPlace(this.src)\"></div>";
        }
        returnImgChunk += "</div></div>";
        $("#alternativeImageLinkSlider").append(returnImgChunk);
        $("#alternativeImageDisplayCounter").val(num);
        // console.log(alternativeImageStoreString.length);
    }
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
        
       
            $.ajax({
                url:"{{ route('getThePrice') }}",
                type:"GET",
                data:{prodCode:prodCode,insertQty:insertQty},
                success: function (data)
                {
                    console.log(data);
                    $('#user_qty_price_div').html(data.html);
                },error: function(data){
                    alertify.alert('Minimum Order Quantity', "Minimum order quantity is "+ $('#insertMinQty').val() + ". Please enter a quantity greater than the minimum order quantity", function(){ $("#insert_qty").val($('#insertMinQty').val()); });
                }
            });
    }
</script>

@endsection