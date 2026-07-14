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
            Banner Manager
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
            <div class="col-md-6">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Banner Creation</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('BannerCont.store')}}" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Banner Title</label>
                                <input type="text" class="form-control" id="bann_title" name="bann_title" placeholder="Enter Banner Title">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputPassword1">Description</label>
                                <textarea class="form-control" name="bann_description" id="bann_description" placeholder="Description"></textarea>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Banner Page Name</label>
                                <select class="form-control" id="bann_page" name="bann_page">
                                    <option>Main Banner</option>
                                    <option>Footer Banner</option>
                                    <option>Client Logo</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">External Banner Link</label>
                                <input type="text" class="form-control" id="bann_link" name="bann_link" placeholder="Enter External Banner Link">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Alt tag</label>
                                <input type="text" class="form-control" id="bann_alt_tag" name="bann_alt_tag" placeholder="Enter External Banner Link">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Banner Order </label>
                                <input type="text" class="form-control" id="bann_order" name="bann_order" placeholder="Enter External Banner Link">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputFile">File input</label>
                                <input type="file" id="bann_file_name" name="bann_file_name">

                                <p class="help-block">Example block-level help text here.</p>
                            </div>
                            {{--<div class="checkbox">
                                <label>
                                    <input type="checkbox"> Check me out
                                </label>
                            </div>
                        </div>--}}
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
