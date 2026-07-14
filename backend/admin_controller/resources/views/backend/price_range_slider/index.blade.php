@extends('layouts.mainBackend')

@section('content')
    <section class="content-header">
        <h1>
            Price Range Slider
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Price Range Slider</a></li>
            <li class="active">Price Range Slider</li>
        </ol>
    </section>

    <section class="content">

        <div class="box-body">
            @if(session('message'))
                <div class="alert alert-success alert-dismissible col-md-6">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h4><i class="icon fa fa-check"></i> Alert!</h4>
                    {{session('message')}}
                </div>
            @endif
        </div>

        <div class="row">
            <!-- left column -->

            <div class="col-md-6">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Price Range Slider </h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('PriceRangeSliderUpdate')}}" method="get">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">

                        <div class="box-body">
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Minimum Price</label>
                                    <input type="number" class="form-control" id="minimum_price" name="minimum_price" placeholder="0" value="{{$pricerange->sysm_def_id}}">
                                </div>
                            </div>
                                
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Maximum Price</label>
                                    <input type="number" class="form-control" id="maximum_price" name="maximum_price" placeholder="500" value="{{$pricerange->sysm_value}}">
                                </div>
                            </div>
                        </div>
                        <!-- /.box-body -->

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary pull-right">Update Price SLider</button>
                        </div>
                    </form>
                </div>
                <!-- /.box -->
            </div>
            
        </div>
    </section>
@endsection