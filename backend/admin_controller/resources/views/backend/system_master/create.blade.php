@extends('layouts.mainBackend')

@section('content')

    <section class="content-header">
        <h1>
            System Master
            <small>Creation</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">System Master</a></li>
            <li class="active">System Master Creation</li>
        </ol>
    </section>
    <section class="content">
        <div class="row">
            <!-- left column -->
            <div class="col-md-6">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">System Master Creation</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('SysteMasterCount.store')}}" method="post">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">System Master Type</label>
                                <select class="form-control select2" id="AddrType" name="sysm_val_type">
                                    <option value="">Select the Type</option>
                                    @foreach($sysmasterType as $smt)
                                        <option value="{{$smt->sysm_val_type}}">{{$smt->sysm_val_type}}</option>
                                    @endforeach
                                    <option value="None">None of them</option>
                                </select>
                            </div>

                            <div class="form-group" id="stateText" style="display: none;">
                                <label for="exampleInputEmail1">System Master Type</label>
                                <input type="text" class="form-control" id="sysm_val_type_new" name="sysm_val_type_new" placeholder="Enter System Master Type">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">System Master ID</label>
                                <input type="text" class="form-control" id="sysm_def_id" name="sysm_def_id" placeholder="Enter System Master ID">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">System Master Value</label>
                                <input type="text" class="form-control" id="sysm_value" name="sysm_value" placeholder="Enter System Master Value">
                            </div>

                    </div>
                        <!-- /.box-body -->

                            <div class="box-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                    </form>
                </div>
                <!-- /.box -->
            </div>
        </div>
    </section>

    @section('sysFooterScript')
        <script type='text/javascript'>

            $(document).ready(function(){
                $('#AddrType').change(function(){
                    if ($(this).val() == 'None') {
                        $('#stateText').css({'display':'block'});
                    }
                });
            });
        </script>
    @endsection

@endsection

