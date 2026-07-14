@extends('layouts.mainBackend')

@section('content')

<section class="content-header">
        <h1>
            API Requester
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">API</a></li>
            <li class="active">API Requester</li>
        </ol>
    </section>

    <section class="content">

        <div class="box-body">
            @if(!empty($not_found_message))
                <div class="alert alert-danger alert-dismissible col-md-6">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h4><i class="icon fa fa-check"></i> Alert!</h4>
                    {{$not_found_message}}
                </div>
            @endif
            
            @if(!empty($message))
                <div class="alert alert-success alert-dismissible col-md-6">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h4><i class="icon fa fa-check"></i> Alert!</h4>
                    Supplier Code : {{$supplier}} </br>
                    {!! $message !!}
                </div>
            @endif
        </div>

        <div class="row">
            <!-- left column -->

            <div class="col-md-4">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">API Product Requester</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('returnStatus')}}" method="get">
                        <!--<input type="hidden" name="_token" value="{{ csrf_token() }}">-->

                        <div class="box-body">

                            <div class="form-group">
                                <label for="exampleInputEmail1">Supplier</label>
                                <select class="form-control" name="supplier[]" id="supplier" size="30" style="height: 100%;" multiple>
                                    <option>Select Supplier</option>
                                    <option value="all_supplier">All Supplier</option>
                                        @foreach($supplierList as $value)
                                            <option value="{{$value->supp_code}}">{{$value->supp_name}} - {{$value->supp_code}}</option>
                                        @endforeach
                                </select>
                            </div>

                        </div>
                        <!-- /.box-body -->

    <!--var_dump($productList)-->
    <!--var_dump($productList[0]["id"])-->

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary pull-right">Request Data</button>
                        </div>
                    </form>
                </div>
                <!-- /.box -->
            </div>
        </div>
    </section>


@endsection
