@extends('layouts.mainBackend')

@section('content')

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
    
    <script>
        $(document).on('focus', '#catpro_prod_code', function () {
            $(this).select2({
                width: '100%',
                minimumInputLength: 1,
                ajax: {
                    url: "{{ route('get-products') }}",
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        console.log('Sending:', params.term);
                        return {
                            term: params.term // 🔥 IMPORTANT
                        };
                    },
                    processResults: function (data) {
                        console.log('Received:', data);
                        return {
                            results: data
                        };
                    }
                }
            });
        });
    </script>

    <section class="content-header">
        <h1>
            Product Category
            <small>Creation</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Product</a></li>
            <li class="active">Product Category Creation</li>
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
                    <form role="form" action="{{route('CategoryProductCount.store')}}" method="post">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="box-body">

                            <div class="col-md-6">

                                <div class="box-header with-border">
                                    <h3 class="box-title">Product Category Creation</h3>
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputEmail1">Product</label>
                                    <select class="form-control" id="catpro_prod_code" name="catpro_prod_code"></select>
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputEmail1">Sub Category One</label>
                                    <select class="form-control" id="prod_sub_category_one" name="catpro_sub_cat_one">
                                        <option>Select Sub Category One</option>
                                        @foreach($subcateone as $sucateone)
                                            <option value="{{$sucateone->id}}">{{$sucateone->suco_name}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputEmail1">Sub Category Two</label>
                                    <select class="form-control" id="prod_sub_category_two" name="catpro_sub_cat_two">
                                        <option>Select Sub Category One</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputEmail1">Category Order</label>
                                    <input type="text" class="form-control" id="catpro_order " name="catpro_order" placeholder="Enter Product Category Order">
                                </div>

                            </div>

                        </div>
                        <!-- /.box-body -->

                        <div class="box-footer">
                            <a href="{{route('ProductCount.create')}}" class="btn btn-success pull-right">Completed</a>
                            <button type="submit" class="btn btn-primary pull-right" style="margin-right: 30px;">Add Record</button>
                        </div>

                    </form>
                </div>
                <!-- /.box -->
            </div>
        </div>
    </section>

@endsection
