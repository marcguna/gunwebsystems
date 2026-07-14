@extends('layouts.mainBackend')

@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Sub Decoration Data Table
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Decoration</a></li>
            <li class="active">Sub Decoration List</li>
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
                        <a href="{{route('SubDecorationCont.create')}}" class="btn btn-success">Add New Record</a>
                        <a href="{{route('DecoBulkExport/DecoBulkExport')}}" class="btn btn-primary">Export Sub Decoration</a>
                        <!--<a href="" class="btn btn-info">Export Sub Decoration</a>-->
                        
                        <a href="{{route('ProBulkUploadCount.create')}}" class="btn btn-success" style="float: right;">Sub Decoration Import</a>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>

                            <tr class="header">
                                <th>Sub Decoration Print Type</th>
                                <th>Sub Decoration Name</th>
                                <th>Sub Decoration Logo Charge</th>
                                <th>Sub Decoration Main Type</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($decoration as $deco)
                                <tr>
                                    <td>{{$deco->deco_print_type}}</td>
                                    <td>{{$deco->deco_name}}</td>
                                    <td>{{$deco->deco_logo_setup_charge}}</td>
                                    <td>{{$deco->deco_main_type}}</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>
                                            <ul class="dropdown-menu" role="menu">
                                                <li>
                                                    <a href="{{route('SubDecorationCont.edit',$deco->id,$deco->deco_print_type)}}" title="click for edit" onclick="return confirm('Sure Are You Want To Edit ?')"><span class="fa fa-pencil-square-o"></span> Edit</a>
                                                </li>
                                                <li class="divider"></li>
                                                <li>
                                                    <a href="javascript:void(0)" title="click for delete" onclick="$(this).parent().find('form').submit()"><span class="fa fa-trash-o"></span> Delete</a>
                                                    <form onsubmit="confirm('Sure Are You Want To Delete ?')" action="{{ route('SubDecorationCont.destroy',$deco->id) }}" method="POST">
                                                        @method('DELETE')
                                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                    </form>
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