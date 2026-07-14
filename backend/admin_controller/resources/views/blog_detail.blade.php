@extends('layouts.mainFronend')

@section('content')

    @section('blogStyle')

        <!-- Bootstrap core CSS -->
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
        <!-- Custom styles for this template -->
        <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
        <script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
        <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

        <style>
            .header {
                position: relative;
                display: -ms-flexbox;
                display: flex;
                -ms-flex-wrap: wrap;
                flex-wrap: wrap;
                -ms-flex-direction: column;
                flex-direction: column;
                -ms-flex-pack: center;
                justify-content: center;
                min-height: 350px;
                padding-top: 4rem;
                padding-bottom: 4rem;
                color: #fff;
                background-color: #777;
            }
            *, ::after, ::before {
                box-sizing: box;
            }
            h1 {
                font-size: 3.5rem;
                font-weight: 300;
                line-height: 1.1;
            }
            .header h1 a {
                color: #fff;
                text-decoration: none;
            }
            /*********footer*******************/
            . kilimanjaro_area {
                position: relative;
                z-index: 1;
            }
            .foo_top_header_one {
                background-color: #15151e;
                color: #fff;
            }
            .section_padding_100_70 {
                padding-top: 100px;
                padding-bottom: 70px;
            }
            .foo_top_header_one {
                color: #fff;
            }.kilimanjaro_part {
                 margin-bottom: 30px;
             }
            .foo_top_header_one .kilimanjaro_part > h5 {
                color: #fff;
            }
            .kilimanjaro_part h4, .kilimanjaro_part h5 {
                margin-bottom: 30px;
            }
            .kilimanjaro_single_contact_info > p, .kilimanjaro_single_contact_info > h5, .kilimanjaro_blog_area > a, .foo_top_header_one .kilimanjaro_part > p {
                color: rgba(255,255,255,.5);
            }
            p, ul li, ol li {
                font-weight: 300;
            }
            ul {
                margin: 0;
                padding: 0;
            }
            .kilimanjaro_bottom_header_one {
                background-color: #111;
            }
            .section_padding_50 {
                padding: 50px 0;
            }
            .kilimanjaro_bottom_header_one p {
                color: #fff;
                margin: 0;
            }
            p, ul li, ol li {
                font-weight: 300;
            }
            .kilimanjaro_bottom_header_one a {
                color: inherit;
                font-size: 14px;
            }
            a, h1, h2, h3, h4, h5, h6 {
                font-weight: 400;
            }
            .m-top-15 {
                margin-top: 15px;
            }
            ul {
                margin: 0;
                padding: 0;
            }

            .kilimanjaro_widget > li {
                display: inline-block;
            }
            p, ul li, ol li {
                font-weight: 300;
            }
            ol li, ul li {
                list-style: outside none none;
            }
            .kilimanjaro_widget a {
                border: 1px solid #333;
                border-radius: 6px;
                color: #888;
                display: inline-block;
                font-size: 13px;
                margin-bottom: 4px;
                padding: 7px 12px;
            }
            ul {
                margin: 0;
                padding: 0;
            }
            .kilimanjaro_links a {
                border-bottom: 1px solid #333;
                color: rgba(255,255,255,.5);
                display: block;
                font-size: 13px;
                margin-bottom: 5px;
                padding-bottom: 10px;
            }
            .kilimanjaro_links a {
                color: rgba(255,255,255,.5);
                font-size: 13px;
            }
            top-15 {
                margin-top: 15px;
            }
            .foo_top_header_one .kilimanjaro_part > h5 {
                color: #fff;
            }
            .kilimanjaro_part h4, .kilimanjaro_part h5 {
                margin-bottom: 30px;
            }
            .kilimanjaro_social_links > li {
                display: inline-block;
            }
            p, ul li, ol li {
                font-weight: 300;
            }
            .kilimanjaro_social_links a {
                border: 1px solid #333;
                border-radius: 6px;
                color: #888;
                display: inline-block;
                font-size: 13px;
                margin-bottom: 3px;
                padding: 7px 12px;
            }
            .kilimanjaro_blog_area .kilimanjaro_date {
                color: #27ae60;
                font-size: 13px;
                margin-bottom: 5px;
            }
            .kilimanjaro_blog_area > p {
                color: rgba(255,255,255,.5);
                line-height: 1.3;
                margin-bottom: 0;
            }
            .kilimanjaro_works > a {
                display: inline-block;
                float: left;
                position: relative;
                width: 33.33333333%;
                z-index: 1;
            }
            .kilimanjaro_thumb {
                left: 0;
                position: absolute;
                top: 0;
                width: 75px;
            }
            .kilimanjaro_links a i {
                padding-right: 10px;
            }
            img.card-img-top {
                width: 80%!important;
            }
        </style>

    @endsection

@section('seo')
    <title>Blog Detail | {{$Site_Settings->site_name}}</title>
        @php $descri = strip_tags($blogDetail->blog_content) @endphp
        <meta name="description" content="{{substr(strip_tags($descri), 0, 150)}}">
        <meta name="og:description" property="og:description" content="{{substr(strip_tags($descri), 0, 150)}}">
    <meta name="og:title" property="og:title" content="Blog Detail | {{$Site_Settings->site_name}}">

{{--    @php $newKayValue=""; @endphp--}}
{{--    @foreach($blog as $bl)--}}
{{--        @php $keyWords = str_replace(",","",$blogDetail->blog_heading); $newKayValue .= $keyWords.","; @endphp--}}
{{--    @endforeach--}}
    <meta name="keywords" content="{{$blogDetail->blog_heading}}">
    <meta name="robots" content="index, follow">
    
    <link rel="canonical" href="{!! request()->url() !!}">

@endsection

<div class="container" style="margin-bottom: 30px;">
    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4">
                <figure class="article-media-container">
                    <!--<div class="article-meta-date" style="position: absolute;left: 0;bottom: 0;text-align: center;font: 18px/20px &quot;PT Sans&quot;, sans-serif;text-transform: uppercase;background: #333333;border: 0px solid #5b6eb3;color: #fff;font-weight: 700;width: 90px;padding: 9px 0;"></div>-->
                    <img src="{{asset('public/Blog/blog_large_image/'.$blogDetail->blog_large_image)}}" alt="{{$blogDetail->blog_heading}}" style=" width: 85%;">
                </figure>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-body">
                    <h2 style=" font: 700 28px/1 &quot;PT Sans&quot;, sans-serif; margin-bottom: 15px;">{{$blogDetail->blog_heading}}</h2>
                </div>
                <div class="article-content-container" style="text-align: justify;">
                    <p style="text-align: justify;color: #888888;font: 15px/1.5 Arial, sans-serif;font-size: 14px;"></p>

                    <p>{!! $blogDetail->blog_content !!}</p>
                    <p style="margin-top: 25px;"><i class="fa fa-calendar" style="margin-right: 4px; "></i><span>{{Carbon\Carbon::parse($blogDetail->created_at)->formatLocalized('%d')}}</span> {{Carbon\Carbon::parse($blogDetail->created_at)->formatLocalized('%b')}}</p>
                </div>
            </div>
        </div>
    </div>
</div>


    @section('blogScript')
        <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
    @endsection

@endsection
