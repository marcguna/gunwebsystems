@extends('layouts.mainFronend')

@section('content')


    <style type="text/css">
        .item-box {
            width: 23%;
            padding: 12px;
        }
        .item-box .prices {
            margin: 28px 0 7px !important;
            min-height: 29px !important;
        }

        @media (max-width: 680px){
            .item-box {
                width: 100% !important;
            }
            .item-box .prices {
                font-size: 19px !important;
            }

        }
    </style>

@section('seo')

    @php $newKayValue=""; @endphp
    @foreach($pro as $proList)
        @php $keyWords = str_replace(",","",$proList->product_name); $newKayValue .= $keyWords.","; @endphp
    @endforeach

    <title>Main Product Search | {{$Site_Settings->site_name}}</title>
    {{--    @php $descri = strip_tags($faqPage->webp_content) @endphp--}}
    <meta name="description" content="{{substr(strip_tags($newKayValue), 0, 150)}}">
    <meta name="og:description" property="og:description" content="{{substr(strip_tags($newKayValue), 0, 150)}}">
    <meta name="og:title" property="og:title" content="Main Product Search | {{$Site_Settings->site_name}}">

    <meta name="keywords" content="{{$newKayValue}}">
    <meta name="robots" content="index, follow">
    
    <link rel="canonical" href="{!! request()->url() !!}">

