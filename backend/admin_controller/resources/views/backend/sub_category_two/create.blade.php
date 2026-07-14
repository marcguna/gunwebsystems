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
    <section class="content-header">
        <h1>
            Sub Category Two Manager
            <small>Creation</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Category</a></li>
            <li class="active">Sub Category Two</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <!-- left column -->
            <div class="col-md-6">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Sub Category Two Creation</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('SubCategoryTwoCont.store')}}" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="box-body">

                            <div class="form-group">
                                <label for="exampleInputEmail1">Top Level Category</label>
                                <select class="form-control" id="suct_top_cat_id" name="suct_top_cat_id">
                                    <option>Select Top Level category</option>
                                    @foreach($topcategory as $topcategory)
                                        <option value="{{$topcategory->id}}">{{$topcategory->tolc_name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Sub Category One</label>
                                <select class="form-control" id="suct_sub_cat_one_id" name="suct_sub_cat_one_id">
                                    <option>Select Top Level category</option>

                                </select>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Sub Category Two Name</label>
                                <input type="text" class="form-control" id="suct_name" name="suct_name" placeholder="Enter Sub Category One Name">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Sub Category Two Type</label>
                                <select class="form-control" id="suct_type" name="suct_type">
                                    <option>User Define Category</option>
                                    <option disabled>Product Category</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputFile">Sub Category Two Image Upload</label>
                                <input type="file" id="suct_image" name="suct_image" accept="image/x-png,image/jpeg">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Sub Category Two Position</label>
                                <input type="text" class="form-control" id="suct_position" name="suct_position" placeholder="Enter Sub Category One Possition">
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
