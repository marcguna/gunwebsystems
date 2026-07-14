@extends('layouts.mainFronend')

@section('content')

 <script type="text/javascript" language="JavaScript" src="https://greenpv2-22.gwspromoweb.com.au/promo/js/common.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
    <script src="https://bgrins.github.io/spectrum/spectrum.js"></script>
    <link rel="stylesheet" type="text/css" href="https://bgrins.github.io/spectrum/spectrum.css">

    <style type="text/css">
        .item-box {
            width: 23%;
            padding: 12px;
        }
        .item-box .prices {
            margin: 28px 0 7px !important;
            min-height: 29px !important;
        }

        @media (max-width: 680px)
        {
            .item-box 
            {
                width: 100% !important;
            }
            
            .item-box .prices 
            {
                font-size: 19px !important;
            }
        }
        
    .advanced_search_div {
    background-image: none !important;
    border: 1px solid #dddada;
    max-width: 642px;
    max-height: 550px;
    padding-left: 14px;
    box-shadow: 0px 0px 11px #bcbaba;
}
.advanced_search_div input, .advanced_search_div select {
    float: left;
}
input.comman_button {
    font-size: 15px;
    border-radius: 5px;
    padding: 0 13px !important;
    height: 35px;
    margin-right: 14px;
    width: 40%;
}
.advanced_search_div select,.advanced_search_div input, .advanced_search_div div.rangeslider {
    text-transform: capitalize !important;
    width: 75%;
}

.sp-replacer {
    width: 15%;
    margin-left: 5px !important;
    margin-top: 2px !important;
    border-radius: 100px !important;
    background: #fff !important;
    padding: 5px !important;
}
.sp-preview-inner, .sp-alpha-inner, .sp-thumb-inner,.sp-preview, .sp-alpha, .sp-thumb-el {
    border-radius: 100px;
}

    </style>

@section('seo')

    
    <title>Advanced Search | {{$Site_Settings->site_name}}</title>
     
    <meta name="description" content="">
    <meta name="og:description" property="og:description" content="">
    <meta name="og:title" property="og:title" content="Advanced Search | {{$Site_Settings->site_name}}">

    <meta name="keywords" content="">
    <meta name="robots" content="index, follow">
    
    @php $url = explode('/',request()->url()); @endphp
    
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
            <div class="center-2">
                <div class="page category-page">
                    <div class="page-body">
                        
                        
                        <div class="advanced_search_div">
			<h4>Advanced Search</h4>

			
			
			<div id="form">
					<form action="{{route('AdvanceSearchResult')}}" method="get">
                    <div>
                    <table class="table" style="width: 100%;">
                    	<tbody><tr>
                        <td><label for="product_name">Keywords</label></td>
                        <td><input type="text" name="proName" class="hoverOff" onmouseover="" onmouseout="" id="product_name" size="20" value="" placeholder="Enter keyword(s)">
                        <!--<small>Ex: short sleeve, organic</small>-->
                        </td>
                        </tr>
                        

      <!--                  <tr>-->
      <!--                  <td><label for="category">Top Category</label></td>-->
      <!--                  <td>-->
      <!--                      <select name="topCate">-->
						<!--	<option value="">Top Categories List</option>-->
						<!--	    @foreach($topCate as $topCate)-->
      <!--                              <option value="{{$topCate->id}}">{{$topCate->tolc_name}}</option>-->
      <!--                          @endforeach-->
						<!--    </select>-->
						<!--</td>-->
      <!--                  </tr>-->
                        <tr id="final_sub_category_box">                        
                            <td><label for="category">Sub Category</label></td>
                            <td>
                                <select id="subCate" name="subCate">
                                    <option value="">Sub Categories List</option>
                                @foreach($subCateList01 as $subCateOne01)
                                    <option value="{{$subCateOne01->id}}">{{$subCateOne01->suco_name}}</option>
                                @endforeach
                                </select>
                            </td>
                        </tr>  
                        <tr>
                        <td><label for="range">Range</label></td>
                        <td>
                            <select id="suppCode" name="suppCode">
                                <option value="">Supplier List</option>
    							@foreach($suppList01 as $suppList01)
                                    <option value="{{$suppList01->supp_code}}">{{$suppList01->supp_name}}</option>
                                @endforeach	
						    </select>
						</td>
                        </tr>
                        <tr id="final_sub_category_box">                        
                            <td><label for="category">Gender</label></td>
                            <td>
                                <select id="gender" name="gender">
                                    <option value="">Select Gender</option>
                                    <option>Mens</option>
                                    <option>Womens</option>
                                    <option>Unisex</option>
                                    <option>Youth and Kids</option>
                                    <option>Babies</option>
                                </select>
                            </td>
                        </tr>  
                        <tr>
                            <td><label for="range">Color</label></td>
                            <td>
                                <p>
                                    <input type="text" name="colour" id="colour" class="hoverOff" onmouseover="" onmouseout="" size="20" value="" style=" width: 60%; float: left; "/>
                                    <input type='text' id="showPaletteOnly"/>
                                </p>
                            </td>
                        </tr>
    
                        <!--<tr>-->
                        <!--    <td><label for="price_range">Price Range<label for="range"></td>-->
                        <!--    <td> -->
                        <!--    <div data-role="page">-->
                        <!--    <div data-role="main" class="ui-content">-->
                        <!--        <div class="rangeslider">-->
                        <!--            <p id="amount-advanced" style="text-align: center; font-size: 21px;margin-bottom: 0px !important;color: #000000; font-weight: unset;" ></p>-->
                        <!--            <div id="slider-range-advanced"></div>-->
                        <!--        </div>-->
                        <!--    </div>-->
                        <!--</div>-->
                        <!--<br>-->
                        <!--<input type="hidden" id="priceRangeMinValueInput-advanced" name="range_1_min_advanced" />-->
                        <!--<input type="hidden" id="priceRangeMaxValueInput-advanced" name="range_1_max_advanced" />-->
                        <!--</td>-->
                        <!--</tr>-->
                        
                      
                        <tr>
                        <td><label for="range"></label></td>
                        <td><div id="buttons"><input name="submit" value="Search Product" type="submit" class="comman_button" style=""> 
                        <!--<input type="reset" value="Reset" class="comman_button">-->
                        </div></td>
                        </tr>
                    </tbody></table>
                    
					</div>
                    </form>
			</div>
		</div>  
		
		
		
		
                    </div>
                </div>
            </div>



        </div>
        
                <script>
    // $(document).ready(function(){
$("#showPaletteOnly").spectrum({
    showPaletteOnly: true,
    showPalette:true,
    hideAfterPaletteSelect:true,
    color: '',
change: function(color) {        
        $("#colour").val(color.toName());
    },
    palette:['white', 'red', 'green', 'blue', 'black', 'yellow' , 'Lime', 'pink' , 'orange' ,'brown', 'Gray', 'Ivory'],
});
// });

function printColor(color) {
alert(color.toName());
   //var text = "You chose... " + color.toHexString();    
   //$(".label").text(text);
    
}
</script>

@endsection