@endsection

    <div class="master-wrapper-content">
        <div class="ajax-loading-block-window" style="display: none">
            <div class="loading-image">
            </div>
        </div>
        <div class="master-column-wrapper">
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
                <div class="page category-page">
                    <div class="page-body">
                        <div class="product-selectors">
                            <div class="product-viewmode">
                                <span>View as</span>
                                <form action="{{route('MainSearchProduct')}}" method="get">
                                    <input type="hidden" name="proSearch" value="{{ app('request')->input('proSearch') }}">
                                    <select id="products-viewmode" name="viewmode" onchange="javascript:submit();">
                                        <option value="Grid" @if(session()->get('pageView')=='Grid') selected @endif>Grid</option>
                                        <option value="List" @if(session()->get('pageView')=='List') selected @endif>List</option>
                                    </select>
                                </form>
                            </div>
                            <div class="product-sorting">
                                <span>Sort by</span>
                                <form action="{{route('MainSearchProduct')}}" method="get">
                                    <input type="hidden" name="proSearch" value="{{ app('request')->input('proSearch') }}">
                                    <select id="products-orderby" name="orderby" onchange="javascript:submit();">
                                        <option value="">Position</option>
                                        <option value="ASC-n" @if(session()->get('sortName')=='ASC') selected @endif>Name: A to Z</option>
                                        <option value="DESC-n" @if(session()->get('sortName')=='DESC') selected @endif>Name: Z to A</option>
                                        <option value="ASC-p" @if(session()->get('sortPrice')=='ASC') selected @endif>Price: Low to High</option>
                                        <option value="DESC-p" @if(session()->get('sortPrice')=='DESC') selected @endif>Price: High to Low</option>
                                    </select>
                                </form>
                            </div>

                            @if(session()->get('perPage')!="")
                                <div class="product-page-size">
                                    <span>Display</span>
                                    <form action="{{route('MainSearchProduct')}}" method="get">
                                        <input type="hidden" name="proSearch" value="{{ app('request')->input('proSearch') }}">
                                        <select id="products-pagesize" name="pagesize" onchange="javascript:submit();">
                                            <option value="8" @if(session()->get('perPage')=='8') selected @endif>8</option>
                                            <option value="12" @if(session()->get('perPage')=='12') selected @endif>12</option>
                                            <option value="20" @if(session()->get('perPage')=='20') selected @endif>20</option>
                                            <option value="32" @if(session()->get('perPage')=='32') selected @endif>32</option>
                                        </select>
                                    </form>
                                    <span>per page</span>
                                </div>
                            @else
                                <div class="product-page-size">
                                    <span>Display</span>
                                    <form action="{{route('MainSearchProduct')}}" method="get">
                                        <input type="hidden" name="proSearch" value="{{ app('request')->input('proSearch') }}">
                                        <select id="products-pagesize" name="pagesize" onchange="javascript:submit();">
                                            <option value="8">8</option>
                                            <option value="12" selected>12</option>
                                            <option value="20">20</option>
                                            <option value="32">32</option>
                                        </select>
                                    </form>
                                    <span>per page</span>
                                </div>
                            @endif
{{--                            <div class="number-of-returned-products active">--}}
{{--                                <span class="showing-text">Showing</span>--}}
{{--                                <span class="productsPerPage">1 - 30</span>--}}
{{--                                <span class="of-text">of</span>--}}
{{--                                <span class="allProductsReturned">919</span>--}}
{{--                                <span class="results-text">results</span>--}}
{{--                            </div>--}}
                        </div>
                        <div class="product-filters">
                        </div>

                        @if(!$pro->isEmpty())

                            @if(session()->get('pageView')=='List')
                                <div class="product-list">
                                    <div class="item-grid">
                                        @foreach($pro as $proList)
                                            @php
                                                
                                                if($proList->prod_image1!="")
                                                {
                                                    $proNAme = explode('/',$proList->prod_image1);
                                                
                                                    if($proNAme[3]!="")
                                                    {
                                                        if($proList->supp_product_image_path=="image_server_path")
                                                        {
                                                            $serverPath = env('server_path').$proList->prod_supplier_code.'/'.$proNAme[3];
                                                        }else if($proList->supp_product_image_path=="image_local_path")
                                                        {
                                                            $serverPath = env('local_path').$proList->prod_supplier_code.'/'.$proNAme[3];
                                                        }
                                                    }
                                                }else{
                                                     $serverPath = asset('frontend_assets/images/No-image-available.png');
                                                }
                                                
                                            @endphp
                                            <div class="item-box" style="padding: 15px 0 15px; box-shadow: 7px 8px 29px -6px #5f5b5b; width: auto !important;">
                                                <div class="product-item" data-productid="41947">
                                                    <div class="picture" style="box-shadow: none;">
                                                        <a href="{{route('ProductDetail',$proList->prod_seo_title)}}" title="{{$proList->product_name}}">
                                                            @if(@GetImageSize('public/'.$proList->prod_image1))
                                                                <img alt="{{$proList->product_name}}" src="{{asset('public/'.$proList->prod_image1)}}" title="{{$proList->product_name}}" />
                                                            @elseif(@GetImageSize($serverPath))
                                                                <img alt="{{$proList->product_name}}" src="{{$serverPath}}" title="{{$proList->product_name}}" />
                                                            @else
                                                                <img alt="{{$proList->product_name}}" src="{{asset('frontend_assets/images/No-image-available.png')}}" title="{{$proList->product_name}}" />
                                                            @endif
                                                        </a>
                                                    </div>
                                                    <h2 class="product-title">
                                                        <a href="{{route('ProductDetail',$proList->prod_seo_title)}}">{{$proList->product_name}}</a>
                                                    </h2>
                                                    <div class="details">
                                                            @if(($sysfromPrice->sysm_value!='off') || (isset(Auth::user()->user_name)!=''))
                                                                <div class="add-info">
                                                                    @php
                                                                        if($proList->prod_supp_margin!='0.00')
                                                                             {
                                                                                   $totPrice = ($proList->prod_supp_margin * $proList->prod_from_price);
                                                                                   $finalTot = number_format($totPrice,2);

                                                                             }elseif($proList->prod_supp_margin=='0.00' AND $proList->supp_margin!='' AND $proList->supp_margin!='0.00')
                                                                               {
                                                                                   $totPrice = ($proList->supp_margin * $proList->prod_from_price);
                                                                                   $finalTot = number_format($totPrice,2);
                                                                               }else
                                                                           {
                                                                               $totPrice = (1 * $proList->prod_from_price);
                                                                               $finalTot = number_format($totPrice,2);
                                                                           }
                                                                    @endphp
                                                                    <div class="prices">${{$finalTot}}</div>
                                                                    <div class="buttons">
                                                                        <input style="margin-right:5px; font-size:14px;" onclick="window.location.href='{{route('ProductDetail',$proList->prod_seo_title)}}';" type="button" value="Enquiry Basket" class="button-2 product-box-add-to-cart-button"/>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        

                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @else

                            <div class="product-grid">
                                <div class="item-grid">
                                    @foreach($pro as $proList)
                                        @php
                                            if($proList->prod_image1!="")
                                            {
                                                $proNAme = explode('/',$proList->prod_image1);
                                            
                                                if($proNAme[3]!="")
                                                {
                                                    if($proList->supp_product_image_path=="image_server_path")
                                                    {
                                                        $serverPath = env('server_path').$proList->prod_supplier_code.'/'.$proNAme[3];
                                                    }else if($proList->supp_product_image_path=="image_local_path")
                                                    {
                                                        $serverPath = env('local_path').$proList->prod_supplier_code.'/'.$proNAme[3];
                                                    }
                                                }
                                            }else{
                                                $serverPath = 'frontend_assets/images/No-image-available.png';
                                            }
                                        @endphp
                                        
                                        
                                        
                                        <div class="item-box">
                                            <div class="product-item" data-productid="52767">
                                                <div class="picture">
                                                    <a href="{{route('ProductDetail',$proList->prod_seo_title)}}" title="{{$proList->product_name}}">
                                                        @if(@GetImageSize('public/'.$proList->prod_image1))
                                                                <img alt="{{$proList->product_name}}" src="{{asset('public/'.$proList->prod_image1)}}" title="{{$proList->product_name}} 1" />
                                                            @elseif(@GetImageSize($serverPath))
                                                                <img alt="{{$proList->product_name}}" src="{{$serverPath}}" title="{{$proList->product_name}} 2" />
                                                            @else
                                                                <img alt="{{$proList->product_name}}" src="{{asset('frontend_assets/images/No-image-available.png')}}" title="{{$proList->product_name}}" />
                                                            @endif
                                                    </a>
                                                    <h2 class="product-title">
                                                        <p>{{$proList->product_name}}</p>
                                                    </h2>
                                                </div>
                                                <div class="details">
                                                            @if(($sysfromPrice->sysm_value!='off') || (isset(Auth::user()->user_name)!=''))
                                                                <div class="add-info">
                                                                    @php
                                                                        if($proList->prod_supp_margin!='0.00')
                                                                             {
                                                                                   $totPrice = ($proList->prod_supp_margin * $proList->prod_from_price);
                                                                                   $finalTot = number_format($totPrice,2);

                                                                             }elseif($proList->prod_supp_margin=='0.00' AND $proList->supp_margin!='' AND $proList->supp_margin!='0.00')
                                                                               {
                                                                                   $totPrice = ($proList->supp_margin * $proList->prod_from_price);
                                                                                   $finalTot = number_format($totPrice,2);
                                                                               }else
                                                                           {
                                                                               $totPrice = (1 * $proList->prod_from_price);
                                                                               $finalTot = number_format($totPrice,2);
                                                                           }
                                                                    @endphp
                                                                    <div class="prices">${{$finalTot}}</div>
                                                                    <div class="buttons">
                                                                        <input style="margin-right:5px; font-size:14px;" onclick="window.location.href='{{route('ProductDetail',$proList->prod_seo_title)}}';" type="button" value="Enquiry Basket" class="button-2 product-box-add-to-cart-button"/>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                            {{  $pro->links('vendor.pagination.default') }}

                        @else

                            <h2 class="product-title">
                                <p style="font-size:14px;text-align: center;margin-top: 25%;">The product you are search for has not been found.</br> Please try searching again or contact our team for assistance.</p>
                            </h2>

                            <div class="header">
                                <div class="header-lower">
                                    <div class="center" style="max-width: 100%!important;margin: auto;display: grid;">

                                        <div class="search-box store-search-box">
                                            <form id="small-search-box-form" action="{{route('MainSearchProduct')}}" method="get">
                                                <input id="myNewSearchInput001" name="proSearch" class="search-box-text" autocomplete="off" type="text" placeholder="Search store">
                                                <input type="submit" class="button-1 search-box-button" value="Search" />
                                                <ul class="search-drop" id="result001" style="display: none;">

                                                </ul>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        @endif

                    </div>
                </div>
            </div>



        </div>

@endsection
