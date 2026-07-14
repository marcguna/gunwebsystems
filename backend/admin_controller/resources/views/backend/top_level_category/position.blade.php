<?php
/**
 * Created by PhpStorm.
 * User: Fayaz Mooseen
 * Date: 4/17/2020
 * Time: 9:53 AM
 */
?>
@extends('layouts.mainBackend')

@section('content')

    <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>

    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Top Level Category Position Edition
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Top Level Category Manager</a></li>
            <li class="active">Top Level Category Position List</li>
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
                    <!--<div class="box-header">-->
                    <!--    <a href="{{route('TopLevelCategoryCont.create')}}" class="btn btn-success">Add New Record</a>-->
                    <!--</div>-->
                    <!-- /.box-header -->
                    <form action="{{route('update_position')}}" id="positionForm" method="GET">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        @method('GET')
                    <div class="box-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>

                            <tr class="header">
                                <th>Category ID</th>
                                <th>Category Name</th>
                                <th>Category Type</th>
                                <th>Category Image</th>
                                <th>Category Position</th>
                                <th>New Category Position</th>
                                <th>Frontend Display</th>
                               


                            </tr>
                            </thead>
                            <tbody>
                           
                            
                        
                                        
                            @foreach($topLevelCategory as $topLeCate)

                            <tr>
                                <td>{{$topLeCate->topcateId}}</td>
                                <td>{{$topLeCate->tolc_name}}</td>
                                <td>{{$topLeCate->tolc_type}}</td>

                                @if($topLeCate->tolc_image!='' && file_exists("public/TopCategory/".$topLeCate->tolc_image))
                                    <td><img src="{{asset('public/TopCategory/'.$topLeCate->tolc_image)}}" width="50" height="50"></td>
                                @else
                                    <td><img src="{{asset('https://www.mypromosearch.com.au/vcquotesystem/resources/product_images/'.$topLeCate->suco_image)}}" width="50" height="50"></td>
                                @endif

                                <td>{{$topLeCate->tolc_position}}</td>
                                
                                    <script>
                                        $(document).ready(function() {
                                            $('#position{{$topLeCate->topcateId}}').on('input', function() {
                                                this.value = this.value.replace(/[^0-9]/g, '');
                                            });
                                        });
                                    </script>
                                
                                <td>
                                    
                                        <input type="hidden" name="tcatId[]" id="positionId" value="{{ $topLeCate->topcateId }}">
                                        <input type="text" class="form-control" name="position[]" id="position{{$topLeCate->topcateId}}" value="{{$topLeCate->tolc_position}}" style="width:75px!important;text-align:center;">
                                        
                                        <!--<span class="input-group-btn">-->
                                        <!--    <button type="button" class="btn btn-info btn-flat add_button_qty" style="margin-top: 5px;margin-left: 1px;width: 74px;" data-toggle="modal" data-target="#modal-default{{$topLeCate->topcateId}}">Update</button>-->
                                        <!--</span>-->
                                    
                                </td>
                                <td>{{$topLeCate->tolc_display}}</td>
                                
                            </tr>
                            
                            @endforeach
                            
                            </tbody>
                        </table>
                    </div>
                    <!-- /.box-body -->
                        <div class="box-header">
                            <button type="submit" id="positionBtn" class="btn btn-success pull-right">Update Positions</button>
                        </div>
                    </form>
                    <!-- /.box-header -->
                </div>
                <!-- /.box -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </section>
    <!-- /.content -->
    
    @foreach($topLevelCategory as $topLeCate)
    
        <script>
            $(document).ready(function() {
                $('#positions{{$topLeCate->topcateId}}').on('input', function() {
                   this.value = this.value.replace(/[^0-9]/g, '');
               });
            });
        </script>
    
    <div class="modal fade" id="modal-default{{$topLeCate->topcateId}}" style="display: none;">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span></button>
                <h4 class="modal-title">Singel Category Position Update</h4>
              </div>
               <form action="{{route('TopLevelCategoryCont.show',$topLeCate->topcateId)}}" method="GET"> 
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    @method('GET')
                  <div class="modal-body">
                        <p>{{ $topLeCate->tolc_name }}</p>
                        <input type="hidden" name="tcatId[]" id="positionId" value="{{ $topLeCate->topcateId }}">
                        <input type="text" class="form-control" name="position" id="positions{{ $topLeCate->topcateId }}" value="{{$topLeCate->tolc_position}}">
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                  </div>
              </form>
            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
    </div>
    @endforeach
    
    <script>
      $(document).ready(function() {
        $('#example1').dataTable({
            "bPaginate": false,
            "bLengthChange": false,
            "bFilter": false,
            "bInfo": false,
            "bAutoWidth": true });
        });
    </script>
    
    
    
@endsection