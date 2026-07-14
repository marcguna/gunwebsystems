@extends('layouts.mainBackend')

@section('content')
    <section class="content-header">
        <h1>
            Product Reference Code
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Product</a></li>
            <li class="active">Reference Code</li>
        </ol>
    </section>

    <section class="content">

        <div class="box-body">
            @if(session('message'))
                <div class="alert alert-success alert-dismissible col-md-6">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h4><i class="icon fa fa-check"></i> Alert!</h4>
                    {!! session('message') !!}
                </div>
            @endif
        </div>

        <div class="row">
            <!-- left column -->

            <div class="col-md-6">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Find Product Code</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('productReferenceCodeSearch')}}" method="get">

                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Add Reference Code</label>
                                <textarea class="form-control" id="referenceCodes" name="referenceCodes" placeholder="CODE1, CODE2, CODE3 etc " ></textarea>
                            </div>
                        </div>
                        <!-- /.box-body -->

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary pull-right">Decode</button>
                        </div>
                    </form>
                </div>
                <!-- /.box -->
            </div>
            <div class="col-md-6">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Renew all Product Reference codes</h3>
                    </div>
                    @if(!empty($msg))
                        <div class="alert alert-warning" role="alert" style="margin: 8px;">
                          {{$msg}}
                        </div>
                    @endif
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('productReferenceCodeApply')}}" method="get">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Select Suppliers</label>
                                <select class="form-control select2" multiple="multiple" id="renewRefCodeRange" name="renewRefCodeRange[]" style="width: 100%;">
                                    <!--<option value="allrange">All Ranges</option>-->
                                    @foreach($supplier as $supp)
                                        <option value="{{$supp->supp_code}}">{{$supp->supp_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group" id="Orso_controls" style="display: none;">
                                <div class="alert alert-info" role="alert" style="">
                                    ** You can not update multiple supplier with ORSO and ORSO-DEC <br>
                                    ** Use the Limit Selector to update quickly. it has 3 sets to run.
                                </div>
                                <select class="form-control" name="orsoControlLimit">
                                    <option value="" >Select Limit</option>
                                    <option value="0" >1-2500</option>
                                    <option value="2500" >2500-5000</option>
                                    <option value="5000" >5000-7500</option>
                                    <!--<option value="7500-2500" >7500-2500</option>-->
                                </select>
                            </div>
                        </div>
                        <!-- /.box-body -->

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary pull-right">Apply</button>
                        </div>
                    </form>
                </div>
                <!-- /.box -->
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Result</h3>
                    </div>
                    <!-- /.box-header --> 
                    <!-- form start -->
                    <div class="box-body">
                        <table class="table">
                            <tbody>
                                @php $count=1; @endphp
                                @if(!empty($result))
                                @foreach($result as $referencecode=>$fefdetails)
                                @php
                                $img = explode("/", $fefdetails['image']);
                                $serverPath = env('server_path').$fefdetails["supplier"].'/'.end($img);
                                @endphp
                                <tr>
                                    <td>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <img src="{{$serverPath}}" style="width: 100px;height: 100px;" />
                                            </div>
                                            <div class="col-md-9">
                                                <p><strong>Name: </strong>{{$fefdetails["name"]}}</p>
                                                <p><strong>Ref Code: </strong>{{$referencecode}}</p>
                                                <p><strong>Product Code: </strong>{{$fefdetails["code"]}}</p>
                                                <p><strong>Supplier: </strong>{{$fefdetails["supplierName"]}}</p>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @php $count++; @endphp
                                @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- /.box -->
            </div>

        </div>
    </section>
@endsection

