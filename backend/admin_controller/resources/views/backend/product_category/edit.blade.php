@extends('layouts.mainBackend')

@section('script')

    <script type="text/javascript">
        $(document).ready(function(){
            // Department Change
            $('#prod_top_category').change(function(){
                // Department id
                var id = $(this).val();
                //alert(id);
                // Empty the dropdown
                $('#prod_sub_category_one').find('option').not(':first').remove();
                // AJAX request
                $.ajax({
                    url: "{{ route('CategoryProductCount/show') }}?topCate=" + id,
                    type: 'get',
                    dataType: 'json',
                    success: function(response){
                        //alert(response);
                        $('#prod_sub_category_one').html(response.html);
                    }
                });
            });
        });
    </script>

    <script>
        $(document).ready(function () {
            // Department Change
            $('#prod_sub_category_one').change(function(){
                // Department id
                var id = $(this).val();
                // Empty the dropdown
                $('#prod_sub_category_two').find('option').not(':first').remove();
                // AJAX request
                $.ajax({
                    url: "{{ route('CategoryProductCount/show') }}?subCatOne=" + id,
                    type: 'get',
                    dataType: 'json',
                    success: function(response){
                        //alert(response);
                        $('#prod_sub_category_two').html(response.html);
                    }
                });
            });
        });
    </script>

@endsection

@section('content')

    <section class="content-header">
        <h1>
            Product Category
            <small>Edit</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Product</a></li>
            <li class="active">Product Category Edit</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <!-- left column -->
            <div class="col-md-12">
                <!-- general form elements -->
                <div class="box box-primary">
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('CategoryProductCount.update',$proCate->id)}}" method="post">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        @method('PUT')
                        <div class="box-body">

                            <div class="col-md-6">

                                <div class="box-header with-border">
                                    <h3 class="box-title">Product Category Edit</h3>
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputEmail1">Product</label>
                                    <select class="form-control" id="catpro_prod_code" name="catpro_prod_code">
                                        <option>Select Product</option>
                                        @foreach($product as $proCode)
                                            <option value="{{$proCode->prod_product_code}}"
                                                    @if($proCode->prod_product_code == $proCate->catpro_prod_code)
                                                       selected
                                                    @endif>{{$proCode->product_name}}</option>
                                        @endforeach
                                    </select>
                                </div>

{{--                                <div class="form-group">--}}
{{--                                    <label for="exampleInputEmail1">Top Level Category</label>--}}
{{--                                    <select class="form-control" id="prod_top_category" name="catpro_main_cat_id">--}}
{{--                                        <option>Select Top Level category</option>--}}
{{--                                        @foreach($topcate as $topcate)--}}
{{--                                            <option value="{{$topcate->id}}"--}}
{{--                                                    @if($topcate->id == $proCate->catpro_main_cat_id)--}}
{{--                                                       selected--}}
{{--                                                    @endif>{{$topcate->tolc_name}}</option>--}}
{{--                                        @endforeach--}}
{{--                                    </select>--}}
{{--                                </div>--}}

                                <div class="form-group">
                                    <label for="exampleInputEmail1">Sub Category One</label>
                                    <select class="form-control" id="prod_sub_category_one" name="catpro_sub_cat_one">
                                        <option>Select Top Level Category</option>
                                        @foreach($subcateone as $sucateone)
                                            <option value="{{$sucateone->id}}"
                                                    @if($sucateone->id == $proCate->catpro_sub_cat_one)
                                                    selected
                                                @endif>{{$sucateone->suco_name}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputEmail1">Sub Category Two</label>
                                    <select class="form-control" id="prod_sub_category_two" name="catpro_sub_cat_two">
                                        <option>Select Sub Category One</option>
                                        @foreach($subcatetwo as $sucatetwo)
                                            <option value="{{$sucatetwo->id}}"
                                                    @if($sucatetwo->id == $proCate->catpro_sub_cat_two)
                                                       selected
                                                    @endif>{{$sucatetwo->suct_name}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputEmail1">Category Order</label>
                                    <input type="text" class="form-control" id="catpro_order " name="catpro_order" value="{{$proCate->catpro_order}}" placeholder="Enter Product Category Order">
                                </div>

                            </div>

                        </div>
                        <!-- /.box-body -->

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary pull-right" style="margin-right: 30px;">Add Record</button>
                        </div>

                    </form>
                </div>
                <!-- /.box -->
            </div>
        </div>
    </section>

@endsection

