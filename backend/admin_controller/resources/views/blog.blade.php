@extends('layouts.mainFronend')

@section('content')

    <style type="text/css">
        .item-box {
            width: 30% !important;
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

        .item-box .picture {
            box-shadow: none !important;
            border: 1px solid #bdb8b8 !important;
        }
    </style>

@section('seo')

    @php $newKayValue=""; @endphp
    @foreach($blog as $bl)
        @php $keyWords = str_replace(",","",$bl->blog_name); $newKayValue .= $keyWords.","; @endphp
    @endforeach

    <title>Blog | {{$Site_Settings->site_name}}</title>
{{--    @php $descri = strip_tags($Content->cont_content_area) @endphp--}}
    <meta name="description" content="{{substr(strip_tags($newKayValue), 0, 150)}}">
    <meta name="og:description" property="og:description" content="{{substr(strip_tags($newKayValue), 0, 150)}}">
    <meta name="og:title" property="og:title" content="Blog | {{$Site_Settings->site_name}}">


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
            <div class="center-2">
                <div class="page category-page">
                    <div class="breadcrumb">
                        <ul>
                            <li>
                                <a href="{{route('Home')}}" title="Home">Home</a>
                                <span class="delimiter">/</span>
                            </li>
                            <li>
                                <strong class="current-item">Blog</strong>
                            </li>
                        </ul>
                    </div>
                    <div class="page-body">
                        <div class="product-filters">
                        </div>
                        <div class="product-grid">
                            <div class="item-grid">
                                @foreach($blog as $bl)
                                    <div class="item-box">
                                        <div class="product-item">
                                            <div class="picture">
                                                <a href="{{route('BlogDetail',$bl->id)}}" title="{{$bl->blog_name}}">

                                                    @if($bl->blog_thum_image!='' && file_exists('public/Blog/blog_thum_image/'.$bl->blog_thum_image))
                                                        <img alt="" src="{{asset('public/Blog/blog_thum_image/'.$bl->blog_thum_image)}}" title="{{$bl->blog_name}}" />
                                                    @else
                                                        <img alt="" src="{{asset('public/Blog/blog_large_image/'.$bl->blog_large_image)}}" title="{{$bl->blog_name}}" />
                                                    @endif

                                                </a>
                                                <h2 class="product-title">
                                                    <p>{{$bl->blog_heading}}</p>
                                                </h2>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="side-2">
                <div class="block filter-block block-category-navigation">
                    <form action="{{route('SearchProduct')}}" method="get">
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
                        <select id="proPrice" name="proPrice" style=" width: 100%; margin-bottom: 2px;">
                            <option selected="selected" value="">Price Range</option>
                            <option value="1-10">$1 - $10</option>
                            <option value="11-20">$11 - $20</option>
                            <option value="21-30">$21 - $30</option>
                            <option value="31-40">$31 - $40</option>
                            <option value="41-50">$41 - $50</option>
                        </select>
                        <button class="btn btn-primary" type="submit" style="margin-right: 20px; background: #63b2df; border: none;">GO</button>
                        <button class="btn btn-primary" type="submit" style=" background: transparent; color: #000; border: none; font-weight: 600; ">RESET</button>
                    </form>
                </div>
                <div class="block block-category-navigation">
                    <div class="title">
                        <strong>Categories <i class="fa fa-angle-down" class="mobile-icon" style="display:none;"></i></strong>
                    </div>
                    <div class="listbox">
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
                                                $("ul#{{$cateList->top_cat_id}}{{$cateList->subCateId}}").toggle(250);
                                            });
                                        });
    
    
                                    </script>
                                @if($i==0)
                                    <ul class="list">
                                        <li class="">
                                                <span id="showHideMenu" class="{{$cateList->top_cat_id}}{{$cateList->subCateId}}" style=" padding-left: 0; " >
                                                    <i class="fa fa-plus" aria-hidden="true" style="float:left;padding: 4px 6px;color: #888;font-size: 9px;margin-top: 11px;"></i>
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
                                                
                                            <script type="text/javascript">
                                                $(document).ready(function(){
                                                    $("#{{$cateList->subCateId}}{{$cateList->top_cat_id}}").hide();
                                                    $("span.{{$cateList->subCateId}}{{$cateList->top_cat_id}}").click(function(){
                                                        $("ul.viewSubCatList").hide(250);
                                                        $("ul#{{$cateList->subCateId}}{{$cateList->top_cat_id}}").toggle(250);

                                                    });
                                                });


                                            </script>
                                            
                                            <ul class="list">
                                                <li class="">

                                        <span id="showHideMenu" class="{{$cateList->subCateId}}{{$cateList->top_cat_id}}" style=" padding-left: 0; " >
                                            <i class="fa fa-plus" aria-hidden="true" style="float:left;padding: 4px 6px;color: #888;font-size: 9px;margin-top: 11px;"></i>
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

        </div>
    </div>

@endsection
