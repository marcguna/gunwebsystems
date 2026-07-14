@extends('layouts.mainBackend')

@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Blog Table
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Blog</a></li>
            <li class="active">Blog List</li>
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
                                <th>#</th>
                                <th>Supplier</th>
                                <th>Date Time</th>
                                <th>Product Code</th>
                                <th>Error Msg</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($api_update_log_list as $bl)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{$bl->supplier}}</td>
                                    <td>{{$bl->dateTime}}</td>
                                    <td>{{$bl->pro_code}}</td>
                                    <td><textarea class="form-control">{{$bl->error}}</textarea></td>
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

@section('sysFooterScript')
    <script>
        $(function () {

            $('#example1').DataTable()
            $('#example2').DataTable({
                'paging'      : true,
                'lengthChange': false,
                'searching'   : false,
                'ordering'    : true,
                'info'        : true,
                'autoWidth'   : false
            })
        });
    </script>
@endsection
@endsection