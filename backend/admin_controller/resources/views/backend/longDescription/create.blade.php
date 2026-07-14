<?php
/**
 * Created by PhpStorm.
 * User: Fayaz Mooseen
 * Date: 4/9/2020
 * Time: 12:21 PM
 */
?>
@extends('layouts.mainBackend')

@section('script')
    <script>
        $(document).ready(function(){
            var maxFieldQ = 10; //Input fields increment limitation
            var addButtonQ = $('.add_button_qty'); //Add button selector
            var wrapperQ = $('.field_wrapper_qty'); //Input field wrapper
            var fieldHTMLQ = '<div id="removeClassQty">'+
                                '<div class="col-xs-2"><input type="text" class="form-control" placeholder="Size:" name="keywords[]" style="margin-top: 5px;"></div>' +
                                '<div class="col-xs-2"><input type="text" class="form-control"  name="fontFamily[]" style="margin-top: 5px;"></div>' +
                                '<div class="col-xs-2"><input type="text" class="form-control"  name="fontSize[]" style="margin-top: 5px;"></div>' +
                                '<div class="col-xs-2"><input type="text" class="form-control"  name="fontColor[]" style="margin-top: 5px;"></div>' +
                                '<div class="col-xs-2"><input type="text" class="form-control"  name="fontWieght[]" style="margin-top: 5px;"></div>' +
                                '<div class="col-xs-2"><input type="text" class="form-control" placeholder="1" name="lineBreak[]" style="margin-top: 5px;"><a href="javascript:void(0);" class="btn btn-danger btn-flat remove_button_qty" style="margin-top: -57px;margin-left: 150px;width: 33px;">-</a></div>' +
                             '</div>';

            //New input field html
            var x = 1; //Initial field counter is 1

            //Once add button is clicked
            $(addButtonQ).click(function(){
                //Check maximum number of input fields
                if(x < maxFieldQ){
                    x++; //Increment field counter
                    $(wrapperQ).append(fieldHTMLQ); //Add field html
                }
            });

            //Once remove button is clicked
            $(document).on('click', '.remove_button_qty', function(e){
                e.preventDefault();
                $(this).closest('#removeClassQty').remove(); //Remove field html
                x--; //Decrement field counter
                //alert(x);
            });
        });
    </script>
@endsection

@section('content')

     <style>
            @media (min-width: 992px)
            {
                .col-md-6.field_wrapper_qty {
                    width: 90%!important;
                }
            }
            
    </style>

    <section class="content-header">
        <h1>
            Long Description Keywords
            <small>Creation</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Long Description Keywords</a></li>
            <li class="active">Long Description Keywords Creation</li>
        </ol>
    </section>
    <section class="content">
        <div class="row">
            <!-- left column -->
            <div class="col-md-12">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Long Description Keywords Creation</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('longDescipCount.store')}}" method="post">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        
                        <div class="box-body">
                            
                            <div class="form-group">
                                <label for="exampleInputEmail1">Supplier</label>
                                <select class="form-control" id="supplier_code" name="supplier_code">
                                        <option>Select Supplier</option>
                                    @foreach($supplier as $supp)
                                        <option value="{{$supp->supp_code}}">{{$supp->supp_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-6 field_wrapper_qty">

                                <div class="col-xs-2">
                                    <div class="form-group">
                                        <label>Keywords</label>
                                        <input type="text" class="form-control" placeholder="Size:" name="keywords[]">
                                    </div>
                                </div>
                                
                                <div class="col-xs-2">
                                    <div class="form-group">
                                        <label>Font-Family</label>
                                        <input type="text" class="form-control" name="fontFamily[]">
                                    </div>
                                </div>
                                
                                <div class="col-xs-2">
                                    <div class="form-group">
                                        <label>Font-Size</label>
                                        <input type="text" class="form-control" name="fontSize[]">
                                    </div>
                                </div>
                                
                                <div class="col-xs-2">
                                    <div class="form-group">
                                        <label>Font-Color</label>
                                        <input type="text" class="form-control" name="fontColor[]">
                                    </div>
                                </div>
                                
                                <div class="col-xs-2">
                                    <div class="form-group">
                                        <label>Font-Wieght</label>
                                        <input type="text" class="form-control" name="fontWieght[]">
                                    </div>
                                </div>
                                
                                <div class="col-xs-2">
                                    <div class="form-group">
                                        <label>Line Break</label>
                                        <input type="number" class="form-control" placeholder="1" name="lineBreak[]">
                                        
                                         <span class="input-group-btn">
                                              <a href="javascript:void(0);" class="btn btn-info btn-flat add_button_qty" style="margin-top: -35px;margin-left:150px;">+</a>
                                            </span>
                                        
                                    </div>
                                    
                                   
                                    
                                </div>
                                

                            </div>
                            
                        </div>
                        <!-- /.box-body -->

                            <div class="box-footer">
                                <button type="submit" class="btn btn-primary pull-right">Submit</button>
                            </div>
                    </form>
                </div>
                <!-- /.box -->
            </div>
        </div>
    </section>
@endsection
