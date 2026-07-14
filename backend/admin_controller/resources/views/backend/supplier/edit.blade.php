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
            Supplier Manager
            <small>Creation</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Forms</a></li>
            <li class="active">General Elements</li>
        </ol>
    </section>

    @if(session()->has('message'))
        <div class="alert alert-warning">
            {{ session()->get('message') }}
        </div>
    @endif

    <section class="content">
        <div class="row">
            <!-- left column -->
            <div class="col-md-6">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Supplier Creation</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('SupplierCont.update',$supplier->id)}}" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        @method('PUT')
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Supplier Code</label>
                                <input type="text" class="form-control" id="supp_code" name="supp_code" value="{{$supplier->supp_code}}">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Supplier Name</label>
                                <input type="text" class="form-control" id="supp_name" name="supp_name" value="{{$supplier->supp_name}}">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Generic Catalogue Name</label>
                                <input type="text" class="form-control" id="supp_name" name="supp_generic_catalogue" placeholder="Enter Generic Catalogue Name" value="{{$supplier->supp_generic_catalogue}}">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Email</label>
                                <input type="text" class="form-control" id="supp_email" name="supp_email" placeholder="Enter Email Address" value="{{$supplier->supp_email}}">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Telephone</label>
                                <input type="number" class="form-control" id="supp_telephone" name="supp_telephone" value="{{$supplier->supp_telephone}}">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Address1</label>
                                <input type="text" class="form-control" id="supp_address1" name="supp_address1" value="{{$supplier->supp_address1}}">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Address2</label>
                                <input type="text" class="form-control" id="supp_address2" name="supp_address2" value="{{$supplier->supp_address2}}">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Address3</label>
                                <input type="text" class="form-control" id="supp_address3" name="supp_address3" value="{{$supplier->supp_address3}}">
                            </div>
                            
                            <div class="form-group">
                                <label for="exampleInputEmail1">Fax</label>
                                <input type="text" class="form-control" id="supp_fax" name="supp_fax" value="{{$supplier->supp_fax}}">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Product image path <a onclick="functionToSeverPath()" href="java:void();">Server Path</a> or <a onclick="functionToLocalPath()" href="java:void();">Local Path</a></label>
                                <input type="text" class="form-control" id="supp_product_image_path" name="supp_product_image_path" value="{{$supplier->supp_product_image_path}}">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Supplier Margin</label>
                                <input type="text" class="form-control" id="supp_margin" name="supp_margin" value="{{$supplier->supp_margin}}">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Sequence Number</label>
                                <input type="text" class="form-control" id="supp_seq_no" name="supp_seq_no" placeholder="Enter Sequence Number" value="{{$supplier->supp_seq_no}}">
                            </div>
                            
                            <label class="switch" style=" float: left; ">
                                <input type="checkbox" id="supp_api_request" name="supp_api_request" value="1" @if($supplier->supp_api_request=="1") checked=checked @endif>
                                <span class="slider round"></span>
                            </label>
                            
                            <div class="form-check">
                                <!--<input type="radio" class="form-check-input" id="api_request" name="api_request" value="1" checked>-->
                                <label class="form-check-label" for="flexRadioDefault1" style=" margin: 5px 0px 5px 10px; ">Enable API Updates</label>
                            </div></br>
                            
                            <div class="form-group">
                                <img src="{{asset("public/supplier_logo/".$supplier->supp_supplier_logo)}}" width="50" height="50">
                                <label for="exampleInputFile">Supplier Logo Upload</label>
                                <input type="file" class="form-control" id="supp_supplier_logo" name="supp_supplier_logo">
                            </div>


                            <div class="box-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
                <!-- /.box -->
            </div>
        </div>
    </section>
    
    <script>
        function functionToSeverPath()
        {
            document.getElementById("supp_product_image_path").value = "image_server_path";
        }
        
        function functionToLocalPath()
        {
            document.getElementById("supp_product_image_path").value = "image_local_path";
        }
    </script>
    
@endsection
