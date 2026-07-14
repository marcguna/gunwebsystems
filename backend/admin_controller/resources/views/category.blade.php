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
    <title>{{$breadcrumb->tolc_name}} | {{$Site_Settings->site_name}}</title>

   @if($breadcrumb->tolc_meta_desci!='')
        @php $descri = strip_tags($breadcrumb->tolc_meta_desci) @endphp
        <meta name="description" content="{{substr(strip_tags($descri), 0, 150)}}">
        <meta name="og:description" property="og:description" content="{{substr(strip_tags($descri), 0, 150)}}">
    @else
    @php $descri = strip_tags($breadcrumb->tolc_name) @endphp
        <meta name="description" content="{{substr(strip_tags($descri), 0, 150)}}">
        <meta name="og:description" property="og:description" content="{{substr(strip_tags($descri), 0, 150)}}">
    @endif

    <meta name="og:title" property="og:title" content="{{$breadcrumb->tolc_name}} | {{$Site_Settings->site_name}}">

   @if($breadcrumb->tolc_meta_key!='')
        <meta name="keywords" content="{{strip_tags($breadcrumb->tolc_meta_key)}}">
    @else
        @php $newKayValue=""; @endphp
        @foreach($subCate as $subCateOne)
            @php $keyWords = str_replace(",","",$subCateOne->suco_name); $newKayValue .= $keyWords.","; @endphp
        @endforeach
        <meta name="keywords" content="{{$newKayValue}}">
    @endif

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
                        <button class="btn btn-primary" type="button" style=" background: transparent; color: #000; border: none; font-weight: 600; " id="configreset">RESET</button>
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
                        <input type="hidden" id="mainCategorySelectedValue" value="{{round($breadcrumb->topCatBreadId)}}{{round($breadcrumb->subCateId)}}">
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
                                @if($breadcrumb->topCatBreadId == $cateList->top_cat_id)
                                    <script type="text/javascript">
                                        $(document).ready(function(){
                                            //  $("#mainCategorySelectedValue").val(51); // this is for default tree view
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
                                @else    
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
                                @endif
                                @if($i==0)
                                    <ul class="list">
                                        <li class="">
                                                <span id="showHideMenu" class="{{$cateList->top_cat_id}}{{$cateList->subCateId}}" style=" padding-left: 0; " >
                                                    <i class="fa fa-plus" aria-hidden="true" id="{{$cateList->top_cat_id}}{{$cateList->subCateId}}_plus" style="float:left;padding: 4px 6px;color: #888;font-size: 9px;margin-top: 11px;"></i>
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

                                                    {{-- <ul id="{{$cateList->subCateId}}" style="margin-left: 30px;">--}}
                                                    <i class="fa fa-minus" aria-hidden="true" style="float:left;padding: 4px 6px;color: #888;font-size: 9px;margin-top: 11px;"></i>
                                                    <li class="">
                                                        <a id="showHideMenu2" href="{{route('ProductsList',['mID'=>$cateList->tolc_seo_title,'id'=>$cateList->suco_seo_title])}}">{{$cateList->suco_name}}</a>
                                                    </li>
                                                    {{--                                                </ul>--}}
                                                    {{--                                        </li>--}}
                                                @endif

                                                @else
                                            </ul>
                                            @php
                                                if($breadcrumb->topCatBreadId == $cateList->top_cat_id)
                                                {
                                            @endphp
                                            <script type="text/javascript">
                                                $(document).ready(function(){
                                                    $("#mainCategorySelectedValue").val({{$cateList->subCateId}}{{$cateList->top_cat_id}}); // this is for default tree view
                                                    $("#{{$cateList->subCateId}}{{$cateList->top_cat_id}}_plus").hide(0);
                                                    $("#{{$cateList->subCateId}}{{$cateList->top_cat_id}}_minus").show(250);
                                                    $("span.{{$cateList->subCateId}}{{$cateList->top_cat_id}}").click(function(){
                                                        $(".fa-plus").show();
                                                        $(".fa-minus").hide();
                                                        $("ul.viewSubCatList").hide(250);
                                                        if($("#mainCategorySelectedValue").val() == {{$cateList->subCateId}}{{$cateList->top_cat_id}}){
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
                                                            
                                                        $("#mainCategorySelectedValue").val({{$cateList->subCateId}}{{$cateList->top_cat_id}});
                                                    });
                                                });


                                            </script>
                                            @php 
                                                } else {
                                            @endphp    
                                            <script type="text/javascript">
                                                $(document).ready(function(){
                                                    $("#{{$cateList->subCateId}}{{$cateList->top_cat_id}}").hide();
                                                    $("span.{{$cateList->subCateId}}{{$cateList->top_cat_id}}").click(function(){
                                                        $(".fa-plus").show();
                                                        $(".fa-minus").hide();
                                                        $("ul.viewSubCatList").hide(250);
                                                        if($("#mainCategorySelectedValue").val() == {{$cateList->subCateId}}{{$cateList->top_cat_id}}){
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
                                                            
                                                        $("#mainCategorySelectedValue").val({{$cateList->subCateId}}{{$cateList->top_cat_id}});
                                                    });
                                                });


                                            </script>
                                            @php 
                                                }
                                            @endphp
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
                    <div class="breadcrumb">
                        <ul>
                            <li>
                                <a href="{{route('Home')}}" title="Home">Home</a>
                                <span class="delimiter">/</span>
                            </li>
                            <li>
                                <strong class="current-item">{{$breadcrumb->tolc_name}}</strong>
                            </li>
                        </ul>

                    </div>

                    <h1>{{$breadcrumb->tolc_h1_tag}}</h1>
                    <h2>{{$breadcrumb->tolc_h2_tag}}</h2>
                    <br/>

                    @php
                        $CateGoryID =  request()->route('id');
                    @endphp

                    <div class="page-body">
                        <div class="product-selectors">
                            <div class="product-viewmode">
                                <span>View as</span>
                                <form action="{{route('Category',$CateGoryID)}}" method="get">
                                    <select id="products-viewmode" name="viewmode" onchange="javascript:submit();">
                                        <option value="Grid" @if(session()->get('pageView')=='Grid') selected @endif>Grid</option>
                                        <option value="List" @if(session()->get('pageView')=='List') selected @endif>List</option>
                                    </select>
                                </form>
                            </div>
                            <div class="product-sorting">
                                <span>Sort by</span>
                                <form action="{{route('Category',$CateGoryID)}}" method="get">
                                    <select id="products-orderby" name="orderby" onchange="javascript:submit();">
                                        <option value="">Position</option>
                                        <option value="ASC-n">Name: A to Z</option>
                                        <option value="DESC-n">Name: Z to A</option>
                                    </select>
                                </form>
                            </div>

                            @if(session()->get('perPage')!="")
                                <div class="product-page-size">
                                    <span>Display</span>
                                    <form action="{{route('Category',$CateGoryID)}}" method="get">
                                        <select id="products-pagesize" name="pagesize" onchange="javascript:submit();">
                                            <option value="8" @if(session()->get('perPage')=='8') selected @endif>8</option>
                                            <option value="12" @if(session()->get('perPage')=='12') selected @endif>12</option>
                                            <option value="20" @if(session()->get('perPage')=='20') selected @endif>20</option>
                                            <option value="32" @if(session()->get('perPage')=='32') selected @endif>32</option>
                                        </select>
                                    </form>
                                    <span>{{session()->get('perPage')}} per page</span>
                                </div>
                            @else
                                <div class="product-page-size">
                                    <span>Display</span>
                                    <form action="{{route('Category',$CateGoryID)}}" method="get">
                                        <select id="products-pagesize" name="pagesize" onchange="javascript:submit();">
                                            <option value="8">8</option>
                                            <option value="12" selected>12</option>
                                            <option value="20">20</option>
                                            <option value="32">32</option>
                                        </select>
                                    </form>
                                    <span>{{session()->get('perPage')}} per page</span>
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

                        @if(session()->get('pageView')=='List')
                            <div class="product-list">
                                <div class="item-grid">
                                    @foreach($subCate as $subCateOne)

                                        @php
                                            $proNAme = explode('/',$subCateOne->prod_image1);
                                        
                                            if($subCateOne->supp_product_image_path=="image_server_path")
                                            {
                                                $serverPath = env('server_path').$subCateOne->supp_code.'/'.$proNAme[3];
                                            }else if($subCateOne->supp_product_image_path=="image_local_path")
                                            {
                                                $serverPath = env('local_path').$subCateOne->supp_code.'/'.$proNAme[3];
                                            }
                                        @endphp

                                        <div class="item-box" style="padding: 15px 0 15px; box-shadow: 7px 8px 29px -6px #5f5b5b; width: auto !important;">
                                            <div class="product-item" data-productid="41947">
                                                <div class="picture" style="box-shadow: none;">
                                                    <a href="{{route('ProductsList',['mID'=>$subCateOne->tolc_seo_title,'id'=>$subCateOne->suco_seo_title])}}" title="{{$subCateOne->suco_name}}">
                                                        @if($subCateOne->suco_image!='' && file_exists("subcategoryone/".$subCateOne->suco_image))
                                                            <img alt="{{$subCateOne->suco_name}}" src="{{asset('public/subcategoryone/'.$subCateOne->suco_image)}}" title="{{$subCateOne->suco_name}}"/>
                                                            
                                                        @elseif(@GetImageSize($serverPath))
                                                            <img alt="{{$subCateOne->suco_name}}" src="{{$serverPath}}" title="{{$subCateOne->suco_name}}"/>
                                                            
                                                        @else
                                                            <img alt="{{$subCateOne->suco_name}}" src="{{asset('frontend_assets/images/No-image-available.png')}}" title="{{$subCateOne->suco_name}}" />
                                                        @endif
                                                    </a>
                                                </div>
                                                <h2 class="product-title">
                                                    <a href="{{route('ProductsList',['mID'=>$subCateOne->tolc_seo_title,'id'=>$subCateOne->suco_seo_title])}}">{{$subCateOne->suco_name}}</a>
                                                </h2>

                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else

                        <div class="product-grid">
                            <div class="item-grid">
                                @foreach($subCate as $subCateOne)

                                    @php
                                    
                                        $proNAme = explode('/',$subCateOne->prod_image1);
                                        
                                        if($subCateOne->supp_product_image_path=="image_server_path")
                                        {
                                            $serverPath = env('server_path').$subCateOne->supp_code.'/'.$proNAme[3];
                                        }else if($subCateOne->supp_product_image_path=="image_local_path")
                                        {
                                            $serverPath = env('local_path').$subCateOne->supp_code.'/'.$proNAme[3];
                                        }
                                    @endphp

                                    <div class="item-box">
                                        <div class="product-item" data-productid="52767">
                                            <div class="picture">
                                                <a href="{{route('ProductsList',['mID'=>$subCateOne->tolc_seo_title,'id'=>$subCateOne->suco_seo_title])}}" title="{{$subCateOne->suco_name}}">
                                                    @if($subCateOne->suco_image!='' && file_exists("subcategoryone/".$subCateOne->suco_image))
                                                            <img alt="{{$subCateOne->suco_name}}" src="{{asset("subcategoryone/".$subCateOne->suco_image)}}" title="{{$subCateOne->suco_name}}"/>
                                                            
                                                       @elseif(@GetImageSize($serverPath))
                                                            <img alt="{{$subCateOne->suco_name}}" src="{{$serverPath}}" title="{{$subCateOne->suco_name}}"/>
                                                            
                                                        @else
                                                            <img alt="{{$subCateOne->suco_name}}" src="{{asset('frontend_assets/images/No-image-available.png')}}" title="{{$subCateOne->suco_name}}" />
                                                        @endif
                                                </a>
                                                <h2 class="product-title">
                                                    <p>{{$subCateOne->suco_name}}</p>
                                                </h2>
                                            </div>
                                            <div class="details">
                                                <div class="add-info">
                                                    <div class="prices"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                        {{  $subCate->links('vendor.pagination.default') }}
                    </div>
                </div>
            </div>




    </div>

@endsection
