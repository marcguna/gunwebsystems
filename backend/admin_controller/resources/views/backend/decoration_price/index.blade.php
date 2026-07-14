@extends('layouts.mainBackend')

@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Decoration Price Data Table
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Decoration</a></li>
            <li class="active">Decoration Price List</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">

        <div class="box-body">
            @if(session()->has('message'))
                <div class="alert alert-success alert-dismissible col-md-6">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h4><i class="icon fa fa-check"></i> Alert!</h4>
                    {{ session()->get('message') }}
                </div>
            @endif
        </div>

        <div class="row">
            <div class="col-xs-12">
                <!-- /.box -->
                <div class="box">
                    <div class="box-header">
                        <a href="{{route('DecorationCont.create')}}" class="btn btn-success">Add New Record</a>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>

                            <tr class="header">
                                <th>Decoration Print Type</th>
                                <th>Quantity Level Break</th>
                                <th>Decoration Quantity</th>
                                <th>Decoration Price</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($DecoPrice as $dp)
                                <tr>
                                    <td>{{$dp->decp_print_type}}</td>
                                    <td>{{$dp->decp_qty_break_leve}}</td>
                                    <td>{{$dp->decp_quantity}}</td>
                                    <td>{{$dp->decp_price}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- /.box-body -->
                </div>
                <!-- /.box -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </section>
    <!-- /.content -->
@endsection
