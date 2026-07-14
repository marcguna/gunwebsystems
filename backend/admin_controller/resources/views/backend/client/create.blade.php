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
    <section class="content-header">
        <h1>
            Clients
            <small>Create</small>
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
            <div class="col-md-12">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Client Creation</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('ClientCont.store')}}" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="box-body">

                            <div class="col-md-6">
                            <div class="form-group">
                                <label for="exampleInputEmail1">First Name</label>
                                <input type="text" class="form-control" id="clie_fname" name="clie_fname" placeholder="Enter First Name">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Last Name</label>
                                <input type="text" class="form-control" id="clie_lname" name="clie_lname" placeholder="Enter Last Name">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Company</label>
                                <input type="text" class="form-control" id="clie_company" name="clie_company" placeholder="Enter Company">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Password</label>
                                <input type="password" class="form-control" id="clie_password" name="clie_password" placeholder="Enter Password">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Email</label>
                                <input type="email" class="form-control" id="clie_email" name="clie_email" placeholder="Enter Email">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Telephone</label>
                                <input type="text" class="form-control" id="clie_telephone" name="clie_telephone" placeholder="Enter Telephone">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Fax</label>
                                <input type="text" class="form-control" id="clie_fax" name="clie_fax" placeholder="Enter Fax">
                            </div>


                            <div class="form-group">
                                <label for="exampleInputEmail1">Address 1</label>
                                <input type="text" class="form-control" id="clie_address1" name="clie_address1" placeholder="Enter Address">
                            </div>

                            </div>

                            <div class="col-md-6">

                            <div class="form-group">
                                <label for="exampleInputEmail1">Address 2</label>
                                <input type="text" class="form-control" id="clie_address2" name="clie_address2" placeholder="Enter Address">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Address 3</label>
                                <input type="text" class="form-control" id="clie_address3" name="clie_address3" placeholder="Enter Address">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">City</label>
                                <input type="text" class="form-control" id="clie_city" name="clie_city" placeholder="Enter City">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">State / Territory / Province</label>
                                <input type="text" class="form-control" id="clie_state" name="clie_state" placeholder="Enter State / Territory / Province">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Postcode</label>
                                <input type="text" class="form-control" id="clie_postcode" name="clie_postcode" placeholder="Enter Postcode">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Country</label>
                                <select name="clie_country" class="form-control">
                                    <option value="">Select Country</option>
                                    @foreach($country as $coun)
                                        <option value="{{$coun->id}}">{{$coun->name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Newsletter</label>
                                <input type="checkbox"  id="clie_newslatter" name="clie_newslatter" value="1">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputFile">Upload Logo</label>
                                <input type="file" id="clie_customer_logo" name="clie_customer_logo">

                                <p class="help-block">Example block-level help text here.</p>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Client Level</label>
                                <select name="clie_level" class="form-control">
                                    <option value="1">WholeSaller</option>
                                    <option value="2">Retailer1</option>
                                    <option value="3">Retailer2</option>
                                </select>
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
