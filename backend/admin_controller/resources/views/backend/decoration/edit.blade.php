@extends('layouts.mainBackend')

@section('script')
    <script>
        function DecoEditForm()
        {
            //alert('Testing Form');
            document.getElementById("DecoEdit_form").submit();
        }
    </script>
    <script>
        $(document).ready(function(){

            var totCount = (8 - {{$TotCount}});
            var maxField = totCount; //Input fields increment limitation
            var addButton = $('.add_button'); //Add button selector
            var wrapper = $('.field_wrapper'); //Input field wrapper

            //New input field html
            var x = 1; //Initial field counter is 1

            //Once add button is clicked
            $(addButton).click(function(){
                //Check maximum number of input fields
                if(x < maxField){
                    var totCount = ($('#decp_qty_break_leve1').val());
                    var finalCount = (Number(x)+Number(totCount));
                    x++; //Increment field counter
                    
                    var fieldHTML = '<div id="removeClass"><div class="col-xs-3"><input type="number" class="form-control" placeholder="0" name="decp_qty_break_leve1[]" style="margin-top: 5px;" value="'+finalCount+'"></div>' +
                '<div class="col-xs-3"><input type="number" class="form-control" placeholder="0" name="decp_quantity1[]" style="margin-top: 5px;"></div>' +
                '<div class="col-xs-4"><input type="number" class="form-control" placeholder="0.00" name="decp_price1[]" style="margin-top: 5px;"></div>' +
                '<div class="col-xs-2"><a href="javascript:void(0);" class="btn btn-danger btn-flat remove_button" style="margin-top: 5px;width: 33px;">-</a></div></div>';
                    
                    $(wrapper).append(fieldHTML); //Add field html
                }
            });

            //Once remove button is clicked
            $(document).on('click', '.remove_button', function(e){
                e.preventDefault();
                $(this).closest('#removeClass').remove(); //Remove field html
                x--; //Decrement field counter
                //alert(x);
            });
        });
    </script>
@endsection

@section('content')

    <section class="content-header">
        <h1>
            Decoration Manager
            <small>Edit</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Decoration</a></li>
            <li class="active">Decoration Edit</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <!-- left column -->
            <div class="col-md-12">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Decoration Edit</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('DecorationCont.update',$Decoration->id)}}" method="post" name="DecoEdit_form" id="DecoEdit_form">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        @method('PUT')
                        <div class="box-body">

                            <div class="col-md-6">

                                <!--<div class="form-group">-->
                                <!--    <label for="exampleInputEmail1">Supplier</label>-->
                                <!--    <select class="form-control" id="deco_supp_code" name="deco_supp_code">-->
                                <!--        <option>Select Supplier</option>-->
                                <!--        @foreach($supplier as $supp)-->
                                <!--            <option value="{{$supp->supp_code}}"-->
                                <!--                    @if($supp->supp_code == $Decoration->deco_supp_code)-->
                                <!--                selected-->
                                <!--                @endif>{{$supp->supp_name}}</option>-->
                                <!--        @endforeach-->
                                <!--    </select>-->
                                <!--</div>-->
                            

                                <div class="form-group">
                                    <label for="exampleInputEmail1">Decoration Print Type</label>
                                    <input type="text" class="form-control" id="deco_print_type" name="deco_print_type" value="{{$Decoration->deco_print_type}}" placeholder="Enter Decoration Print Type">
                                    <input type="hidden" class="form-control" id="deco_main_type" name="deco_main_type" value="{{$Decoration->deco_main_type}}" placeholder="Enter Decoration Print Type">
                                    <input type="hidden" name="deco_temp" value="{{$Decoration->deco_print_type}}">
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputEmail1">Decoration Name</label>
                                    <input type="text" class="form-control" id="deco_name" name="deco_name" placeholder="Enter Decoration Name" value="{{$Decoration->deco_name}}">
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Decoration Logo Setup Charge</label>
                                    <input type="text" class="form-control" id="deco_logo_setup_charge" name="deco_logo_setup_charge" value="{{$Decoration->deco_logo_setup_charge}}" placeholder="Enter Decoration Logo Setup Charge">
                                </div>
                                
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Decoration Show to Client</label>
                                    <select class="form-control" id="deco_is_shown_to_clients" name="deco_is_shown_to_clients">
                                        <option value="1" @if($Decoration->deco_is_shown_to_clients=="1") selected @endif>Yes</option>
                                        <option value="2" @if($Decoration->deco_is_shown_to_clients=="2") selected @endif>No</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6 field_wrapper">

                                <div class="col-xs-3">
                                    <label>QTY Break</label>
                                </div>

                                <div class="col-xs-3">
                                    <label>Quantity</label>
                                </div>

                                <div class="col-xs-4">
                                    <label>Price</label>
                                </div>

                                @foreach($Deco_Price as $decoP)

                                    <div class="col-xs-3">
                                        <label></label>
                                        <input type="number" class="form-control" placeholder="0" name="decp_qty_break_leve[]" value="{{$decoP->decp_qty_break_leve}}">
                                    </div>

                                    <div class="col-xs-3">
                                        <label></label>
                                        <input type="number" class="form-control" placeholder="0" name="decp_quantity[]" value="{{$decoP->decp_quantity}}">
                                        <input type="hidden" class="form-control" placeholder="0" name="decop_id[]" value="{{$decoP->id}}">
                                    </div>

                                    <div class="col-xs-4">
                                        <label></label>
                                        <input type="number" class="form-control" placeholder="0.00" name="decp_price[]" value="{{$decoP->decp_price}}">
                                    </div>

                                    <div class="col-xs-2">
                                        <label></label>
                                        <span class="input-group-btn">
                                             <a href="javascript:void(0)" title="click for delete" onclick="$('#DecoDeleteForm{{$decoP->id}}').submit()" class="btn btn-danger btn-flat" style="margin-top: 0;">x</a>
                                        </span>
                                    </div>

                                @endforeach
                                
                                @php
                                    $totbreakcount = ($TotCount + 1);
                                @endphp

                                <div class="col-xs-3">
                                    <label></label>
                                    <input type="number" class="form-control" placeholder="0" id="decp_qty_break_leve1" name="decp_qty_break_leve1[]" value="{{$totbreakcount}}">
                                </div>
                                <div class="col-xs-3">
                                    <label></label>
                                    <input type="number" class="form-control" placeholder="0" name="decp_quantity1[]">
                                </div>
                                <div class="col-xs-4">
                                    <label></label>
                                    <input type="number" class="form-control" placeholder="0.00" name="decp_price1[]">
                                </div>
                                <div class="col-xs-2">
                                    <label></label>
                                    <span class="input-group-btn">
                                      <a href="javascript:void(0);" class="btn btn-info btn-flat add_button" style="margin-top: 0;">+</a>
                                    </span>
                                </div>

                            </div>

                        </div>
                        <!-- /.box-body -->

                        <div class="box-footer">
                            <button type="button" class="btn btn-primary pull-right" onclick="DecoEditForm()">Update</button>
                        </div>
                    </form>
                    <form onsubmit="confirm('Sure Are You Want To Delete ?')" action="{{ route('DecorationPriceCount.destroy',$decoP->id) }}" method="POST" id="DecoDeleteForm{{$decoP->id}}">
                        @method('DELETE')
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    </form>

                </div>
                <!-- /.box -->
            </div>
        </div>
    </section>
    
    <script>
        function myFunction()
        {
            //var x = $('#deco_print_type').val();
            $('#deco_main_type').val($('#deco_print_type').val());
            
        }
    </script>

@endsection
