@extends('layouts.mainBackend')

@section('content')
    <section class="content-header">
        <h1>
            Sub Category Two Manager
            <small>Edit Section</small>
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
                        <h3 class="box-title">Sub Category Two Edit</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('SubCategoryTwoCont.update',$sub_category_two->id)}}" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        @method('PUT')
                        <div class="box-body">

                            <div class="form-group">
                                <label for="exampleInputEmail1">Top Level Category</label>
                                <select class="form-control" id="suct_top_cat_id" name="suct_top_cat_id">
                                    <option>Select Top Level category</option>
                                    @foreach($topcategory as $topcategory)
                                        <option value="{{$topcategory->id}}"
                                                @if($topcategory->id == $sub_category_two->suct_top_cat_id)
                                                  selected
                                            @endif>{{$topcategory->tolc_name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Sub Category One</label>
                                <select class="form-control" id="suct_sub_cat_one_id" name="suct_sub_cat_one_id">
                                    <option>Select Top Level category</option>
                                    @foreach($subcategory as $subcategory)
                                        <option value="{{$subcategory->id}}"
                                                @if($subcategory->id == $sub_category_two->suct_sub_cat_one_id)
                                              selected
                                            @endif>{{$subcategory->suco_name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Sub Category Two Name</label>
                                <input type="text" class="form-control" id="suct_name" name="suct_name" value="{{$sub_category_two->suct_name}}" placeholder="Enter Sub Category One Name">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Sub Category Two Type</label>
                                <select class="form-control" id="suct_type" name="suct_type">
                                    <option @if($sub_category_two->suct_type=="User Define Category") selected @endif>User Define Category</option>
                                    <option @if($sub_category_two->suct_type=="Product Category") selected @endif disabled>Product Category</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputFile">Sub Category Two Image Upload</label>
                                <input type="file" id="suct_image" name="suct_image" accept="image/x-png,image/jpeg">
                                <img src="{{asset("subcategorytwo/".$sub_category_two->suct_image)}}" width="50" height="50">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Sub Category Two Position</label>
                                <input type="text" class="form-control" id="suct_position" name="suct_position" value="{{$sub_category_two->suct_position}}" placeholder="Enter Sub Category One Possition">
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
