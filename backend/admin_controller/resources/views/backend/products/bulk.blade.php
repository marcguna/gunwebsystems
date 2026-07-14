@extends('layouts.mainBackend')

@section('content')
    <section class="content-header">
        <h1>
            Product Bulk Upload
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Product</a></li>
            <li class="active">Product Bulk Upload</li>
        </ol>
    </section>

    <section class="content">

        <div class="box-body">
            @if(count($errors)>0)
                <div class="alert alert-danger alert-dismissible col-md-6">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h4><i class="icon fa fa-times"></i> Alert!</h4>
                    @foreach($errors->all() as $error)
                        {{$error}}
                    @endforeach
                </div>
            @endif
            @if(session('message'))
                <div class="alert alert-success alert-dismissible col-md-6">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h4><i class="icon fa fa-check"></i> Alert!</h4>
                    {!! session('message') !!} </br>
                </div>
            @endif
            @if(session('Success'))
                <div class="alert alert-success alert-dismissible col-md-6">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h4><i class="icon fa fa-check"></i> Alert!</h4>
                    {{session('Success')}} </br>
                    Supplier - {{session('supplier')}} </br>
                    Total Imported Rows - {{session('RowCount')}}
                </div>
            @endif
            @if(session('Succ'))
                <div class="alert alert-success alert-dismissible col-md-6">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h4><i class="icon fa fa-check"></i> Alert!</h4>
                    {{session('Succ')}}
                </div>
            @endif
        </div>

        <div class="row">
            <!-- left column -->
            
            <div class="col-md-12">
                <div class="box box-danger">
                    <div class="box-header with-border">
                        <h3 class="box-title">To manually upload a datafile. Upload the datafile to "Dump the Product Records" and select "Dump Data" - once uploaded select the Supplier and press "Upload" in "Upload the Data"</h3>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Dump the Product Records</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('ProBulkUploadCount.store')}}" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">

                        <div class="box-body">
                            <div class="form-group">
                                <label>Data File</label>
                                <input type="file" class="form-control" name="bulk_upload">
                            </div>
                        </div>
                        <!-- /.box-body -->

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary pull-right">Dump Data</button>
                        </div>
                    </form>
                </div>
                <!-- /.box -->
            </div>
            
            <div class="col-md-6">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Upload The Data - Step 1</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('BulkRequest')}}" method="post">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">

                        <div class="box-body">

                            <div class="form-group">
                                <label for="exampleInputEmail1">Supplier Name</label>
                                <select class="form-control" id="supplier" name="supplier">
                                    <option>Select the Supplier</option>
                                        @foreach($supplierList as $supplist)
                                            <option value="{{$supplist->supplier}}">{{$supplist->supplier}}</option>
                                        @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary pull-right">Upload</button>
                        </div>
                    </form>
                </div>
                <!-- /.box -->
            </div>
                
            <div class="col-md-6">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Product Bulk Image Upload</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('ProBulkImageUploadCount.store')}}" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">

                        <div class="box-body">
                            
                            <div class="form-group">
                                <label for="exampleInputEmail1">Supplier</label>
                                <select class="form-control" id="supplier_code" name="supplier_code">
                                    <option>Select Supplier</option>
                                    @foreach($supplier as $supp)
                                        <option value="{{$supp->supp_code}}">{{$supp->supp_name}} - {{$supp->supp_code}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Product Image Category</label>
                                <select class="form-control" id="image_cate" name="image_cate">
                                    <option>Select Image Category</option>
                                    <option value="thum_images">Thum Images</option>
                                    <option value="large_images">Large Images</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Image Bulk File (Zip file only can upload)</label>
                                <input type="file" class="form-control" name="bulk_upload_image" accept=".zip,.rar,.7z,.gz">
                            </div>
                        </div>
                        <!-- /.box-body -->

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary pull-right">Upload</button>
                        </div>
                    </form>
                </div>
                <!-- /.box -->
                
            </div>

            <div class="col-md-6">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Main Decoration Bulk Upload</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('DecoBulkUploadCount.store')}}" id="data_delete" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">

                        <div class="box-body">
                            
                            <!--<div class="form-group">-->
                            <!--    <label for="exampleInputEmail1">Main Decoration Type</label>-->
                            <!--    <select class="form-control" id="deco_data_type" name="deco_data_type">-->
                            <!--        <option>Standard Main Decoration</option>-->
                            <!--        <option>Trends Main Decoration</option>-->
                            <!--    </select>-->
                            <!--</div>-->
                            <div class="form-group">
                                <label>Main Decoration Data File</label>
                                <input type="file" class="form-control" name="deco_bulk_upload">
                            </div>
                        </div>
                        <!-- /.box-body -->

                        <div class="box-footer">
                            <button type="button" class="btn btn-warning pull-right m" onclick="chgAction('DeleteData')">Upload</button>
                            <button type="submit" class="btn btn-info pull-right" style="margin-right: 20px;">Upload</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </section>
    
    <script>
        function chgAction(action_name)
        {
            if( action_name=="DeleteData" ) 
            {
                $('#data_delete').attr("action", "{{ route('SubDecoImport') }}");
                $('#data_delete').submit();
                return true;
            }
        }
    </script>
    
@endsection

