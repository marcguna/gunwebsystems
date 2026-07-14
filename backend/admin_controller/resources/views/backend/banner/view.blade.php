<?php
/**
 * Created by PhpStorm.
 * User: Fayaz Mooseen
 * Date: 4/9/2020
 * Time: 12:21 PM
 */
?>
@extends('layouts.mainBackend')

@section('content')

    <meta name="_token" content="{{ csrf_token() }}">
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

    <section class="content-header">
        <h1>
            Banner List
            {{--<small>List</small>--}}
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Banner Manager</a></li>
            <li class="active">Banner list</li>
        </ol>
    </section>
    @if(session()->has('message'))
        <div class="alert alert-success alert-dismissible col-md-6">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <h4><i class="icon fa fa-check"></i> Alert!</h4>
            {{ session()->get('message') }}
        </div>
    @endif
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <!-- /.box -->
                <div class="box">
                    <div class="box-header">
                        <a href="{{route('BannerCont.create')}}" class="btn btn-success">Add New Record</a>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                <table id="example__1" class="table table-bordered table-striped">
                  <thead>
                <tr class="header">
                    <th>Title</th>
                    <th>Description</th>
                    <th>Link</th>
                    <th>Alt Tag</th>
                    <th>Page</th>
                    <th>Order</th>
                    <th>Show / Hide</th>
                    <th>Banner</th>
                    <th>Action</th>
                </tr>
                </thead>
                @foreach($bannerList as $key=>$bann)
                    <tr>
                        <td>{{$bann->bann_title}}</td>
                        <td>{{$bann->bann_description}}</td>
                        <td>{{$bann->bann_link}}</td>
                        <td>{{$bann->bann_alt_tag}}</td>
                        <td>{{$bann->bann_page}}</td>
                        <td>{{$bann->bann_order}}</td>
                        <td>
                            <label class="switch">
                              <input type="checkbox" id="toggle{{$key}}" value="{{$bann->id}}" name="toggle" @if($bann->bann_active=="1") checked=checked @endif >
                              <span class="slider round"></span>
                            </label>
                            
                            <script>
                                  $('#toggle{{$key}}').change(function(){
                                    var mode= $(this).prop('checked');
                                    var id=$( this ).val();
                                    
                                    $.ajax({
                                        url: "{{ route('bannerDisplay') }}",
                                        type:"get",
                                        data:{
                                          mode:mode,
                                          bannId:id
                                        },
                                        success:function(data){
                                            console.log(data);
                                            if(data=='1')
                                                alertify.alert('Success', "Successfully enabled");
                                            else
                                                alertify.alert('Success', "Successfully disabled");
                                        }
                                          
                                        });
                                 });
                                </script>
                        </td>
                        <td><img src="{{"public/banner/".$bann->bann_file_name}}" width="50" height="50"></td>
                        <td>
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>
                                <ul class="dropdown-menu" role="menu">
                                    <li>
                                        <a href="{{ route('BannerCont.edit',$bann->id) }}" title="click for edit" onclick="return confirm('Sure Are You Want To Edit ?')"><span class="fa fa-pencil-square-o"></span> Edit</a>
                                    </li>
                                    <li class="divider"></li>
                                    <li>
                                        <a href="javascript:void(0)" title="click for delete" onclick="$(this).parent().find('form').submit()"><span class="fa fa-trash-o"></span> Delete</a>
                                        <form onsubmit="confirm('Sure Are You Want To Delete ?')" action="{{ route('BannerCont.destroy',$bann->id) }}" method="POST">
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
    <script src="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>
    
    <script>
        $(document).ready( function() {
           $('#example__1').dataTable({
               'stateSave': true,
                'paging'      : true,
            'lengthChange': true,
            'searching'   : true,
            'info'        : true,
            'autoWidth'   : true,
            "pageLength": 25,
              order: [[5, 'asc']]
            })
        })
    </script>
@endsection
