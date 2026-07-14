@extends('layouts.mainFronend')

@section('content')
   <style type="text/css">
       .item-box .picture {
    box-shadow: none !important;
}
    h2.title {
    text-align: center !important;
}

@media (min-width: 1280px)
{
    .master-column-wrapper 
    {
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
  margin-top: 125px;
  line-height: 1.5;
  padding-right: 2px;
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
  margin-top: 125px;
  line-height: 1.5;
  padding-left: 2px;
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
    background: {{$Site_Settings->site_common_color}} !important;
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
.category-item div.picture {
    display: none;
}
.item-box {
    margin-bottom: 0px !important;
    margin-top: 0 !important;
}
.about div {
    width: 90% !important;
}
}
       #headerMenuParent {
           margin: 0 0 0 !important;
       }

img.middle-area-cat {
    /*width: fit-content !important;*/
    /*height: -webkit-fill-available !important;*/

    width: 350px !important;
    height: 350px !important;
}
a.left.carousel-control,a.right.carousel-control  {
    line-height: 18;
}

   </style>

   <!--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">-->
  <!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>-->
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

@section('seo')
    <title>Home | {{$Site_Settings->site_name}}</title>
    @php $descri = strip_tags($Content->cont_content_area) @endphp
    <meta name="description" content="{{substr(strip_tags($descri), 0, 150)}}">
    <meta name="og:description" property="og:description" content="{{substr(strip_tags($descri), 0, 150)}}">
    <meta name="og:title" property="og:title" content="Home | {{$Site_Settings->site_name}}">

    @php $newKayValue=""; @endphp
    @foreach($topCateList as $TopC)
        @php $keyWords = str_replace(",","",$TopC->tolc_name); $newKayValue .= $keyWords.","; @endphp
    @endforeach
    <meta name="keywords" content="{{$newKayValue}}">
    <meta name="robots" content="index, follow">
    
    <link rel="canonical" href="https://promowebsites.com.au/">

@endsection



<div class="master-wrapper-content">
   <div class="">


  <div class="container-fluid" style=" padding: 0; ">
  <div id="myCarousel" class="carousel slide" data-ride="carousel">
    <!-- Indicators -->
    <ol class="carousel-indicators">
      @foreach($Banner as $key=>$slider)
            @if ($loop->first)
                <li data-target="#myCarousel" data-slide-to="{{$key}}" class="active"></li>
            @else
                <li data-target="#myCarousel" data-slide-to="{{$key}}"></li>
            @endif
      @endforeach
    </ol>

    <!-- Wrapper for slides -->
    <div class="carousel-inner">
        @foreach($Banner as $slider)

                <!-- slider images -->
                    @if ($loop->first)
                        <div class="item active">
                            @else
                                <div class="item image">
                                    @endif
                    @if($slider->bann_link!="")
                      <a href="{{$slider->bann_link}}"><img src="{{asset("public/banner/".$slider->bann_file_name)}}" alt="{{$slider->bann_title}}" style="width:100%;"></a>
                    @else
                      <img src="{{asset("public/banner/".$slider->bann_file_name)}}" alt="{{$slider->bann_title}}" style="width:100%;">
                    @endif
                </div>

         @endforeach
    </div>

    <!-- Left and right controls -->
    <a class="left carousel-control" href="#myCarousel" data-slide="prev">
      <!--<span class="fa fa-chevron-left"></span>-->
      <i class="fa fa-chevron-left"></i>
      <span class="sr-only">Previous</span>
    </a>
    <a class="right carousel-control" href="#myCarousel" data-slide="next">
      <!--<span class="fa fa-chevron-right"></span>-->
      <i class="fa fa-chevron-right"></i>
      <span class="sr-only">Next</span>
    </a>
  </div>
