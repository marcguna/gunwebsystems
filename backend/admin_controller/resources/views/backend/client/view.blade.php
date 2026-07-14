@extends('layouts.mainBackend')


@section('content')



    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Client Data Table
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Client</a></li>
            <li class="active">Client List</li>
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
                        <a href="{{route('ClientCont.create')}}" class="btn btn-success">Add New Record</a>
                    </div>

                    <!-- /.box-header -->
                    <div class="box-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>

                            <tr class="header">
                                <th>ID</th>
                                <th>Name</th>
                                <th>Company</th>
                                <th>Email</th>
                                <th>Telephone</th>
                                <th>Fax</th>
                                <th>Address</th>
                                <th>Client Level</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($clientList as $client)
                                <tr>
                                    <td>{{$client->clie_id}}</td>
                                    <td>{{$client->clie_fname}} {{$client->clie_lname}}</td>
                                    <td>{{$client->clie_company}}</td>
                                    <td>{{$client->email}}</td>
                                    <td>{{$client->clie_telephone}}</td>
                                    <td>{{$client->clie_fax}}</td>
                                    <td>{{$client->clie_address1}}</td>
                                    <td>{{$client->clil_level}}</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>
                                            <ul class="dropdown-menu" role="menu">
                                                <li>
                                                    <a href="{{ route('ClientCont.edit',$client->id) }}" title="click for edit" onclick="return confirm('Sure Are You Want To Edit ?')"><span class="fa fa-pencil-square-o"></span> Edit</a>
                                                </li>
                                                <li class="divider"></li>
                                                <li>
                                                    <a href="javascript:void(0)" title="click for delete" onclick="$(this).parent().find('form').submit()"><span class="fa fa-trash-o"></span> Delete</a>
                                                    <form onsubmit="confirm('Sure Are You Want To Delete ?')" action="{{ route('ClientCont.destroy',$client->id) }}" method="POST">
                                                        @method('DELETE')
                                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
{{--                            @foreach($bannerList as $bann)--}}
                                {{--<tr>--}}
                                    {{--<td>Test</td>--}}
                                    {{--<td>Test</td>--}}
                                    {{--<td>Test</td>--}}
                                    {{--<td>Test</td>--}}
                                    {{--<td>Test</td>--}}
                                    {{--<td>Test</td>--}}
                                    {{--<td>Test</td>--}}
                                    {{--<td>Test</td>--}}
                                    {{--<td>--}}
                                        {{--<div class="btn-group">--}}
                                            {{--<button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>--}}
                                            {{--<ul class="dropdown-menu" role="menu">--}}
                                                {{--<li>--}}
                                                    {{--<a href="#" title="click for edit" onclick="return confirm('Sure Are You Want To Edit ?')"><span class="fa fa-pencil-square-o"></span> Edit</a>--}}
                                                {{--</li>--}}
                                                {{--<li class="divider"></li>--}}
                                                {{--<li>--}}
                                                    {{--<a href="javascript:void(0)" title="click for delete" onclick="$(this).parent().find('form').submit()"><span class="fa fa-trash-o"></span> Delete</a>--}}

                                                {{--</li>--}}
                                            {{--</ul>--}}
                                        {{--</div>--}}
                                    {{--</td>--}}
                                {{--</tr>--}}
{{--                            @endforeach--}}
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
{{--<!-- DataTables -->--}}
{{--<script src="{{asset('asset/bower_components/datatables.net/js/jquery.dataTables.min.js')}}"></script>--}}
{{--<script src="{{asset('asset/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js')}}"></script> $(function () {--}}
{{--$('#example1').DataTable()--}}
{{--$('#example1').DataTable({--}}
{{--'paging' : true,--}}
{{--'lengthChange': false,--}}
{{--'searching' : true,--}}
{{--'ordering' : true,--}}
{{--'info' : true,--}}
{{--'autoWidth' : false--}}
{{--})--}}
{{--}) <!-- DataTables -->--}}
{{--<link rel="stylesheet" href="{{asset('asset/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css')}}">--}}
