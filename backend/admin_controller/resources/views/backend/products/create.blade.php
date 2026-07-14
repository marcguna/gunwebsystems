@extends('layouts.mainBackend')

@section('script')

    <script type="text/javascript">
        $(document).ready(function(){
            // Department Change
            $('#prod_top_category').change(function(){
                // Department id
                var id = $(this).val();
                //alert(id);
                // Empty the dropdown
                $('#prod_sub_category_one').find('option').not(':first').remove();
                // AJAX request
                $.ajax({
                    url: "{{ route('CategoryProductCount/show') }}?topCate=" + id,
                    type: 'get',
                    dataType: 'json',
                    success: function(response){
                        console.log(response);
                        $('#prod_sub_category_one').html(response.html);
                    }
                });
            });
        });
    </script>

    <script>
        tinymce.init({
            selector: '#myTextarea05',
            plugins: ['advlist','autolink','lists','link','image','code','charmap','preview','anchor','searchreplace','visualblocks','fullscreen','insertdatetime','media','table','help','wordcount'],
            toolbar: 'undo redo | formatpainter casechange blocks | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist checklist outdent indent | removeformat | a11ycheck code table help',
            min_height: 500,

            images_upload_handler: function (blobInfo, success, failure) {
                var xhr, formData;
                xhr = new XMLHttpRequest();
                xhr.withCredentials = false;
                xhr.open('POST', '{{route('ProductCount/ImageUpload')}}');
                var token = document.getElementById("_token").value;
                xhr.setRequestHeader("X-CSRF-Token", token);
                xhr.onload = function() {
                    var json;
                    if (xhr.status != 200) {
                        failure('HTTP Error: ' + xhr.status);
                        return;
                    }
                    json = JSON.parse(xhr.responseText);

                    if (!json || typeof json.location != 'string') {
                        failure('Invalid JSON: ' + xhr.responseText);
                        return;
                    }
                    success(json.location);
                };
                formData = new FormData();
                formData.append('file', blobInfo.blob(), blobInfo.filename());
                xhr.send(formData);
            },
            file_picker_callback: function(cb, value, meta) {
                var input = document.createElement('input');
                input.setAttribute('type', 'file');
                input.setAttribute('accept', 'image/*');
                input.onchange = function() {
                    var file = this.files[0];
                    var id = 'blobid' + (new Date()).getTime();
                    var blobCache = tinymce.activeEditor.editorUpload.blobCache;
                    var blobInfo = blobCache.create(id, file);
                    blobCache.add(blobInfo);
                    cb(blobInfo.blobUri(), { title: file.name });
                };
                input.click();
            }

        });
    </script>

    <script>
        $(document).ready(function(){
            var maxField = 8; //Input fields increment limitation
            var addButton = $('.add_button'); //Add button selector
            var wrapper = $('.field_wrapper'); //Input field wrapper
            var x = 1; // Initial field counter is 1 (since one field is already present)
        
            function generateProLineCode(index) {
                var date = new Date();
                var year = date.getFullYear().toString().slice(-2); // Get the last 2 digits of the current year
                var month = date.getMonth() + 1; // getMonth() returns month from 0-11
                var day = date.getDate();
                var minutes = date.getMinutes(); // Get current minutes
                var codeBase = (month * 10000) + (day * 100) + minutes; // Generate a base code from month, day, and minutes
                var finalCode = codeBase + index; // Add the index to ensure uniqueness
                return 'PL-' + year + '' + finalCode;
            }
        
            //Set initial code for the first input
            $('[name="prol_product_line_code[]"]').val(generateProLineCode(x - 1));
        
            //Once add button is clicked
            $(addButton).click(function(){
                //Check maximum number of input fields
                if(x < maxField){
                    x++; // Increment field counter
                    var fieldHTML = '<div id="removeClass"><div class="col-xs-3">' +
                                    '<input type="text" class="form-control" placeholder="Pro Line Code" name="prol_product_line_code[]" value="'+generateProLineCode(x - 1)+'" readonly style="margin-top: 5px;"></div>' +
                                    '<div class="col-xs-3"><input type="text" class="form-control" placeholder="Red" name="prol_color[]" style="margin-top: 5px;"></div>' +
                                    '<div class="col-xs-4"><input type="hidden" name="countRow[]" value="'+x+'"><input type="file" class="form-control" name="Colorimages_'+x+'[]" accept="image/x-png,image/jpeg" multiple style="margin-top: 5px;"></div>' +
                                    '<div class="col-xs-2"><a href="javascript:void(0);" class="btn btn-danger btn-flat remove_button" style="margin-top: 5px;width: 33px;">-</a></div></div>';
                    $(wrapper).append(fieldHTML); //Add field html
                }
            });
        
            //Once remove button is clicked
            $(document).on('click', '.remove_button', function(e){
                e.preventDefault();
                $(this).closest('#removeClass').remove(); //Remove field html
                x--; //Decrement field counter
            });
        });
    </script>

    <script>
        $(document).ready(function () {
            var maxFieldQ = 8; // Maximum number of input fields allowed
            var addButtonQ = $('.add_button_qty'); // Add button selector
            var wrapperQ = $('.field_wrapper_qty'); // Input field wrapper
            var rowCounter = 1; // Initial row counter value
        
            $("#rowCounter").val(rowCounter);
        
            // Once add button is clicked
            $(addButtonQ).click(function () {
                if (rowCounter >= maxFieldQ) return false;
        
                rowCounter++;
                var finalCode = 8 + rowCounter;
        
                var fieldHTML =
                    '<div id="removeClassQty_' + rowCounter + '">' +
                    '<div class="col-xs-2"><input type="number" class="form-control" placeholder="0" name="quab_quantity_break_level[]" style="margin-top: 7px;" value="' +
                    rowCounter +
                    '" readonly></div>' +
                    '<div class="col-xs-2"><input type="number" class="form-control" placeholder="0" name="quab_quantity[]" min="0" style="margin-top: 7px;"></div>' +
                    '<div class="col-xs-2"><input type="number" class="form-control" onkeyup="qty_break_price(this, ' +
                    rowCounter +
                    ')" id="ELEMENTIDMARGIN' +
                    rowCounter +
                    '" placeholder="0" name="quab_margin[]" min="0" style="margin-top: 7px;" step="0.1"></div>' +
                    '<div class="col-xs-2"><input type="number" class="form-control" onkeyup="qty_break_price(this, ' +
                    rowCounter +
                    ')" id="ELEMENTID' +
                    rowCounter +
                    '" placeholder="0.00" name="quab_price[]" style="margin-top: 7px;"></div>' +
                    '<div class="col-xs-2"><input type="number" class="form-control" onkeyup="qty_break_margin(this, ' +
                    rowCounter +
                    ')" id="ELEMENTIDSELL' +
                    rowCounter +
                    '" placeholder="0.00" name="quab_sell_price[]" min="0" step="0.01" style="margin-top: 7px;"></div>' +
                    '<div class="col-xs-2"><a href="javascript:void(0);" class="btn btn-danger btn-flat remove_button_qty" style="margin-top: ' +
                    finalCode +
                    'px;width: 33px;">-</a></div></div>';
        
                $(wrapperQ).append(fieldHTML); // Add field html
                $("#rowCounter").val(rowCounter);
            });
        
            // Once remove button is clicked
            $(document).on('click', '.remove_button_qty', function () {
                if (rowCounter == 1) return false;
        
                $("#removeClassQty_" + rowCounter).remove();
                rowCounter--;
                $("#rowCounter").val(rowCounter);
            });
        });
    </script>

