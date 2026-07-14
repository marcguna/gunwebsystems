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
            Client Product Permission
            <small>Create</small>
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
                        <h3 class="box-title">Client Product Permission</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="#" method="post">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="box-body">


                            <div class="form-group">
                                <label for="exampleInputEmail1">Product Permission Discount</label>
                                <input type="text" class="form-control" id="clpp_discount" name="clpp_discount" placeholder="Enter Product Permission Discount">
                            </div>
                            <div class="col-md-12">
                            <div class="card card-default">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label>Multiple</label>
                                                <select class="duallistbox" multiple="multiple">
                                                    <option>Alabama</option>
                                                    <option>Alaska</option>
                                                    <option>California</option>
                                                    <option>Delaware</option>
                                                    <option>Tennessee</option>
                                                    <option>Texas</option>
                                                    <option>Washington</option>
                                                </select>
                                            </div>
                                            <!-- /.form-group -->
                                        </div>
                                        <!-- /.col -->
                                    </div>
                                    <!-- /.row -->
                                </div>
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
