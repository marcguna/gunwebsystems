@extends('layouts.mainBackend')

@section('content')
    
    <section class="content-header">
        <h1>
            System Master
            <small>Edit</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">System Master</a></li>
            <li class="active">System Master Edit</li>
        </ol>
    </section>
    <section class="content">
        <div class="row">
            <!-- left column -->
            <div class="col-md-6">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">System Master Edit</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start onSubmit="return validate();"-->
                    <form role="form" id="form1" action="{{route('SysteMasterCount.update',$systemMaster->id)}}" method="post" onSubmit="return validate();">
                        @method('PUT')
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="box-body">
                            
                            <div class="form-group">
                                <label for="exampleInputEmail1">System Master Type</label>
                                <input type="text" class="form-control" id="sysm_val_type" name="sysm_val_type" value="{{$systemMaster->sysm_val_type}}" placeholder="Enter System Master Type" readonly>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">System Master ID</label>
                                <input type="text" class="form-control" id="sysm_def_id" name="sysm_def_id" value="{{$systemMaster->sysm_def_id}}" placeholder="Enter System Master ID" readonly>
                            </div>
                            
                            @if($systemMaster->sysm_value=="on" || $systemMaster->sysm_value=="off")
                                <div class="form-group">
                                    <label for="exampleInputEmail1">System Master Value</label>
                                    <select name="sysm_value" class="form-control">
                                        <option value="on" @if($systemMaster->sysm_value=="on") selected @endif>On</option>
                                        <option value="off" @if($systemMaster->sysm_value=="off") selected @endif >Off</option>
                                    </select>
                                </div>
                            @elseif(is_numeric($systemMaster->sysm_value))
                                <div class="form-group">
                                    <label for="exampleInputEmail1">System Master Value</label>
                                    <input type="number" class="form-control" id="sysm_value" name="sysm_value" value="{{$systemMaster->sysm_value}}" placeholder="Enter System Master Value">
                                </div>
                            @elseif($systemMaster->sysm_def_id=="Cc" || $systemMaster->sysm_def_id=="Bcc" || $systemMaster->sysm_def_id=="to" || $systemMaster->sysm_def_id=="from")
                                    @if($systemMaster->sysm_def_id=="Cc" || $systemMaster->sysm_def_id=="Bcc")
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">System Master Value</label>
                                            <input type="email" class="form-control" id="sysm_value_email" name="sysm_value" value="{{$systemMaster->sysm_value}}" placeholder="Enter System Master Value" multiple>
                                        </div>
                                        <span id="email-error"></span>
                                    @else
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">System Master Value</label>
                                            <input type="email" class="form-control" id="sysm_value_email" name="sysm_value" value="{{$systemMaster->sysm_value}}" placeholder="Enter System Master Value">
                                        </div>
                                        <span id="email-error"></span>
                                    @endif
                            @else
                                <div class="form-group">
                                    <label for="exampleInputEmail1">System Master Value</label>
                                    <input type="text" class="form-control" id="sysm_value" name="sysm_value" value="{{$systemMaster->sysm_value}}" placeholder="Enter System Master Value">
                                </div>
                            @endif

                        </div>
                        <!-- /.box-body -->

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary" id="submit">Update</button>
                            <button type="button" class="btn btn-primary" id="submit"><a href="{{route('SysteMasterCount.index')}}" style="color:#fff !important;">Back to System Master</a></button>
                        </div>
                    </form>
                </div>
                <!-- /.box -->
            </div>
        </div>
    </section>

@endsection