</div>


   </div>
   <div class="master-column-wrapper">
      <div class="center-1">
        <div class="about" style="padding: 32px 175px 0px 175px; text-align:center;">
        <h3 style="text-align: center;">{{$Content->cont_block_name}}</h3>
        {!! $Content->cont_content_area !!}
        </div>
        <br/><br/>

         <div class="page home-page">
            <div class="page-body">
               <div class="category-grid home-page-category-grid">
                  <div class="item-grid">
                      @foreach($topCateList as $TopC)
                          <div class="item-box">
                              <div class="category-item">
                                  <h2 class="title">
                                      <a href="{{route('Category',$TopC->tolc_seo_title)}}" title="{{$TopC->tolc_name}}">
                                          {{$TopC->tolc_name}}
                                      </a>
                                  </h2>
                                  <div class="picture">
                                      <a href="{{route('Category',$TopC->tolc_seo_title)}}" title="{{$TopC->tolc_name}}">
                                          @if($TopC->tolc_image!='' && file_exists('public/TopCategory/'.$TopC->tolc_image))
                                              <img class="middle-area-cat" alt="{{$TopC->tolc_name}}" src="{{asset('public/TopCategory/'.$TopC->tolc_image)}}" title="{{$TopC->tolc_name}}"/>
                                          @else
                                              <img class="middle-area-cat" alt="{{$TopC->tolc_name}}" src="{{asset('https://www.mypromosearch.com.au/vcquotesystem/resources/product_images/'.$TopC->suco_image)}}" title="{{$TopC->tolc_name}}"/>
                                          @endif
                                      </a>
                                  </div>
                              </div>
                          </div>
                      @endforeach

                  </div>
               </div>

            </div>
         </div>

         <div class="container">
              <div class='row'>
                <div class='col-md-12'>
                    <div class="block block-category-navigation">
                        <div class="title" style="width: 26%; margin: auto; background: {{$Site_Settings->site_common_color}};">
                           <strong style=" text-align: center; ">What's Hot!</strong>
                        </div>
                        <div class="listbox">
                           <ul class="list">
                              <li class="">

                              </li>
                           </ul>
                        </div>
                     </div>
                  <div class="carousel slide media-carousel" id="media" data-ride="carousel">
                      <!--<div id="carousel-example" class="carousel slide hidden-xs" data-ride="carousel">-->
                    <div class="carousel-inner">

                    @foreach($Product as $Pro)

                    @if($loop->first)
                      <div class="item active">
                    @else
                      <div class="item">
                    @endif
                        <div class="row">

                            @foreach($Pro as $singlePro)
                                @php
                                    $proNAme = explode('/',$singlePro->prod_image1);
                                @endphp
                                <div class="col-md-4">
                                    <h4 style=" text-align: center; font-weight: 600 !important;">{{$singlePro->product_name}}</h4>
                                    <a class="thumbnail" href="{{route('ProductDetail',$singlePro->prod_seo_title)}}">
                                        @if(file_exists("public/".$singlePro->prod_image1))
                                        <img alt="{{$singlePro->product_name}}" src="{{asset("public/".$singlePro->prod_image1)}}"></a>
                                        @else
                                            <img alt="{{$singlePro->product_name}}" src="{{asset('https://www.mypromosearch.com.au/vcquotesystem/resources/product_images/'.$singlePro->prod_supplier_code.'/'.$proNAme[3])}}" title="{{$singlePro->product_name}}" itemprop="image" /></a>
                                        @endif
                                    <p style=" text-align: center; font-size: 15px;">{{$singlePro->prod_short_description}}</p>
                                    <a href="{{route('ProductDetail',$singlePro->prod_seo_title)}}" class="btn-1">Enquiry Basket</a>
                                </div>
                            @endforeach

                        </div>
                      </div>
                    @endforeach
                    </div>
                    @if(count($Product) > 0)
                    <a data-slide="prev" href="#media" class="left carousel-control">‹</a>
                    <a data-slide="next" href="#media" class="right carousel-control">›</a>
                    @endif
                  </div>
                </div>
              </div>
            </div>
         </div>

          @foreach($footer as $foot)
              <img src="{{asset("public/banner/".$foot->bann_file_name)}}" alt="{{$foot->bann_title}}" style="width: 100%;">
          @endforeach
   </div>
</div>

<script>
var myIndex = 0;
carousel();

function carousel() {
  var i;
  var x = document.getElementsByClassName("mySlides");
  for (i = 0; i < x.length; i++) {
    x[i].style.display = "none";
  }
  myIndex++;
  if (myIndex > x.length) {myIndex = 1}
  x[myIndex-1].style.display = "block";
  setTimeout(carousel, 9000);
}


$(document).ready(function() {
  $('#media').carousel({
    pause: false,
    interval: 900,
  });
   $('.carousel').carousel({
                interval: 1000
            })
});
</script>
@endsection
