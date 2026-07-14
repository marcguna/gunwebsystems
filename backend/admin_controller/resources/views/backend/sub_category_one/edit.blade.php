@extends('layouts.mainBackend')

@section('content')
    <section class="content-header">
        <h1>
            Sub Category One
            <small>Edit</small>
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
                        <h3 class="box-title">Sub Category One Edit</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('SubCategoryOneCont.update',$sub_category_one->id)}}" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        @method('PUT')
                        <div class="box-body">

                            <div class="form-group">
                                <label for="exampleInputEmail1">Top Level Category</label>
                                <select class="form-control" id="suco_top_cat_id" name="suco_top_cat_id">
                                    @foreach($topLevelCategory as $topLevelCate)
                                        <option value="{{$topLevelCate->id}}"
                                                @if($topLevelCate->id == $sub_category_one->suco_top_cat_id)
                                                selected
                                            @endif
                                        >{{$topLevelCate->tolc_name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Sub Category One Name</label>
                                <input type="text" class="form-control" id="suco_name" name="suco_name" value="{{$sub_category_one->suco_name}}" placeholder="Enter Sub Category One Name">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Sub Category One Type</label>
                                <select class="form-control" id="suco_type" name="suco_type">
                                    <option @if($sub_category_one->suco_type=="User Define Category") selected @endif>User Define Category</option>
                                    <option @if($sub_category_one->suco_type=="Product Category") selected @endif disabled>Product Category</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputFile">Sub Category One Image Upload</label>
                                <input type="file" id="suco_image" name="suco_image" accept="image/x-png,image/jpeg">
                                <img src="{{asset("subcategoryone/".$sub_category_one->suco_image)}}" width="50" height="50">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Sub Category One Position</label>
                                <input type="text" class="form-control" id="suco_position" name="suco_position" value="{{$sub_category_one->suco_position}}" placeholder="Enter Sub Category One Possition">
                            </div>
                            
                            <div class="form-group">
                                <label for="exampleInputEmail1">Sub Cate One Title</label>
                                <input type="text" class="form-control" id="suco_title_tag" name="suco_title_tag" placeholder="Enter Title Tag" value="{{$sub_category_one->suco_title_tag}}">
                            </div>
                            
                            <div class="form-group">
                                <label for="exampleInputEmail1">Sub Cate One H1 Tag</label>
                                <input type="text" class="form-control" id="suco_h1_tag" name="suco_h1_tag" placeholder="Enter H1 Tag" value="{{$sub_category_one->suco_h1_tag}}">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Sub Cate One H2 Tag</label>
                                <input type="text" class="form-control" id="suco_h2_tag" name="suco_h2_tag" placeholder="Enter H2 Tag" value="{{$sub_category_one->suco_h1_tag}}">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Meta Description</label>
                                <textarea class="form-control" id="suco_meta_desci" name="suco_meta_desci" placeholder="Enter Meta Description" rows="5">{{$sub_category_one->suco_meta_desci}}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Meta Keywords</label>
                                <textarea class="form-control" id="suco_meta_key" name="suco_meta_key" placeholder="Enter Meta Keywords" rows="5">{{$sub_category_one->suco_meta_key}}</textarea>
                            </div>

                        </div>
                        <!-- /.box-body -->

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
                <!-- /.box -->
            </div>
        </div>
    </section>
@endsection
