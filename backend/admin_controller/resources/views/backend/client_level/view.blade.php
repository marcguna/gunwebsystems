@extends('layouts.mainBackend')

@section('content')


    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Client Level Data Table
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Client</a></li>
            <li class="active">Client List</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <!-- /.box -->
                <div class="box">
                    <div class="box-header">
                        <a href="{{route('ClientLevelCont.create')}}" class="btn btn-success">Add New Record</a>
                    </div>

                    @if(session()->has('message'))
                        <div class="alert alert-success">
                            {{ session()->get('message') }}
                        </div>
                    @endif

                    <!-- /.box-header -->
                    <div class="box-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>

                            <tr class="header">
                                <th>Client ID</th>
                                <th>Client Level</th>
                                <th>Client Discount</th>
                                <th>Action</th>


                            </tr>
                            </thead>
                            <tbody>
                            @foreach($clientLevelList as $clieLevLis)
                            <tr>
                                <td>{{$clieLevLis->clil_id}}</td>
                                <td>{{$clieLevLis->clil_level}}</td>
                                <td>{{$clieLevLis->clil_discuont}}</td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>
                                        <ul class="dropdown-menu" role="menu">
                                            <li>
                                                <a href="{{ route('ClientLevelCont.edit',$clieLevLis->id) }}" title="click for edit" onclick="return confirm('Sure Are You Want To Edit ?')"><span class="fa fa-pencil-square-o"></span> Edit</a>
                                            </li>
                                            <li class="divider"></li>
                                            <li>
                                                <a href="javascript:void(0)" title="click for delete" onclick="$(this).parent().find('form').submit()"><span class="fa fa-trash-o"></span> Delete</a>
                                                <form onsubmit="confirm('Sure Are You Want To Delete ?')" action="{{ route('ClientLevelCont.destroy',$clieLevLis->id) }}" method="POST">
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