@endsection

@section('content')

    <section class="content-header">
        <h1>
            Product
            <small>Creation</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Product</a></li>
            <li class="active">Product Creation</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <!-- left column -->
            <div class="col-md-12">
                <!-- general form elements -->
                <div class="box box-primary">
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" action="{{route('ProductCount.store')}}" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="box-body">

                            <div class="col-md-5">

                                <div class="box-header with-border">
                                    <h3 class="box-title">Product Creation</h3>
                                </div>
                                
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Product Code</label>
                                    <input type="text" class="form-control" id="prod_product_code " name="prod_product_code" placeholder="Enter Product Code" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Product Name</label>
                                    <input type="text" class="form-control" id="product_name" name="product_name" placeholder="Enter Product Name" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Supplier</label>
                                    <select class="form-control select2" style="width: 100%;" id="prod_supplier_code" name="prod_supplier_code" required>
                                        <option value="">Select Supplier</option>
                                        @foreach($supplier as $supp)
                                            <option value="{{$supp->supp_code}}">{{$supp->supp_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Top Level Category</label>
                                    <select class="form-control select2" style="width: 100%;" id="prod_top_category" name="catpro_main_cat_id" required>
                                        <option value="">Select Top Level category</option>
                                        @foreach($topcate as $topcate)
                                            <option value="{{$topcate->id}}">{{$topcate->tolc_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Sub Category One</label>
                                    <select class="form-control select2" multiple="multiple" data-placeholder="Select Sub Category One" id="prod_sub_category_one" name="suco_id[]" style="width: 100%;" required>
                                        <option value="">Select Sub Category</option>
                                        @foreach($SubCateList as $subCate)
                                            <option value="{{$subCate->id}}">{{$subCate->suco_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <!--<div class="form-group">-->
                                <!--    <label for="exampleInputEmail1">Short Description</label>-->
                                <!--    <textarea class="form-control" id="prod_short_description" name="prod_short_description" placeholder="Enter Short Description" rows="5"></textarea>-->
                                <!--</div>-->

                                <div class="form-group">
                                    <label for="exampleInputEmail1">Long Description</label>
                                    <input type="hidden" name="_token" id="_token" value="{{ csrf_token() }}">
                                    <textarea class="form-control" id="myTextarea05" name="prod_long_description" placeholder="Enter Long Description" rows="5"></textarea>
                                </div>

                                <div class="form-group">
                                    <label>Decoration</label>
                                    <select class="form-control select2" multiple="multiple" data-placeholder="Select Decoration" id="prod_decoration_type" name="prod_decoration_type[]" style="width: 100%;">
                                        @foreach($decoration as $Mdeco)
                                            <option value="{{$Mdeco->deco_print_type}}" @if($Mdeco->deco_print_type=="NODEC") selected @endif>{{$Mdeco->deco_name}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!--<div class="form-group">-->
                                <!--    <label for="exampleInputEmail1">Product Printed</label>-->
                                <!--    <select class="form-control" id="prod_printed" name="prod_printed">-->
                                <!--        <option value="1">Yes</option>-->
                                <!--        <option value="0">No</option>-->
                                <!--    </select>-->
                                <!--</div>-->

                                <!--<div class="form-group">-->
                                <!--    <label for="exampleInputEmail1">Printed Type</label>-->
                                <!--    <select class="form-control" id="prod_printed_type" name="prod_printed_type">-->
                                <!--        <option>Select Printed Type</option>-->
                                <!--        @foreach($printedType as $pt)-->
                                <!--            <option value="{{$pt->id}}">{{$pt->printed_type}}</option>-->
                                <!--        @endforeach-->
                                <!--    </select>-->
                                <!--</div>-->

                                <!--<div class="form-group">-->
                                <!--    <label for="exampleInputEmail1">Registertion Require</label>-->
                                <!--    <select class="form-control" id="prod_is_registration_required" name="prod_is_registration_required">-->
                                <!--        <option value="Y">Yes</option>-->
                                <!--        <option value="N">No</option>-->
                                <!--    </select>-->
                                <!--</div>-->

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Thumbnail Image</label>
                                        <input type="file" class="form-control" name="prod_image1" accept="image/x-png,image/jpeg">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Detailed Product Image</label>
                                        <input type="file" class="form-control" name="prod_image2" accept="image/x-png,image/jpeg">
                                    </div>
                                </div>

                                <!--<div class="col-md-6">-->
                                <!--    <div class="form-group">-->
                                <!--        <label for="exampleInputEmail1">Unit Per Price</label>-->
                                <!--        <input type="text" class="form-control" id="prod_number_of_items_per_unit_price" name="prod_number_of_items_per_unit_price" placeholder="Enter Unit Price">-->
                                <!--    </div>-->
                                <!--</div>-->

                                <!--<div class="col-md-6">-->
                                <!--    <div class="form-group">-->
                                <!--        <label for="exampleInputEmail1">Unit Per Carton</label>-->
                                <!--        <input type="text" class="form-control" id="prod_number_of_units_per_carton" name="prod_number_of_units_per_carton" placeholder="Enter Unit Per Carton">-->
                                <!--    </div>-->
                                <!--</div>-->

                                <!--<div class="col-md-6">-->
                                <!--    <div class="form-group">-->
                                <!--        <label for="exampleInputEmail1">Product Width</label>-->
                                <!--        <input type="text" class="form-control" id="prod_width" name="prod_width" placeholder="Enter Product Width">-->
                                <!--    </div>-->
                                <!--</div>-->

                                <!--<div class="col-md-6">-->
                                <!--    <div class="form-group">-->
                                <!--        <label for="exampleInputEmail1">Product Length</label>-->
                                <!--        <input type="text" class="form-control" id="prod_length" name="prod_length" placeholder="Enter Product Length">-->
                                <!--    </div>-->
                                <!--</div>-->

                                <!--<div class="col-md-6">-->
                                <!--    <div class="form-group">-->
                                <!--        <label for="exampleInputEmail1">Product Depth</label>-->
                                <!--        <input type="text" class="form-control" id="prod_depth" name="prod_depth" placeholder="Enter Product Depth">-->
                                <!--    </div>-->
                                <!--</div>-->

                                <!--<div class="col-md-6">-->
                                <!--    <div class="form-group">-->
                                <!--        <label for="exampleInputEmail1">Carton Weight</label>-->
                                <!--        <input type="text" class="form-control" id="prod_carton_weight" name="prod_carton_weight" placeholder="Enter Carton Weight">-->
                                <!--    </div>-->
                                <!--</div>-->

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Display Order</label>
                                        <input type="text" class="form-control" id="prod_sorting" name="prod_sorting" placeholder="Enter Pro Display Order">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Featured Product</label>
                                        <select class="form-control" id="prod_new_arrival" name="prod_new_arrival">
                                            <option value="1">Yes</option>
                                            <option value="2">No</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Show Client</label>
                                        <select class="form-control" id="prod_show_client" name="prod_show_client">
                                            <option value="1">Yes</option>
                                            <option value="0">No</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Product Margin</label>
                                        <select class="form-control" id="prod_cal_margin" name="prod_cal_margin">
                                            <option value="1">Yes</option>
                                            <option value="0" selected>No</option>
                                        </select>
                                    </div>
                                </div>

                            </div>

                            <div class="col-md-7 field_wrapper">
                                <div class="box-header with-border">
                                    <h3 class="box-title">Product Line Creation</h3>
                                </div>
                            
                                <div class="col-xs-3">
                                    <label>Pro Line Code</label>
                                    <input type="text" class="form-control" placeholder="Pro Line Code" name="prol_product_line_code[]" readonly>
                                </div>
                                <div class="col-xs-3">
                                    <label>Color</label>
                                    <input type="text" class="form-control" placeholder="Red" name="prol_color[]">
                                </div>
                                <div class="col-xs-4">
                                    <label>Images</label>
                                    <input type="hidden" name="countRow[]" value="1">
                                    <input type="file" class="form-control" name="Colorimages_0[]" accept="image/x-png,image/jpeg" multiple>
                                </div>
                                <div class="col-xs-2">
                                    <label></label>
                                    <span class="input-group-btn">
                                        <a href="javascript:void(0);" class="btn btn-info btn-flat add_button" style="margin-top: 5px;">+</a>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-7 field_wrapper_qty" style="margin-top: 50px;">
                                <input type="hidden" id="rowCounter" value="1" />
                                <div class="box-header with-border">
                                    <h3 class="box-title">Product Quantity Break Creation</h3>
                                </div>
                            
                                <div class="col-xs-2">
                                    <label>QTY Break</label>
                                    <input type="number" class="form-control" placeholder="1" name="quab_quantity_break_level[]" value="1" readonly>
                                </div>
                                <div class="col-xs-2">
                                    <label>Quantity</label>
                                    <input type="number" class="form-control" placeholder="0" name="quab_quantity[]">
                                </div>
                                <div class="col-xs-2">
                                    <label>Margin</label>
                                    <input type="number" class="form-control" onkeyup="qty_break_price(this, 1)" id="ELEMENTIDMARGIN1" placeholder="0" name="quab_margin[]" step="0.1"/>
                                </div>
                                <div class="col-xs-2">
                                    <label>Cost Price</label>
                                    <input type="number" class="form-control" onkeyup="qty_break_price(this, 1)" id="ELEMENTID1" placeholder="0.00" name="quab_price[]" />
                                </div>
                                <div class="col-xs-2">
                                    <label>Sell Price</label>
                                    <input type="number" class="form-control" id="ELEMENTIDSELL1" onkeyup="qty_break_margin(this, 1)" placeholder="0.00" min="0" step="0.01" name="quab_sell_price[]" />
                                </div>
                                <div class="col-xs-2">
                                    <label></label>
                                    <span class="input-group-btn">
                                        <a href="javascript:void(0);" class="btn btn-info btn-flat add_button_qty" style="margin-top: 7px;margin-right: 15px;">+</a>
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
    
    <script>
        $( "#ELEMENTID" ).blur(function() {
            this.value = parseFloat(this.value).toFixed(2);
        });
        /*
        for (let i = 2; i <= 8; i++) 
        {
            parseFloat($( "#ELEMENTID"+i).val()).toFixed(2)
        }*/
        // alert();
        function qty_break_price(val, itemID){
            // alert(val.value);
            // $( "#ELEMENTID"+itemID).val(parseFloat(val.value).toFixed(2));
            $( "#ELEMENTID" +itemID).blur(function() {
                this.value = parseFloat(this.value).toFixed(2);
            });
        }
    </script>
    
    <script>
        $( "#ELEMENTID" ).blur(function() {
            this.value = parseFloat(this.value).toFixed(2);
        });
        
        $( "#ELEMENTIDSELL" ).blur(function() {
            this.value = parseFloat(this.value).toFixed(2);
        });
        /*
        for (let i = 2; i <= 8; i++) 
        {
            parseFloat($( "#ELEMENTID"+i).val()).toFixed(2)
        }*/
        // alert();
        // function qty_break_price(val, itemID){
        //     // alert(val.value);
        //     // $( "#ELEMENTID"+itemID).val(parseFloat(val.value).toFixed(2));
        //     $( "#ELEMENTID" +itemID).blur(function() {
        //         this.value = parseFloat(this.value).toFixed(2);
        //     });
            
        //     $( "#ELEMENTIDSELL" +itemID).blur(function() {
        //         this.value = parseFloat(this.value).toFixed(2);
        //     });
        // }
    </script>
    
    <script>
        function qty_break_price(input, rowCounter) {
            // Use rowCounter to find the specific row's inputs by their IDs
            const marginInput = document.querySelector(`#ELEMENTIDMARGIN${rowCounter}`);
            const costPriceInput = document.querySelector(`#ELEMENTID${rowCounter}`);
            const sellPriceInput = document.querySelector(`#ELEMENTIDSELL${rowCounter}`);
        
            // Parse the values
            const margin = parseFloat(marginInput?.value); // Convert margin percentage to decimal
            const costPrice = parseFloat(costPriceInput?.value);
        
            // Validate inputs
            if (!isNaN(margin) && !isNaN(costPrice)) {
                const sellingPrice = costPrice * (1 + margin); 
                if (!isNaN(sellingPrice)) {
                    sellPriceInput.value = sellingPrice.toFixed(2); 
                }
            } else {
                sellPriceInput.value = "";
            }
        }
    </script>
    
    <script>
        function qty_break_margin(input, rowCounter) {
            // Use rowCounter to find the specific row's inputs by their IDs
            const marginInput = document.querySelector(`#ELEMENTIDMARGIN${rowCounter}`);
            const costPriceInput = document.querySelector(`#ELEMENTID${rowCounter}`);
            const sellPriceInput = document.querySelector(`#ELEMENTIDSELL${rowCounter}`);
        
            const costPrice = parseFloat(costPriceInput?.value);
            const sellingPrice = parseFloat(sellPriceInput?.value);
            
            if (!isNaN(costPrice) && !isNaN(sellingPrice) && sellingPrice > costPrice) {
                // Calculate the margin as a multiplier
                const margin = (sellingPrice / costPrice) - 1;
            
                if (!isNaN(margin)) {
                    marginInput.value = margin.toFixed(2); // Set to two decimal places
                }
            } else {
                marginInput.value = "";
            }
        }
    </script>

@endsection

