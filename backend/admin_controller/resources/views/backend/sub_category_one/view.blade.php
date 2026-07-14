<?php
/**
 * Created by PhpStorm.
 * User: Fayaz Mooseen
 * Date: 4/17/2020
 * Time: 9:53 AM
 */
?>
@extends('layouts.mainBackend')

@section('content')


    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Sub Category One Data Table
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Sub Category One Manager</a></li>
            <li class="active">Sub Category One List</li>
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
                        <a href="{{route('SubCategoryOneCont.create')}}" class="btn btn-success">Add New Record</a>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>

                            <tr class="header">
                                <th>Top Level Category</th>
                                <th>Sub Cat One Name</th>
                                <th>Sub Cat One Type</th>
                                <th>Sub Cat One Image</th>
                                <th>Sub Cat One Position</th>
                                <th>Total Product Count</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($subCategoryOne as $subCatOne)
                            
                            @php $proNAme = explode('/',$subCatOne->prod_image1); @endphp
                            
                            <tr>
                                <td>{{$subCatOne->tolc_name}}</td>
                                <td>{{$subCatOne->suco_name}}</td>
                                <td>{{$subCatOne->suco_type}}</td>
                                @if(
                                    !empty($subCatOne->suco_image) &&
                                    file_exists(public_path('subcategoryone/'.$subCatOne->suco_image))
                                )
                                    <td>
                                        <img src="{{ asset('public/subcategoryone/'.$subCatOne->suco_image) }}" width="50" height="50">
                                    </td>
                                
                                @else
                                    <td>
                                        <img src="{{ 'https://www.mypromosearch.com.au/vcquotesystem/resources/product_images/'.$subCatOne->prod_supplier_code.'/'.$proNAme[3] }}" width="50" height="50">
                                    </td>
                                @endif
                                <td>{{$subCatOne->suco_position}}</td>
                                <td>{{$subCatOne->count}}</td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>
                                        <ul class="dropdown-menu" role="menu">
                                            <li>
                                                <a href="{{route('SubCategoryOneCont.edit',$subCatOne->id)}}" title="click for edit" onclick="return confirm('Sure Are You Want To Edit ?')"><span class="fa fa-pencil-square-o"></span> Edit</a>
                                            </li>
                                            <li class="divider"></li>
                                            <li>
                                                <a href="javascript:void(0)" title="click for delete" onclick="$(this).parent().find('form').submit()"><span class="fa fa-trash-o"></span> Delete</a>
                                                <form onsubmit="confirm('Sure Are You Want To Delete ?')" action="{{ route('SubCategoryOneCont.destroy',$subCatOne->id) }}" method="POST">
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
