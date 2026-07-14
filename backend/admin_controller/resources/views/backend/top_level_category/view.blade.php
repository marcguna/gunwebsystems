<?php
/**
 * Created by PhpStorm.
 * User: Fayaz Mooseen
 * Date: 4/17/2020
 * Time: 9:53 AM
 */
?>
@extends('layouts.mainBackend')

<script src = "https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    
    <!-- CSS alertiry js -->
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css"/>
    <!-- Default theme -->
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/default.min.css"/>

    <style>
        .switch {
          position: relative;
          display: inline-block;
          width: 60px;
          height: 34px;
        }
        
        .switch input { 
          opacity: 0;
          width: 0;
          height: 0;
        }
        
        .slider {
          position: absolute;
          cursor: pointer;
          top: 0;
          left: 0;
          right: 0;
          bottom: 0;
          background-color: #ccc;
          -webkit-transition: .4s;
          transition: .4s;
        }
        
        .slider:before {
          position: absolute;
          content: "";
          height: 26px;
          width: 26px;
          left: 4px;
          bottom: 4px;
          background-color: white;
          -webkit-transition: .4s;
          transition: .4s;
        }
        
        input:checked + .slider {
          background-color: #2196F3;
        }
        
        input:focus + .slider {
          box-shadow: 0 0 1px #2196F3;
        }
        
        input:checked + .slider:before {
          -webkit-transform: translateX(26px);
          -ms-transform: translateX(26px);
          transform: translateX(26px);
        }
        
        /* Rounded sliders */
        .slider.round {
          border-radius: 34px;
        }
        
        .slider.round:before {
          border-radius: 50%;
        }
    </style>

@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Top Level Category Data Table
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Top Level Category Manager</a></li>
            <li class="active">Top Level Category List</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">

        <div class="box-body">
            @if(session()->has('message'))
                <div class="alert alert-success alert-dismissible col-md-6">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h4><i class="icon fa fa-check"></i> Alert!</h4>
                    {{ session()->get('message') }}
                </div>
            @endif
        </div>

        <div class="row">
            <div class="col-xs-12">
                <!-- /.box -->
                <div class="box">
                    <div class="box-header">
                        <a href="{{route('TopLevelCategoryCont.create')}}" class="btn btn-success">Add New Record</a>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>

                            <tr class="header">
                                <th>Category ID</th>
                                <th>Category Name</th>
                                <th>Category Type</th>
                                <th>Category Image</th>
                                <th>Category Position</th>
                                <th>Frontend Display</th>
                                <!--<th>Buy Now</th>-->
                                <th>Action</th>


                            </tr>
                            </thead>
                            <tbody>
                            @foreach($topLevelCategory as $key=>$topLeCate)

                            <tr>
                                <td>{{$topLeCate->topcateId}}</td>
                                <td>{{$topLeCate->tolc_name}}</td>
                                <td>{{$topLeCate->tolc_type}}</td>

                                @if($topLeCate->tolc_image!='' && file_exists("public/TopCategory/".$topLeCate->tolc_image))
                                    <td><img src="{{asset('public/TopCategory/'.$topLeCate->tolc_image)}}" width="50" height="50"></td>
                                @else
                                    <td><img src="{{asset('frontend_assets/images/No-image-available.png')}}" width="50" height="50"></td>
                                @endif

                                <td>{{$topLeCate->tolc_position}}</td>
                                <td>{{$topLeCate->tolc_display}}</td>
                                
                                <!--<td>-->
                                <!--        <label class="switch">-->
                                <!--          <input type="checkbox" id="toggle{{$key}}" value="{{$topLeCate->topcateId}}" name="toggle" @if($topLeCate->tolc_buy_now=="1") checked=checked @endif >-->
                                <!--          <span class="slider round"></span>-->
                                <!--        </label>-->
                                        
                                <!--        <script>-->
                                <!--              $('#toggle{{$key}}').change(function(){-->
                                <!--                var mode= $(this).prop('checked');-->
                                <!--                var id=$( this ).val();-->
                                                
                                <!--                $.ajax({-->
                                <!--                    url: "{{ route('topCateBuyNow') }}",-->
                                <!--                    type:"get",-->
                                <!--                    data:{-->
                                <!--                      mode:mode,-->
                                <!--                      topCateId:id-->
                                <!--                    },-->
                                <!--                    success:function(data){-->
                                <!--                        console.log(data);-->
                                <!--                        if(data=='1')-->
                                <!--                            alertify.alert('Success', "Buy Now option is successfully enabled");-->
                                <!--                        else-->
                                <!--                            alertify.alert('Success', "Buy Now option is successfully disabled");-->
                                <!--                    }-->
                                                      
                                <!--                    });-->
                                <!--             });-->
                                <!--            </script>-->
                                <!--    </td>-->
                                
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>
                                        <ul class="dropdown-menu" role="menu">
                                            <li>
                                                <a href="{{route('TopLevelCategoryCont.edit',$topLeCate->topcateId)}}" title="click for edit" onclick="return confirm('Sure Are You Want To Edit ?')"><span class="fa fa-pencil-square-o"></span> Edit</a>
                                            </li>
                                            <li class="divider"></li>
                                            <li>
                                                <a href="javascript:void(0)" title="click for delete" onclick="$(this).parent().find('form').submit()"><span class="fa fa-trash-o"></span> Delete</a>
                                                <form onsubmit="confirm('Sure Are You Want To Delete ?')" action="{{ route('TopLevelCategoryCont.destroy',$topLeCate->topcateId) }}" method="POST">
                                                    @method('DELETE')
                                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- /.box-body -->
                </div>
                <!-- /.box -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </section>
    <!-- /.content -->
    
    <script src="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>
    
@endsection
