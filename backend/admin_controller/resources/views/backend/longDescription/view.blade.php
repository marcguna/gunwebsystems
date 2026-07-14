@extends('layouts.mainBackend')

@section('content')


    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Long Description Keywords List
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Long Description Keywords</a></li>
            <li class="active">Long Description Keywords List</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">

        @if(session()->has('message'))
            <div class="alert alert-success alert-dismissible col-md-6">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="icon fa fa-check"></i> Alert!</h4>
                {{ session()->get('message') }}
            </div>
        @endif

        <div class="row">
            <div class="col-xs-12">
                <!-- /.box -->
                <div class="box">
                    <div class="box-header">
                        <a href="{{route('longDescipCount.create')}}" class="btn btn-success">Add New Record</a>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>

                            <tr class="header">
                                <th>Supplier</th>
                                <th>Keywords</th>
                                <th>Font Size</th>
                                <th>Font family</th>
                                <th>Font Color</th>
                                <th>Font Wieght</th>
                                <th>Line Break</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($longDescp as $value)
                            <tr>
                                <td>{{$value->supplier}}</td>
                                <td>{{$value->delimiter}}</td>
                                <td>{{$value->fontSize}}</td>
                                <td>{{$value->fontFamily}}</td>
                                <td>{{$value->fontColor}}</td>
                                <td>{{$value->fontWeigh}}</td>
                                <td>{{$value->lineBreak}}</td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>
                                        <ul class="dropdown-menu" role="menu">
                                            <li>
                                                <a href="{{ route('longDescipCount.edit',$value->id) }}" title="click for edit" onclick="return confirm('Sure Are You Want To Edit ?')"><span class="fa fa-pencil-square-o"></span> Edit</a>
                                            </li>
                                            <li class="divider"></li>
                                            <li>
                                                <a href="javascript:void(0)" title="click for delete" onclick="$(this).parent().find('form').submit()"><span class="fa fa-trash-o"></span> Delete</a>
                                                <form onsubmit="confirm('Sure Are You Want To Delete ?')" action="{{ route('longDescipCount.destroy',$value->id) }}" method="POST">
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
