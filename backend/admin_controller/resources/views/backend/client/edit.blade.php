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
            <small>Edit</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Forms</a></li>
            <li class="active">General Elements</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <!-- left column -->
            <div class="col-md-12">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Client Edit</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('ClientCont.update',$client->id)}}" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        @method('PUT')
                        <div class="box-body">
                            <div class="col-md-6">
                            <div class="form-group">
                                <label for="exampleInputEmail1">First Name</label>
                                <input type="text" class="form-control" id="clie_fname" name="clie_fname" placeholder="Enter First Name" value="{{$client->clie_fname}}">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Last Name</label>
                                <input type="text" class="form-control" id="clie_lname" name="clie_lname" placeholder="Enter Last Name" value="{{$client->clie_lname}}">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Company</label>
                                <input type="text" class="form-control" id="clie_company" name="clie_company" placeholder="Enter Company"  value="{{$client->clie_company}}">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Password</label>
                                <input type="password" class="form-control" id="clie_password" name="clie_password" placeholder="Enter Password" value="{{$client->clie_passward}}">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Email</label>
                                <input type="email" class="form-control" id="clie_email" name="clie_email" placeholder="Enter Email" value="{{$client->email}}" disabled>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Telephone</label>
                                <input type="text" class="form-control" id="clie_telephone" name="clie_telephone" placeholder="Enter Telephone" value="{{$client->clie_telephone}}">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Fax</label>
                                <input type="text" class="form-control" id="clie_fax" name="clie_fax" placeholder="Enter Fax" value="{{$client->clie_fax}}">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Address 1</label>
                                <input type="text" class="form-control" id="clie_address1" name="clie_address1" placeholder="Enter Address" value="{{$client->clie_address1}}">
                            </div>

                            </div>
                            <div class="col-md-6">

                            <div class="form-group">
                                <label for="exampleInputEmail1">Address 2</label>
                                <input type="text" class="form-control" id="clie_address2" name="clie_address2" placeholder="Enter Address" value="{{$client->clie_address2}}">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Address 3</label>
                                <input type="text" class="form-control" id="clie_address3" name="clie_address3" placeholder="Enter Address" value="{{$client->clie_address3}}">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">City</label>
                                <input type="text" class="form-control" id="clie_city" name="clie_city" placeholder="Enter City" value="{{$client->clie_city}}">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">State / Territory / Province</label>
                                <input type="text" class="form-control" id="clie_state" name="clie_state" placeholder="Enter State / Territory / Province" value="{{$client->clie_state}}">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Postcode</label>
                                <input type="text" class="form-control" id="clie_postcode" name="clie_postcode" placeholder="Enter Postcode" value="{{$client->clie_postcode}}">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Country</label>
                                <select name="clie_country" class="form-control">
                                    <option value="">Select Country</option>
                                    @foreach($country as $coun)
                                        <option value="{{$coun->id}}" @if($coun->id==$client->clie_country) selected @endif>{{$coun->name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Newsletter</label>
                                <input type="checkbox"  id="clie_newslatter" name="clie_newslatter" value="1" value="{{$client->clie_company}}">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputFile">Upload Logo</label>
                                <input type="file" id="clie_customer_logo" name="clie_customer_logo">
                                <img src="{{asset("public/client_logo/".$client->clie_customer_logo)}}" width="100" height="100">
                                <p class="help-block">Example block-level help text here.</p>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Client Level</label>
                                <select name="clie_level" class="form-control">
                                    <option value="1" @if($client->clie_level=="1") selected @endif>WholeSaller</option>
                                    <option value="2" @if($client->clie_level=="2") selected @endif >Retailer1</option>
                                    <option value="3" @if($client->clie_level=="3") selected @endif >Retailer2</option>
                                </select>
                            </div>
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
@endsection
