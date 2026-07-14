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
            Sub Category One
            <small>Creation</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Category</a></li>
            <li class="active">Sub Category One</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <!-- left column -->
            <div class="col-md-6">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Sub Category One Creation</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('SubCategoryOneCont.store')}}" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="box-body">

                            <div class="form-group">
                                <label for="exampleInputEmail1">Top Level Category</label>
                                <select class="form-control" id="suco_top_cat_id" name="suco_top_cat_id">
                                    @foreach($topLevelCategory as $topLevelCate)
                                        <option value="{{$topLevelCate->id}}">{{$topLevelCate->tolc_name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Sub Category One Name</label>
                                <input type="text" class="form-control" id="suco_name" name="suco_name" placeholder="Enter Sub Category One Name">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Sub Category One Type</label>
                                <select class="form-control" id="suco_type" name="suco_type">
                                    <option>User Define Category</option>
                                    <option disabled>Product Category</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputFile">Sub Category One Image Upload</label>
                                <input type="file" id="suco_image" name="suco_image" accept="image/x-png,image/jpeg">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Sub Category One Position</label>
                                <input type="text" class="form-control" id="suco_position" name="suco_position" placeholder="Enter Sub Category One Possition">
                            </div>
                            
                            <div class="form-group">
                                <label for="exampleInputEmail1">Sub Cate One Title</label>
                                <input type="text" class="form-control" id="suco_title_tag" name="suco_title_tag" placeholder="Enter Title Tag">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Sub Cate One H1 Tag</label>
                                <input type="text" class="form-control" id="suco_h1_tag" name="suco_h1_tag" placeholder="Enter H1 Tag">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Sub Cate One H2 Tag</label>
                                <input type="text" class="form-control" id="suco_h2_tag" name="suco_h2_tag" placeholder="Enter H2 Tag">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Meta Description</label>
                                <textarea class="form-control" id="suco_meta_desci" name="suco_meta_desci" placeholder="Enter Meta Description" rows="5"></textarea>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Meta Keywords</label>
                                <textarea class="form-control" id="suco_meta_key" name="suco_meta_key" placeholder="Enter Meta Keywords" rows="5"></textarea>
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
