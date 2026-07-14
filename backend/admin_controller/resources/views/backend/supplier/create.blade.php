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
            <li><a href="#">Supplier</a></li>
            <li class="active">Supplier Manager Creation</li>
        </ol>
    </section>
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
                    <form role="form" action="{{route('SupplierCont.store')}}" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Supplier Code</label>
                                <input type="text" class="form-control" id="supp_code" name="supp_code" placeholder="Enter Supplier Code">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Supplier Name</label>
                                <input type="text" class="form-control" id="supp_name" name="supp_name" placeholder="Enter Supplier Name">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Generic Catalogue Name</label>
                                <input type="text" class="form-control" id="supp_name" name="supp_generic_catalogue" placeholder="Enter Generic Catalogue Name">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Email</label>
                                <input type="text" class="form-control" id="supp_email" name="supp_email" placeholder="Enter Email Address">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Telephone</label>
                                <input type="number" class="form-control" id="supp_telephone" name="supp_telephone" placeholder="Enter Telephone">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Address1</label>
                                <input type="text" class="form-control" id="supp_address1" name="supp_address1" placeholder="Enter Address1">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Address2</label>
                                <input type="text" class="form-control" id="supp_address2" name="supp_address2" placeholder="Enter Address2">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Address3</label>
                                <input type="text" class="form-control" id="supp_address3" name="supp_address3" placeholder="Enter Address3">
                            </div>
                            
                            <div class="form-group">
                                <label for="exampleInputEmail1">Fax</label>
                                <input type="text" class="form-control" id="supp_fax" name="supp_fax" placeholder="Enter Fax">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Product image path <a onclick="functionToSeverPath()" href="java:void();">Server Path</a> or <a onclick="functionToLocalPath()" href="java:void();">Local Path</a></label>
                                <input type="text" class="form-control" id="supp_product_image_path" name="supp_product_image_path" placeholder="Enter Product Img Path">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Supplier Margin</label>
                                <input type="text" class="form-control" id="supp_margin" name="supp_margin" placeholder="Enter Supplier Margin">
                            </div>
                            
                            <div class="form-group">
                                <label for="exampleInputEmail1">Sequence Number </label>
                                <input type="text" class="form-control" id="supp_seq_no" name="supp_seq_no" placeholder="Enter Sequence Number">
                            </div>
                            
                            <label class="switch" style=" float: left; ">
                                <input type="checkbox" id="supp_api_request" name="supp_api_request" value="1" checked>
                                <span class="slider round"></span>
                            </label>
                            
                            <div class="form-check">
                                <!--<input type="radio" class="form-check-input" id="api_request" name="api_request" value="1" checked>-->
                                <label class="form-check-label" for="flexRadioDefault1" style=" margin: 5px 0px 5px 10px; ">Enable API Updates</label>
                            </div></br>
                            
                            <div class="form-group">
                                <label for="exampleInputFile">Supplier Logo Upload</label>
                                <input type="file" class="form-control" id="supp_supplier_logo" name="supp_supplier_logo">
                            </div>
                     
                    </div>
                        <!-- /.box-body -->

                            <div class="box-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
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
