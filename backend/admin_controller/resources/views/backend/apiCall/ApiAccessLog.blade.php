@extends('layouts.mainBackend')

@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
           API Access Log
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">API Access Log</a></li>
            <li class="active">API Access Log List</li>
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
                    <!--div class="box-header">
                        <a href="{{route('BlogCount.create')}}" class="btn btn-success">Add New Record</a>
                    </div-->
                    <!-- /.box-header -->
                    <div class="box-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>

                            <tr class="header">
                                <th>No</th>
                                <th>File Seq No</th>
                                <th>Supplier</th>
                                <th>Process</th>
                                <th>Type</th>
                                <th>Function Status</th>
                                <th>CS Status</th>
                                <th>Record Count</th>
                                <th>Date Time</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($api_access_log_list as $aal)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{$aal->aal_file_sequence_no}}</td>
                                    <td>{{$aal->aal_supplier}}</td>
                                    <td>{{$aal->aal_process}}</td>
                                    <td>{{$aal->aal_type}}</td>
                                    <td>{{$aal->aal_status}}</td>
                                    <td>{{$aal->cs_status}}</td>
                                    <td>{{$aal->aal_record_count}}</td>
                                    <td>{{$aal->created_at}}</td>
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