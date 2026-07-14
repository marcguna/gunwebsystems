@extends('layouts.mainBackend')

@section('content')
    <section class="content-header">
        <h1>
            Category Cleanup
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">SEO</a></li>
            <li class="active">SEO Function</li>
        </ol>
    </section>

    <section class="content">

        <div class="box-body">
            @if(session('message'))
                <div class="alert alert-success alert-dismissible col-md-6">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h4><i class="icon fa fa-check"></i> Alert!</h4>
                    {{session('message')}}
                </div>
            @endif
        </div>

        <div class="row">
            <!-- left column -->

            <div class="col-md-6">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Category Cleanup </h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('CategoryCleanup')}}" method="get">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">

                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Category Cleanup</label>
                                <input type="hidden" name="categoey_cleaning" value="categoey_cleaning">
                            </div>
                        </div>
                        <!-- /.box-body -->

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary pull-right">Cleanup</button>
                        </div>
                    </form>
                </div>
                <!-- /.box -->
            </div>
            
            <div class="col-xs-12">
                <!-- /.box -->
                <div class="box">
                    <!-- /.box-header -->
                    <div class="box-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>

                            <tr class="header">
                                <th>Sub Category Code</th>
                                <th>Sub Category Name</th>
                                <th>Sub Category SEO Title</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($cateList as $scl)
                                <tr>
                                    <td>{{$scl->id}}</td>
                                    <td>{{$scl->suco_name}}</td>
                                    <td>{{$scl->suco_seo_title}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- /.box-body -->
                </div>
                <!-- /.box -->
            </div>
            
        </div>
    </section>
@endsection

