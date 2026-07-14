@extends('layouts.mainBackend')

@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Developer Note
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Developer Note</a></li>
            <li class="active">Developer Note List</li>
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
                        <a href="{{route('DeveloperNoteCount.create')}}" class="btn btn-success">Add Developer Note</a>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>

                            <tr class="header">
                                <th>Ticket Number</th>
                                <th>Ticket Title</th>
                                <th>Task Number</th>
                                <th>Creator</th>
                                <th>Developer</th>
                                <th>Status</th>
                                <th>View</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($devepNote as $devepNote)
                                <tr>
                                    <td>{{$devepNote->ticketNo}}</td>
                                    <td>{{$devepNote->title}}</td>
                                    <td>{{$devepNote->task_no}}</td>
                                    <td>{{$devepNote->creator}}</td>
                                    <td>{{$devepNote->developer}}</td>
                                    <td>{{$devepNote->dn_status}}</td>
                                    <td>
                                        <span class="input-group-btn">
                                            <button type="button" class="btn btn-info btn-flat add_button_qty" style="margin-top: 5px;margin-left: 1px;width: 100%;" onclick="window.location='{{route('DeveloperNoteCount.show',$devepNote->id)}}'">Full Review</button>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>
                                            <ul class="dropdown-menu" role="menu">
                                                <li>
                                                    <a href="{{route('DeveloperNoteCount.edit',$devepNote->id)}}" title="click for edit" onclick="return confirm('Sure Are You Want To Edit ?')"><span class="fa fa-pencil-square-o"></span> Edit</a>
                                                </li>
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
