@extends('layouts.mainBackend')

@section('content')


    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            System Master
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">System Master</a></li>
            <li class="active">System Master List</li>
        </ol>
    </section>
    @if(session()->has('message'))
        <div class="alert alert-success alert-dismissible col-md-6">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <h4><i class="icon fa fa-check"></i> Alert!</h4>
            {{ session()->get('message') }}
        </div>
    @endif
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <!-- /.box -->
                <div class="box">
                    <!--<div class="box-header">-->
                    <!--    <a href="{{route('SysteMasterCount.create')}}" class="btn btn-success">Add New Record</a>-->
                    <!--</div>-->
                    <!-- /.box-header -->
                    <div class="box-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>

                            <tr class="header">
                                <th>System Master Type</th>
                                <th>System Master ID</th>
                                <th>System Master Value</th>
                                <th>Action</th>

                            </tr>
                            </thead>
                            <tbody>
                            @foreach($sysMaster as $sm)
                                <tr>
                                    <td>{{$sm->sysm_val_type}}</td>
                                    <td>{{$sm->sysm_def_id}}</td>
                                    <td>{{$sm->sysm_value}}</td>

                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>
                                            <ul class="dropdown-menu" role="menu">
                                                <li>
                                                    <a href="{{ route('SysteMasterCount.edit',$sm->id) }}" title="click for edit" onclick="return confirm('Sure Are You Want To Edit ?')"><span class="fa fa-pencil-square-o"></span> Edit</a>
                                                </li>
                                                <li class="divider"></li>
                                                <!--<li>-->
                                                <!--    <a href="javascript:void(0)" title="click for delete" onclick="$(this).parent().find('form').submit()"><span class="fa fa-trash-o"></span> Delete</a>-->
                                                <!--    <form onsubmit="confirm('Sure Are You Want To Delete ?')" action="{{ route('SysteMasterCount.destroy',$sm->id) }}" method="POST">-->
                                                <!--        @method('DELETE')-->
                                                <!--        <input type="hidden" name="_token" value="{{ csrf_token() }}">-->
                                                <!--    </form>-->
                                                <!--</li>-->
                                            </ul>
                                        </div>
                                    </td>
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
