@extends('layouts.mainBackend')

@section('content')

    <style>
        #example1_paginate {
          display: none;
        }
        
        div.dataTables_wrapper div.dataTables_filter {
            text-align: right;
            display: none;
        }
        .product-search {
            width: 25%;
            margin-left: 75%;
            margin-bottom: -2%;
        }

        @media only screen and (max-width: 430px)
        {
            .product-search {
                width: 100%;
                margin-left: 0;
                margin-bottom: 5%;
            }
        }
        .pagination {
            margin: auto !important;
            display: table !important;
        }
    </style>
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Product Category Data Table
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Product</a></li>
            <li class="active">Product Category List</li>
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
                        <a href="{{route('CategoryProductCount.create')}}" class="btn btn-success">Add New Record</a>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        
                        <form action="{{route('CategoryProductSearch')}}" method="get">
                            <div class="input-group product-search">
                                <input type="text" class="form-control" name="q" placeholder="Search Product">
                                <span class="input-group-btn">
                                            <button type="submit" class="btn btn-default" onclick="javascript:submit();">
                                                <span class="glyphicon glyphicon-search"></span>
                                            </button>
                                            <button type="submit" class="btn btn-default" onclick="window.location='{{ route('CategoryProductCount.index') }}'">
                                                <span class="glyphicon glyphicon-refresh"></span>
                                            </button>
                                        </span>
                            </div>
                        </form>
                        
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr class="header">
                                    <th>Product Code</th>
                                    <th>Sub Category One</th>
                                    <th>Sub Category Two</th>
                                    <th>Category Order</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ProCate as $PC)
                                <tr>
                                    <td>{{$PC->catpro_prod_code}}</td>
                                    <td>{{$PC->suco_name}}</td>
                                    <td>{{$PC->suct_name}}</td>
                                    <td>{{$PC->catpro_order}}</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>
                                            <ul class="dropdown-menu" role="menu">
                                                <li>
                                                    <a href="{{route('CategoryProductCount.edit',$PC->id)}}" title="click for edit" onclick="return confirm('Sure Are You Want To Edit ?')">
                                                        <span class="fa fa-pencil-square-o"></span> Edit
                                                    </a>
                                                </li>
                                                <li class="divider"></li>
                                                <li>
                                                    <a href="javascript:void(0)" title="click for delete" onclick="$(this).parent().find('form').submit()">
                                                        <span class="fa fa-trash-o"></span> Delete
                                                    </a>
                                                    <form onsubmit="confirm('Sure Are You Want To Delete ?')" action="{{ route('CategoryProductCount.destroy',$PC->id) }}" method="POST">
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
                        
                        <!-- Pagination Links -->
                        <div class="d-flex justify-content-center" style="margin-left: 60%;">
                            {{ $ProCate->links() }}
                        </div>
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
    <script>
    $(document).ready(function() {
        $('#example1').DataTable({
            "pageLength": 50 // Set default page length to 50
        });
    });
</script>
@endsection
