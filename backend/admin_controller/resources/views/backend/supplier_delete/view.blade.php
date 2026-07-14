@extends('layouts.mainBackend')

@section('content')
    <section class="content-header">
        <h1>
            Delete Range By Supplier
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Supplier</a></li>
            <li class="active">Delete Range By Supplier</li>
        </ol>
    </section>

    <section class="content">

        <div class="box-body">
            @if(session('message'))
                <div class="alert alert-success alert-dismissible col-md-6">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h4><i class="icon fa fa-check"></i> Alert!</h4>
                    {!! session('message') !!}
                </div>
            @endif
        </div>

        <div class="row">
            <!-- left column -->

            <div class="col-md-6">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Delete Range By Supplier</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('SupplierDeleteCount.store')}}" method="post" onsubmit="confirm('Sure Are You Want To Delete ?')">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">

                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Supplier Range</label>
                                <select class="form-control" id="supp_range" name="supp_range[]" onchange="$(this).parent().find('form').submit()" size="30" style="height: 100%;" multiple>
                                    <option>Select Supplier Range</option>
                                    @foreach($supplier as $supp)
                                       <option value="{{$supp->supp_code}}">{{$supp->supp_name}} - {{$supp->supp_code}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <!-- /.box-body -->

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary pull-right">Delete</button>
                        </div>
                    </form>
                </div>
                <!-- /.box -->
            </div>

        </div>
    </section>
@endsection

