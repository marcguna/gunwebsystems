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
            Top Level Category Manager
            <small>Creation</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Category</a></li>
            <li class="active">Top Level Category Creation</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <!-- left column -->
            <div class="col-md-6">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Top Level Category Creation</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('TopLevelCategoryCont.store')}}" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Category Name</label>
                                <input type="text" class="form-control" id="tolc_name" name="tolc_name" placeholder="Enter Category Name">
                            </div>

                            <div class="form-group">
                                <label>Sub Category One</label>
                                <select class="form-control select2" multiple="multiple" data-placeholder="Select Sub Category One" id="suco_id" name="suco_id[]" style="width: 100%;">
                                    @foreach($SubCateList as $subCate)
                                        <option value="{{$subCate->id}}">{{$subCate->suco_name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Category Type</label>
                                <select class="form-control" id="tolc_type" name="tolc_type">
                                    <option>User Define Category</option>
                                    <option disabled>Product Category</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputFile">Category Image Upload</label>
                                <input type="file" id="tolc_image" name="tolc_image" accept="image/x-png,image/jpeg">
                            </div>
                            
                            @php
                              $topCateCount = ($topCount->count + 1); 
                            @endphp
                            
                            <div class="form-group">
                                <label for="exampleInputEmail1">Category Position</label>
                                <input type="text" class="form-control" id="tolc_position" name="tolc_position" placeholder="Enter Category Possition" value="{{$topCateCount}}">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Display Frontend</label>
                                <select class="form-control" id="tolc_display" name="tolc_display">
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="exampleInputEmail1">Top Cate Title</label>
                                <input type="text" class="form-control" id="tolc_title_tag" name="tolc_title_tag" placeholder="Enter Title Tag">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Top Cate H1 Tag</label>
                                <input type="text" class="form-control" id="tolc_h1_tag" name="tolc_h1_tag" placeholder="Enter H1 Tag">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Top Cate H2 Tag</label>
                                <input type="text" class="form-control" id="tolc_h2_tag" name="tolc_h2_tag" placeholder="Enter H2 Tag">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Meta Description</label>
                                <textarea class="form-control" id="tolc_meta_desci" name="tolc_meta_desci" placeholder="Enter Meta Description" rows="5"></textarea>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Meta Keywords</label>
                                <textarea class="form-control" id="tolc_meta_key" name="tolc_meta_key" placeholder="Enter Meta Keywords" rows="5"></textarea>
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
