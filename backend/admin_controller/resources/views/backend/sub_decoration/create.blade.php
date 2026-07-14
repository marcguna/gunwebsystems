@extends('layouts.mainBackend')

@section('script')
    <script>
        $(document).ready(function(){
            var maxField = 7; //Input fields increment limitation
            var addButton = $('.add_button'); //Add button selector
            var wrapper = $('.field_wrapper'); //Input field wrapper

            //Once add button is clicked
            $(addButton).click(function(){
                var rowCounter = $("#rowCounter").val();
                
                //Check maximum number of input fields
                if(rowCounter > maxField)return false;
                
                rowCounter++;
                    
                     var fieldHTML = '<div id="removeClass_'+ rowCounter +'"><div class="col-xs-3"><input type="number" class="form-control" placeholder="0" name="decp_qty_break_leve[]" style="margin-top: 5px;" value="'+ rowCounter +'"></div>' +
                            '<div class="col-xs-3"><input type="number" class="form-control" placeholder="0" name="decp_quantity[]" style="margin-top: 5px;"></div>' +
                            '<div class="col-xs-4"><input type="number" class="form-control" placeholder="0.00" name="decp_price[]" style="margin-top: 5px;"></div>' +
                            '</div>';
                    
                    $(wrapper).append(fieldHTML); //Add field html
                    $("#rowCounter").val(rowCounter);
                
            });

            //Once remove button is clicked
            $(".remove_button").click(function(){
                var rowCounter = $("#rowCounter").val();
                if(rowCounter == 1)return false;
                $("#removeClass_"+rowCounter).remove();
                $("#rowCounter").val(--rowCounter);
              
            })
        });
    </script>
@endsection

@section('content')

    <section class="content-header">
        <h1>
           Sub Decoration Manager
            <small>Creation</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Decoration</a></li>
            <li class="active">Sub Decoration Creation</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <!-- left column -->
            <div class="col-md-12">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Sub Decoration Creation</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('SubDecorationCont.store')}}" method="post">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="box-body">

                            <div class="col-md-6">

                                <div class="form-group">
                                    <label for="exampleInputEmail1">Supplier</label>
                                    <select class="form-control" id="deco_supp_code" name="deco_supp_code">
                                        <option>Select Supplier</option>
                                        @foreach($supplier as $supp)
                                            <option value="{{$supp->supp_code}}">{{$supp->supp_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Main Decoration</label>
                                    <select class="form-control" id="deco_main_type" name="deco_main_type">
                                        <option>Select Main Decoration</option>
                                        @foreach($decoration as $Mdeco)
                                            <option value="{{$Mdeco->deco_print_type}}">{{$Mdeco->deco_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <input type="hidden" name="deco_is_main_type" value="0">

                                <div class="form-group">
                                    <label for="exampleInputEmail1">Sub Decoration Code</label>
                                    <input type="text" class="form-control" id="deco_print_type" name="deco_print_type" placeholder="Enter Sub Decoration Code">
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputEmail1">Sub Decoration Name</label>
                                    <input type="text" class="form-control" id="deco_name" name="deco_name" placeholder="Enter Sub Decoration Name">
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Sub Decoration Logo Setup Charge</label>
                                    <input type="text" class="form-control" id="deco_logo_setup_charge" name="deco_logo_setup_charge" placeholder="Enter Sub Decoration Logo Setup Charge">
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Decoration Show to Client</label>
                                    <select class="form-control" id="deco_is_shown_to_clients" name="deco_is_shown_to_clients">
                                        <option value="1">Yes</option>
                                        <option value="2">No</option>
                                    </select>
                                </div>
                                
                            </div>

                            <div class="col-md-6 field_wrapper">
                                <input type="hidden" id="rowCounter" value="1" />
                                <div class="col-xs-3">
                                    <label>QTY Break</label>
                                    <input type="number" class="form-control" placeholder="0" name="decp_qty_break_leve[]" value="1">
                                </div>
                                <div class="col-xs-3">
                                    <label>Quantity</label>
                                    <input type="number" class="form-control" placeholder="0" name="decp_quantity[]">
                                </div>
                                <div class="col-xs-4">
                                    <label>Price</label>
                                    <input type="number" class="form-control" placeholder="0.00" name="decp_price[]">
                                </div>
                                <div class="col-xs-2">
                                    <label></label>
                                    <span class="input-group-btn">
                                      <a href="javascript:void(0);" class="btn btn-info btn-flat add_button" style="margin-top: 5px;margin-right: 15px;">+</a>
                                      <a href="javascript:void(0);" class="btn btn-danger btn-flat remove_button" style="margin-top: 5px;">-</a>
                                    </span>
                                </div>

                            </div>

                        </div>
                        <!-- /.box-body -->

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary pull-right">Submit</button>
                        </div>
                    </form>
                </div>
                <!-- /.box -->
            </div>
        </div>
    </section>

@endsection
